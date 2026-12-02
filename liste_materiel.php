<?php

$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;


$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$conn = new mysqli("localhost", "root", "", "bd");
if ($conn->connect_error) {
    die("Erreur de connexion: " . $conn->connect_error);
}

$whereClause = "";
if (!empty($search)) {
    $searchEscaped = $conn->real_escape_string($search);
    $whereClause = "WHERE type_materiel LIKE '%$searchEscaped%' 
                    OR numinventaire LIKE '%$searchEscaped%' 
                    OR marque LIKE '%$searchEscaped%'";
}

$result = $conn->query("SELECT * FROM materiel $whereClause LIMIT $limit OFFSET $offset");

$totalResult = $conn->query("SELECT COUNT(*) AS total FROM materiel $whereClause");
$totalRow = $totalResult->fetch_assoc();
$totalPages = ceil($totalRow['total'] / $limit);

$reqConsommables = "
    SELECT 
        id_materiel,
        COUNT(*) AS nb_consommables
    FROM demandemaintenance
    WHERE consommable = 'oui'
    GROUP BY id_materiel
";

$consommables = [];
$resConsommables = $conn->query($reqConsommables);
if ($resConsommables) {
    while ($row = $resConsommables->fetch_assoc()) {
        $consommables[$row['id_materiel']] = $row['nb_consommables'];
    }
}

$reqReclamations = "
    SELECT 
        id_materiel,
        SUM(CASE WHEN etat = 'traitée' THEN 1 ELSE 0 END) AS traitees,
        SUM(CASE WHEN etat = 'non traitée' THEN 1 ELSE 0 END) AS non_traitees
    FROM demandemaintenance
    GROUP BY id_materiel
";

$reclamations = [];
$resReclamations = $conn->query($reqReclamations);
if ($resReclamations) {
    while ($row = $resReclamations->fetch_assoc()) {
        $reclamations[$row['id_materiel']] = [
            'traitees' => $row['traitees'],
            'non_traitees' => $row['non_traitees']
        ];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Liste des Matériels</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" href="snit.png" type="image/png" />
    <link rel="stylesheet" href="style.css">
    <style>
        .search-container {
            width: 90%;
            margin: 25px auto;
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .search-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-input-wrapper i {
            position: absolute;
            left: 18px;
            color: #999;
            font-size: 16px;
            pointer-events: none;
            z-index: 1;
        }

        .search-bar {
            width: 300px;
            height: 42px;
            padding: 0 20px 0 50px;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 12px;
            background: #fff;
            color: #333;
            transition: all 0.3s ease;
            font-family: inherit;
            box-sizing: border-box;
        }

        .search-bar:focus {
            outline: none;
            border-color: #6a5cff;
            box-shadow: 0 0 0 3px rgba(106, 92, 255, 0.1);
        }

        .search-bar::placeholder {
            color: #aaa;
        }

        .search-results-info {
            width: 90%;
            margin: 0 auto 20px auto;
            text-align: right;
            color: #fff;
            font-size: 15px;
        }

        .search-results-info .badge {
            background: linear-gradient(135deg, #6a5cff, #9b7bff);
            padding: 8px 18px;
            border-radius: 20px;
            color: #fff;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(106, 92, 255, 0.3);
        }

        .pagination {
            margin: 25px auto;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .pagination a {
            min-width: 36px;
            height: 36px;
            padding: 0 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: rgba(255,255,255,0.08);
            color: #cfcfff;
            text-decoration: none;
            font-size: 13px;
            transition: 0.2s;
        }

        .pagination a:hover {
            background: #6a5cff;
            color: #fff;
        }

        .pagination a.active {
            background: linear-gradient(135deg, #6a5cff, #9b7bff);
            color: #fff;
            font-weight: 600;
            pointer-events: none;
        }

        .pagination .nav {
            font-weight: bold;
        }

        .pagination .dots {
            color: #888;
            padding: 0 6px;
        }

        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: #fff;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }

        th {
            background-color: #333;
            color: #fff;
        }

        tr:hover {
            background-color: #f2f2f2;
        }

        .header {
            text-align: center;
            margin-top: 30px;
            color: white;
        }

        .retour {
            position: absolute;
            top: 4px;
            right: 40px;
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

        .icon-modifier, .icon-supprimer {
            cursor: pointer;
            font-size: 18px;
            margin: 0 5px;
            transition: transform 0.2s ease, color 0.2s ease;
        }

        .icon-modifier {
            color: #ff9800; 
        }

        .icon-supprimer {
            color: #e53935; 
        }

        .icon-modifier:hover, .icon-supprimer:hover {
            transform: scale(1.2);
        }
    </style>
</head>
<body class="animate-in">
    <center><h1>➕Liste des Matériels</h1></center>
    
   
    <div class="search-container">
        <div class="search-input-wrapper">
            <i class="fas fa-search"></i>
            <input 
                type="text" 
                id="liveSearch"
                class="search-bar" 
                placeholder="Rechercher par type, numéro ou marque..."
                value="<?= htmlspecialchars($search) ?>"
                autocomplete="off"
            >
        </div>
    </div>

    <?php if (!empty($search)): ?>
    <div class="search-results-info">
        <span class="badge"><?= $totalRow['total'] ?> résultat(s)</span>
    </div>
    <?php endif; ?>

    <table>
        <tr>
            <th>Type Matériel</th>
            <th>Numéro d'inventaire</th>
            <th>Marque</th>
            <th>Réclamations Traitées</th>
            <th>Réclamations Non Traitées</th>
            <th>Nombre de Consommables</th>
            <th>Commentaire</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()):
            $numinventaire = $row["numinventaire"];
            $type = $row["type_materiel"];
            $nb_traitees = $reclamations[$numinventaire]['traitees'] ?? 0;
            $nb_non_traitees = $reclamations[$numinventaire]['non_traitees'] ?? 0;
            if ($type === 'Imprimante' || $type === 'Photocopieur') {
                $nb_consommables = $consommables[$numinventaire] ?? 0;
            } else {
                $nb_consommables = '_';
            }
        ?>
            <tr data-id="<?= htmlspecialchars($row['numinventaire']) ?>">
                <td class="type"><?= htmlspecialchars($row["type_materiel"]) ?></td>
                <td class="numinventaire"><?= htmlspecialchars($row["numinventaire"]) ?></td>
                <td class="marque"><?= htmlspecialchars($row["marque"]) ?></td>
                <td><?= $nb_traitees ?></td>
                <td><?= $nb_non_traitees ?></td>
                <td><?= $nb_consommables ?></td>
                <td class="commentaire"><?= htmlspecialchars($row["commentaire"] ?? '') ?></td>
                <td>
                    <i class="fas fa-edit icon-modifier" title="Modifier"></i>
                    <i class="fas fa-trash icon-supprimer" title="Supprimer"></i>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <div class="pagination">
    <?php
    $range = 2;
    $searchParam = !empty($search) ? '&search=' . urlencode($search) : '';

    if ($page > 1) {
        echo '<a href="?page='.($page-1).$searchParam.'" class="nav">◀</a>';
    }

    if ($page > $range + 1) {
        echo '<a href="?page=1'.$searchParam.'">1</a>';
        echo '<span class="dots">...</span>';
    }

    for ($i = max(1, $page - $range); $i <= min($totalPages, $page + $range); $i++) {
        if ($i == $page) {
            echo '<a class="active">'.$i.'</a>';
        } else {
            echo '<a href="?page='.$i.$searchParam.'">'.$i.'</a>';
        }
    }

    if ($page < $totalPages - $range) {
        echo '<span class="dots">...</span>';
        echo '<a href="?page='.$totalPages.$searchParam.'">'.$totalPages.'</a>';
    }

    if ($page < $totalPages) {
        echo '<a href="?page='.($page+1).$searchParam.'" class="nav">▶</a>';
    }
    ?>
    </div>

    <div class="center-link">
        <a href="technicien.php" class="retour">
            ← Retour 
        </a>
    </div>

    <script>
   
    let searchTimeout;
    const searchInput = document.getElementById('liveSearch');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const searchValue = this.value.trim();
            
            searchTimeout = setTimeout(() => {
                const currentUrl = new URL(window.location.href);
                if (searchValue) {
                    currentUrl.searchParams.set('search', searchValue);
                } else {
                    currentUrl.searchParams.delete('search');
                }
                currentUrl.searchParams.set('page', '1');
                window.location.href = currentUrl.toString();
            }, 1000);
        });
    }

    
    document.querySelectorAll(".icon-modifier").forEach(icon => {
        icon.addEventListener("click", function () {
            const row = this.closest("tr");
            const id = row.dataset.id;
            window.location.href = "update_materiel.php?numinventaire=" + encodeURIComponent(id);
        });
    });

    
    document.querySelectorAll(".icon-supprimer").forEach(icon => {
        icon.addEventListener("click", function () {
            const row = this.closest("tr");
            const id = row.dataset.id;
            console.log("Suppression id =", id);
            if(confirm("Voulez-vous vraiment supprimer ce matériel ?")){
                fetch("delete_materiel.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: `numinventaire=${encodeURIComponent(id)}`
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success){
                        row.remove();
                    } else {
                        alert("Échec de la suppression : " + (data.error || "Erreur inconnue"));
                    }
                })
                .catch(() => alert("Erreur de connexion au serveur"));
            }
        });
    });
    </script>
</body>
</html>