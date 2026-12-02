<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Utilisateur - SNIT</title>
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
    <center><h1>👤Liste des Utilisateurs</h1></center>
    
    <?php
    $limit = 10;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;

    $search = isset($_GET['search']) ? trim($_GET['search']) : '';

    $cox = mysqli_connect("localhost", "root", "", "bd") or die("Connexion échouée");

    $whereClause = "";
    if (!empty($search)) {
        $searchEscaped = mysqli_real_escape_string($cox, $search);
        $whereClause = "WHERE ncin LIKE '%$searchEscaped%' 
                        OR nom LIKE '%$searchEscaped%' 
                        OR prenom LIKE '%$searchEscaped%'
                        OR type LIKE '%$searchEscaped%'
                        OR matricule LIKE '%$searchEscaped%'
                        OR tel LIKE '%$searchEscaped%'";
    }

    $totalResult = $cox->query("SELECT COUNT(*) AS total FROM utilisateur $whereClause");
    $totalRow = $totalResult->fetch_assoc();
    $totalPages = ceil($totalRow['total'] / $limit);

$result = $cox->query("SELECT * FROM utilisateur $whereClause ORDER BY date_creation DESC LIMIT $limit OFFSET $offset");    ?>

    <div class="search-container">
        <div class="search-input-wrapper">
            <i class="fas fa-search"></i>
            <input 
                type="text" 
                id="liveSearch"
                class="search-bar" 
                placeholder="Rechercher par nom, prénom, CIN, matricule..."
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
            <th>NumCIN</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Mot de passe</th>
            <th>Type utilisateur</th>
            <th>Matricule</th>
            <th>Téléphone</th>
            <th>Actions</th>
        </tr>
        <?php
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr data-ncin='{$row['ncin']}'>
                    <td>{$row['ncin']}</td>
                    <td>{$row['nom']}</td>
                    <td>{$row['prenom']}</td>
                    <td>{$row['motdepasse']}</td>
                    <td>{$row['type']}</td>
                    <td>{$row['matricule']}</td>
                    <td>{$row['tel']}</td>
                    <td>
                        <i class='fas fa-edit icon-modifier' title='Modifier'></i>
                        <i class='fas fa-trash icon-supprimer' title='Supprimer'></i>
                    </td>
                </tr>";
        }
        mysqli_close($cox);
        ?>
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
        <a href="technicien.php?section=gestion-utilisateurs" class="retour">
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
            const ncin = row.dataset.ncin;
            window.location.href = "modifier.php?ncin=" + encodeURIComponent(ncin);
        });
    });

    document.querySelectorAll(".icon-supprimer").forEach(icon => {
        icon.addEventListener("click", function () {
            const row = this.closest("tr");
            const ncin = row.dataset.ncin;
            if(confirm("Voulez-vous vraiment supprimer cet utilisateur ?")){
                window.location.href = "supprimer.php?ncin=" + encodeURIComponent(ncin);
            }
        });
    });
    </script>
</body>
</html>