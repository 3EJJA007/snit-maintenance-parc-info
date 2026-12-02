<?php
session_start();

if (!isset($_SESSION['nom'], $_SESSION['prenom'], $_SESSION['matricule'])) {
    header("Location: connexion.html");
    exit();
}

$matricule = $_SESSION['matricule'];
$nom = $_SESSION['nom'];
$prenom = $_SESSION['prenom'];

$conn = mysqli_connect("localhost", "root", "", "bd");
if (!$conn) {
    die("Erreur connexion : " . mysqli_connect_error());
}

// Get statistics for agent's materials
$sql = "SELECT 
    m.numinventaire,
    m.type_materiel,
    m.marque,
    COALESCE(COUNT(DISTINCT d.id), 0) as total_reclamations,
    COALESCE(COUNT(DISTINCT CASE WHEN d.etat = 'traitée' THEN d.id END), 0) as total_reclamations_traitees,
    COALESCE(COUNT(DISTINCT CASE WHEN d.consommable = 'oui' THEN d.id END), 0) as total_consommables
FROM materiel m
JOIN (SELECT DISTINCT id_materiel, id_agent FROM affectation) a ON m.numinventaire = a.id_materiel
LEFT JOIN demandemaintenance d ON m.numinventaire = d.id_materiel AND d.id_agent = ?
WHERE a.id_agent = ?
GROUP BY m.numinventaire, m.type_materiel, m.marque
ORDER BY m.type_materiel, m.numinventaire";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ss", $matricule, $matricule);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statistiques - Mes Matériels</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" href="snit.png" type="image/png" />
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: #111;
            color: white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .header {
            text-align: center;
            margin-top: 30px;
            color: white;
        }

        .stats-container {
            width: 90%;
            max-width: 1200px;
            margin: 30px auto;
            background-color: #1e1e1e;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 0 20px rgba(106, 92, 255, 0.3);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background-color: #2c2c2c;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        th {
            background: linear-gradient(135deg, #6a5cff, #9b7bff);
            color: #ffffff !important;
            padding: 15px;
            text-align: center;
            font-weight: 600;
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
        }

        td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #444;
            color: #f9f9f9 !important;
            font-size: 14px;
            background-color: #2c2c2c;
        }

        tbody tr {
            transition: all 0.3s ease;
        }

        tbody tr:hover {
            background-color: #383838 !important;
            transform: scale(1.01);
        }

        tbody tr:hover td {
            background-color: #383838 !important;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .stat-number {
            font-weight: 700;
            font-size: 20px;
            color: #8b7bff;
            text-shadow: 0 0 10px rgba(139, 123, 255, 0.3);
        }

        .consommable-na {
            color: #888;
            font-style: italic;
            font-size: 13px;
        }

        .retour {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 24px;
            background: linear-gradient(135deg, #6a5cff, #9b7bff);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(106, 92, 255, 0.3);
        }

        .retour:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(106, 92, 255, 0.5);
        }

        .center-link {
            text-align: center;
            margin-top: 30px;
        }

        .animate-in {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeSlideIn 0.8s ease forwards;
        }

        @keyframes fadeSlideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .summary-box {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-item {
            background: linear-gradient(135deg, #2c2c2c, #1e1e1e);
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            border: 2px solid #444;
            transition: all 0.3s ease;
        }

        .summary-item:hover {
            border-color: #6a5cff;
            box-shadow: 0 4px 12px rgba(106, 92, 255, 0.3);
        }

        .summary-label {
            font-size: 14px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .summary-value {
            font-size: 32px;
            font-weight: 700;
            color: #6a5cff;
        }
    </style>
</head>
<body class="animate-in">
    <div class="header">
        <h2>📊 Statistiques de <?php echo htmlspecialchars($prenom . ' ' . $nom); ?></h2>
    </div>

    <div class="stats-container">
        <?php
        // Calculate total statistics
        $total_materiels = 0;
        $total_all_reclamations = 0;
        $total_all_reclamations_traitees = 0;
        $total_all_consommables = 0;
        
        $stats_data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $stats_data[] = $row;
            $total_materiels++;
            $total_all_reclamations += $row['total_reclamations'];
            $total_all_reclamations_traitees += $row['total_reclamations_traitees'];
            $total_all_consommables += $row['total_consommables'];
        }
        ?>

        <div class="summary-box">
            <div class="summary-item">
                <div class="summary-label">Total Matériels</div>
                <div class="summary-value"><?php echo $total_materiels; ?></div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Total Réclamations</div>
                <div class="summary-value"><?php echo $total_all_reclamations; ?></div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Réclamations Traitées</div>
                <div class="summary-value"><?php echo $total_all_reclamations_traitees; ?></div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Total Consommables</div>
                <div class="summary-value"><?php echo $total_all_consommables; ?></div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>N° Inventaire</th>
                    <th>Type Matériel</th>
                    <th>Marque</th>
                    <th>Nombre de Réclamations</th>
                    <th>Réclamations Traitées</th>
                    <th>Nombre de Consommables</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (count($stats_data) > 0) {
                    foreach ($stats_data as $row) { 
                        $is_printer = stripos($row['type_materiel'], 'imprimante') !== false || 
                                     stripos($row['type_materiel'], 'photocopieur') !== false;
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['numinventaire']); ?></td>
                    <td><?php echo htmlspecialchars($row['type_materiel']); ?></td>
                    <td><?php echo htmlspecialchars($row['marque']); ?></td>
                    <td><span class="stat-number"><?php echo $row['total_reclamations']; ?></span></td>
                    <td><span class="stat-number"><?php echo $row['total_reclamations_traitees']; ?></span></td>
                    <td>
                        <?php if ($is_printer) { ?>
                            <span class="stat-number"><?php echo $row['total_consommables']; ?></span>
                        <?php } else { ?>
                            <span class="consommable-na">N/A</span>
                        <?php } ?>
                    </td>
                </tr>
                <?php 
                    }
                } else {
                ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px; color: #999;">
                        Aucun matériel affecté
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <div class="center-link">
        <a href="agent.php" class="retour">
            <i class="fas fa-arrow-left"></i> Retour à l'Espace Agent
        </a>
    </div>
</body>
</html>

<?php
mysqli_close($conn);
?>