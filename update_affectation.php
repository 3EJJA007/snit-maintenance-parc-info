<?php
$conn = new mysqli("localhost", "root", "", "bd");
if ($conn->connect_error) {
    die("Erreur de connexion");
}

if (!isset($_GET['id'])) {
    header("Location: liste_affectation.php");
    exit;
}

$id = (int) $_GET['id'];

$query = "
SELECT a.*, 
       u.nom, u.prenom, 
       m.type_materiel, m.numinventaire,
       td.libelle_dir
FROM affectation a
LEFT JOIN utilisateur u ON a.id_agent = u.matricule
LEFT JOIN materiel m ON a.id_materiel = m.numinventaire
LEFT JOIN type_direction td ON a.direction = td.id_dir
WHERE a.id = $id
";

$result = $conn->query($query);
$affectation = $result->fetch_assoc();

if (!$affectation) {
    header("Location: liste_affectation.php");
    exit;
}

// Récupérer les agents
$agents = $conn->query("SELECT matricule, nom, prenom FROM utilisateur WHERE type='agent'");

// Récupérer les matériels
$materiels = $conn->query("SELECT numinventaire, type_materiel, marque FROM materiel");

// Récupérer les directions depuis type_direction
$directions = $conn->query("SELECT id_dir, libelle_dir FROM type_direction");

if (isset($_POST['update'])) {
    $id_agent = $_POST['id_agent'];
    $id_materiel = $_POST['id_materiel'];
    $date_affectation = $_POST['date_affectation'];
    $commentaire = $_POST['commentaire'];
    $num_bureau = $_POST['num_bureau'];
    $direction = $_POST['direction'];

    $stmt = $conn->prepare("UPDATE affectation SET id_agent = ?, id_materiel = ?, date_affectation = ?, commentaire = ?, num_bureau = ?, direction = ? WHERE id = ?");
    $stmt->bind_param("ssssssi", $id_agent, $id_materiel, $date_affectation, $commentaire, $num_bureau, $direction, $id);
    
    if ($stmt->execute()) {
        header("Location: liste_affectation.php");
        exit;
    } else {
        echo "Erreur: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Modifier Affectation</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <style>
        body {
            background-color: #181818;
            color: #f9f9f9;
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

        main {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 120px);
            padding: 40px 20px;
        }

        form {
            background-color: #1e1e1e;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 0 24px rgba(255, 255, 255, 0.1);
            width: 100%;
            max-width: 600px;
        }

        /* Select2 Styling */
        .select2-container--default .select2-selection--single {
            background: linear-gradient(135deg, #2c2c2c 0%, #1e1e1e 100%) !important;
            border: 2px solid #444 !important;
            border-radius: 10px !important;
            height: 48px !important;
            width: 100% !important;
            transition: all 0.3s ease !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3) !important;
        }

        .select2-container--default .select2-selection--single:hover {
            border-color: #6a5cff !important;
            box-shadow: 0 4px 8px rgba(106, 92, 255, 0.2) !important;
        }

        .select2-container--default.select2-container--focus .select2-selection--single,
        .select2-container--default.select2-container--open .select2-selection--single {
            border-color: #6a5cff !important;
            box-shadow: 0 0 0 3px rgba(106, 92, 255, 0.1) !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #f9f9f9 !important;
            line-height: 44px !important;
            padding-left: 16px !important;
            font-size: 15px !important;
            font-weight: 500 !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: #999 !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 44px !important;
            right: 12px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: #6a5cff transparent transparent transparent !important;
            border-width: 6px 5px 0 5px !important;
            margin-left: -5px !important;
            margin-top: -3px !important;
        }

        .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
            border-color: transparent transparent #6a5cff transparent !important;
            border-width: 0 5px 6px 5px !important;
        }

        .select2-container--default .select2-dropdown {
            background: #1e1e1e !important;
            border: 2px solid #6a5cff !important;
            border-radius: 10px !important;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5) !important;
            margin-top: 4px !important;
        }

        .select2-container--default .select2-search--dropdown {
            background: #1e1e1e !important;
            padding: 8px !important;
        }

        .select2-container--default .select2-search--dropdown .select2-search__field {
            background: #2c2c2c !important;
            border: 2px solid #444 !important;
            border-radius: 8px !important;
            color: #f9f9f9 !important;
            padding: 8px 12px !important;
            font-size: 14px !important;
        }

        .select2-container--default .select2-search--dropdown .select2-search__field:focus {
            border-color: #6a5cff !important;
            outline: none !important;
        }

        .select2-container--default .select2-results__option {
            color: #f9f9f9 !important;
            background-color: #1e1e1e !important;
            padding: 12px 16px !important;
            font-size: 14px !important;
            transition: all 0.2s ease !important;
        }

        .select2-container--default .select2-results__option:hover,
        .select2-container--default .select2-results__option--highlighted {
            background: linear-gradient(135deg, #6a5cff, #9b7bff) !important;
            color: #fff !important;
        }

        .select2-container--default .select2-results__option[aria-selected="true"] {
            background: #2c2c2c !important;
            color: #6a5cff !important;
            font-weight: 600 !important;
        }

        .select2-container--default .select2-results__option[aria-selected="true"]:hover {
            background: linear-gradient(135deg, #6a5cff, #9b7bff) !important;
            color: #fff !important;
        }

        .select2-container--default .select2-results > .select2-results__options {
            max-height: 300px !important;
            overflow-y: auto !important;
        }

        .select2-results__options::-webkit-scrollbar {
            width: 8px;
        }

        .select2-results__options::-webkit-scrollbar-track {
            background: #1e1e1e;
            border-radius: 4px;
        }

        .select2-results__options::-webkit-scrollbar-thumb {
            background: #6a5cff;
            border-radius: 4px;
        }

        .select2-results__options::-webkit-scrollbar-thumb:hover {
            background: #9b7bff;
        }

        /* Input Styling */
        input[type="text"],
        input[type="datetime-local"],
        textarea {
            width: 100%;
            padding: 12px 16px;
            font-size: 15px;
            font-family: 'Segoe UI', sans-serif;
            font-weight: 500;
            color: #f9f9f9 !important;
            background: linear-gradient(135deg, #2c2c2c 0%, #1e1e1e 100%) !important;
            border: 2px solid #444 !important;
            border-radius: 10px !important;
            outline: none;
            transition: all 0.3s ease !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3) !important;
            box-sizing: border-box;
        }

        input[type="text"]:hover,
        input[type="datetime-local"]:hover,
        textarea:hover {
            border-color: #6a5cff !important;
            box-shadow: 0 4px 8px rgba(106, 92, 255, 0.2) !important;
        }

        input[type="text"]:focus,
        input[type="datetime-local"]:focus,
        textarea:focus {
            border-color: #6a5cff !important;
            box-shadow: 0 0 0 3px rgba(106, 92, 255, 0.1) !important;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        /* Label styling */
        label {
            display: block;
            margin-bottom: 8px;
            margin-top: 15px;
            color: #f9f9f9;
            font-weight: 500;
            font-size: 14px;
        }

        label:first-of-type {
            margin-top: 0;
        }

        /* Button Styling */
        .btn-group {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
        }

        button[type="submit"] {
            padding: 12px 30px;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            background: linear-gradient(135deg, #6a5cff, #9b7bff);
            color: white;
        }

        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(106, 92, 255, 0.4);
        }

        .btn-group a {
            padding: 12px 30px;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            background: #444;
            color: white;
            text-decoration: none;
            display: inline-block;
        }

        .btn-group a:hover {
            background: #555;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <header>
        <img src="snit.png" alt="Logo SNIT" class="logo">
        <h1>Modifier une Affectation</h1>
    </header>

    <main>
        <div class="animate-in">
            <form action="update_affectation.php?id=<?= $id ?>" method="POST">
                
                <label>Agent</label>
                <select name="id_agent" class="select2" required>
                    <option value="">-- Choisir Agent --</option>
                    <?php while ($agent = $agents->fetch_assoc()): ?>
                        <option value="<?= $agent['matricule'] ?>" <?= $agent['matricule'] == $affectation['id_agent'] ? 'selected' : '' ?>>
                            <?= $agent['matricule'] ?> - <?= $agent['nom'] ?> <?= $agent['prenom'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <label>Matériel</label>
                <select name="id_materiel" class="select2" required>
                    <option value="">-- Choisir Matériel --</option>
                    <?php while ($materiel = $materiels->fetch_assoc()): ?>
                        <option value="<?= $materiel['numinventaire'] ?>" <?= $materiel['numinventaire'] == $affectation['id_materiel'] ? 'selected' : '' ?>>
                            <?= $materiel['type_materiel'] ?> - <?= $materiel['marque'] ?> (<?= $materiel['numinventaire'] ?>)
                        </option>
                    <?php endwhile; ?>
                </select>

                <label>Direction</label>
                <select name="direction" class="select2" required>
                    <option value="">-- Choisir Direction --</option>
                    <?php 
                    $directions->data_seek(0);
                    while ($dir = $directions->fetch_assoc()): 
                    ?>
                        <option value="<?= $dir['id_dir'] ?>" <?= $dir['id_dir'] == $affectation['direction'] ? 'selected' : '' ?>>
                            <?= $dir['libelle_dir'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <label>Numéro de bureau</label>
                <input type="text" name="num_bureau" value="<?= htmlspecialchars($affectation['num_bureau']) ?>" required>

                <label>Date d'affectation</label>
                <input type="datetime-local" name="date_affectation" value="<?= date('Y-m-d\TH:i', strtotime($affectation['date_affectation'])) ?>" required>

                <label>Commentaire</label>
                <textarea name="commentaire" rows="4"><?= htmlspecialchars($affectation['commentaire']) ?></textarea>

                <div class="btn-group">
                    <button type="submit" name="update">Modifier</button>
                    <a href="liste_affectation.php">Annuler</a>
                </div>
            </form>
        </div>
    </main>

    <script>
        $(document).ready(function() {
            $('.select2').select2({
                width: '100%',
                minimumResultsForSearch: 0
            });
        });
    </script>
</body>
</html>