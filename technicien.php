<?php
ob_start();
session_start();

if (!isset($_SESSION['matricule']) || !isset($_SESSION['type']) || $_SESSION['type'] !== 'technicien') {
    header("Location: connexion.php");
    exit();
}

$technicien_nom = '';
$technicien_prenom = '';
$technicien_matricule = '';

if (isset($_SESSION['matricule'])) {
    $conn_tech = new mysqli("localhost", "root", "", "bd");
    if (!$conn_tech->connect_error) {
        $stmt = $conn_tech->prepare("SELECT nom, prenom, matricule FROM utilisateur WHERE matricule = ?");
        $stmt->bind_param("s", $_SESSION['matricule']);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $technicien_nom = $row['nom'];
            $technicien_prenom = $row['prenom'];
            $technicien_matricule = $row['matricule'];
        }
        $stmt->close();
        $conn_tech->close();
    }
}


if (isset($_GET['clear_search'])) {
    unset($_SESSION['search_agent_data']);
    unset($_SESSION['search_materiel_data']);
    header("Location: technicien.php?section=reclamation");
    exit;
}

$limit_reclamation = 10;
$page_reclamation = isset($_GET['page_reclamation']) ? (int)$_GET['page_reclamation'] : 1;
if ($page_reclamation < 1) $page_reclamation = 1;
$offset_reclamation = ($page_reclamation - 1) * $limit_reclamation;


$limit_type = 10;
$page_type = isset($_GET['page_type']) ? (int)$_GET['page_type'] : 1;
if ($page_type < 1) $page_type = 1;
$offset_type = ($page_type - 1) * $limit_type;

$search_type = isset($_GET['search_type']) ? trim($_GET['search_type']) : '';

// Pagination for Direction
$limit_dir = 10;
$page_dir = isset($_GET['page_dir']) ? (int)$_GET['page_dir'] : 1;
if ($page_dir < 1) $page_dir = 1;
$offset_dir = ($page_dir - 1) * $limit_dir;

$search_dir = isset($_GET['search_dir']) ? trim($_GET['search_dir']) : '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Technicien</title>
    <link rel="icon" href="snit.png" type="image/png" />
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        
        .modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.8);
}

.modal-content {
    background-color: #1e1e1e;
    margin: 10% auto;
    padding: 20px;
    border: 2px solid #f2c94c;
    border-radius: 12px;
    width: 90%;
    max-width: 500px;
}

.close-btn {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close-btn:hover {
    color: #f2c94c;
}

        th {
            background-color: #333;
           
        }

        .logout-container {
        margin-top: 200px;
    position: absolute;
    top: 20px;
    right: 20px;
}


.logout-button {
    background-color: #e74c3c;
    color: white;
    
    padding: 6px 12px;
    font-size: 17px;
    border-radius: 6px;
    text-decoration: none;
   
}

.logout-button:hover {
    background-color: #520606ff;
}


       body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', sans-serif;
    background-color: #181818 !important; /* Match content background */
    color: #f9f9f9;
    min-height: 100%;
    height: 100%;
}

       .container {
    display: flex;
    min-height: 100vh; /* Full viewport height */
    height: auto;
    background-color: #181818;
}
    .sidebar {
    width: 220px;
    background-color: #1c1c1c;
    padding-top: 20px;
    border-right: 1px solid #333;
    min-height: 100vh; /* Ensure it fills height */
}

        .sidebar button {
            display: block;
            width: 100%;
            padding: 15px;
            border: none;
            background: none;
            text-align: left;
            font-size: 16px;
            color: #f9f9f9;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }

        .sidebar button:hover {
            background-color: #2a2a2a;
            padding-left: 20px;
        }

        .sidebar button.active-menu {
            background-color: #f2c94c;
            color: #000;
            font-weight: 600;
        }

        .submenu {
            max-height: 0;
            overflow: hidden;
            background-color: #161616;
            transition: max-height 0.3s ease;
        }

        .submenu.active {
            max-height: 200px;
        }

        .submenu button {
            padding: 12px 15px 12px 35px;
            font-size: 14px;
            color: #ccc;
        }

        .submenu button:hover {
            background-color: #2a2a2a;
            color: #f2c94c;
            padding-left: 40px;
        }

        .submenu button::before {
            content: '→';
            position: absolute;
            left: 20px;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .submenu button:hover::before {
            opacity: 1;
        }

        .content {
    flex-grow: 1;
    flex: 1;
    padding: 40px;
    background-color: #181818;
    min-height: 100vh; /* Ensure it fills height */
}

        .form-section {
    display: none;
    min-height: calc(100vh - 160px); /* Account for header and padding */
    background-color: #181818;
}

      .form-section.active {
    display: block;
    animation: fadeIn 0.5s ease-in-out;
}

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        form {
            max-width: 600px;
        }

        h2 {
            margin-bottom: 20px;
            color: #f2c94c;
        }
        
      .form-style {
    background-color: #1e1e1e;
    padding: 30px 40px;
    border-radius: 16px;
    box-shadow: 0 0 12px rgba(255, 255, 255, 0.08);
    width: 100%;
    max-width: 400px;
    margin-bottom: 0;
}
       .ligne-reclamation {
    background-color: #eb6a77ff;
    transition: background-color 0.3s ease;
}

.ligne-reclamation.traitee {
    background-color:  #a5d6a7 !important;
}

.check-traite {
    width: 20px;
    height: 20px;
    cursor: pointer;
}
.checkbox-orange {
    background-color: orange !important;
}

.btn-export-pdf {
    padding: 8px 16px;
    font-size: 13px;
    font-weight: 500;
    color: #fff;
    background-color: #444;
    border: 1px solid #666;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

.btn-export-pdf:hover {
    background-color: #2196f3;
    color: #fff;
    transform: scale(1.05);
    box-shadow: 0 4px 8px rgba(0,0,0,0.4);
}
.header-title {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 15px;
    margin-top: 10px;
}

.header-title h1 {
    color: white;
    font-size: 24px;
    margin: 0;
}
@keyframes clignoter {
  0%, 100% {
    transform: scale(1);
    opacity: 1;
  }
  50% {
    transform: scale(1.2);
    opacity: 0.7;
  }
}
.notification {
    
    background-color: #e64b3aff;
    color: black;
    font-weight: bold;
    padding: 6px 12px;
    border-radius: 50px;
    font-size: 14px;
    box-shadow: 0 0 6px rgba(255, 0, 0, 0.5);
    animation: clignoter 1.5s infinite;
}
input[readonly],
input[disabled],
textarea[readonly],
textarea[disabled] {
    background: linear-gradient(135deg, #1a1a1a 0%, #141414 100%) !important;
    border-color: #333 !important;
    color: #888 !important;
    cursor: not-allowed !important;  /* Add !important here */
    opacity: 0.7;
}

    </style>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>




<style>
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

/* Dropdown Styling */
.select2-container--default .select2-dropdown {
    background: #1e1e1e !important;
    border: 2px solid #6a5cff !important;
    border-radius: 10px !important;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5) !important;
    margin-top: 4px !important;
}
.required {
  color: red;
  font-weight: bold;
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

.select2-container--default .select2-results__option[aria-disabled="true"] {
    color: #666 !important;
    background: #1a1a1a !important;
    cursor: not-allowed !important;
}

.select2-container--default .select2-results > .select2-results__options {
    max-height: 300px !important;
    overflow-y: auto !important;
}

/* Scrollbar Styling */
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

/* Loading State */
.select2-container--default .select2-results__option.loading-results {
    color: #999 !important;
    background: #1e1e1e !important;
}

/* No Results Message */
.select2-container--default .select2-results__option.select2-results__message {
    color: #999 !important;
    background: #1e1e1e !important;
    font-style: italic !important;
}

/* Multiple Select (if needed) */
.select2-container--default .select2-selection--multiple {
    background: linear-gradient(135deg, #2c2c2c 0%, #1e1e1e 100%) !important;
    border: 2px solid #444 !important;
    border-radius: 10px !important;
    min-height: 48px !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background: linear-gradient(135deg, #6a5cff, #9b7bff) !important;
    border: none !important;
    border-radius: 6px !important;
    color: #fff !important;
    padding: 4px 8px !important;
    margin: 4px !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    color: #fff !important;
    margin-right: 6px !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
    color: #ff5252 !important;
}

/* ============================================
   MODERN INPUT STYLES - MATCHING SELECT2 DESIGN
   ============================================ */

input[type="text"]:not(.search-bar),
input[type="date"],
input[type="number"],
input[type="email"],
input[type="password"],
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

input[type="text"]:not(.search-bar):hover,
input[type="date"]:hover,
input[type="number"]:hover,
input[type="email"]:hover,
input[type="password"]:hover,
textarea:hover {
    border-color: #6a5cff !important;
    box-shadow: 0 4px 8px rgba(106, 92, 255, 0.2) !important;
}

input[type="text"]:not(.search-bar):focus,
input[type="date"]:focus,
input[type="number"]:focus,
input[type="email"]:focus,
input[type="password"]:focus,
textarea:focus {
    border-color: #6a5cff !important;
    box-shadow: 0 0 0 3px rgba(106, 92, 255, 0.1) !important;
}


.modern-select-wrapper {
    position: relative;
    display: inline-block;
    width: 300px;
}

.modern-select {
    width: 100%;
    padding: 12px 40px 12px 16px;
    font-size: 15px;
    font-family: 'Segoe UI', sans-serif;
    color: #f9f9f9;
    background: linear-gradient(135deg, #2c2c2c 0%, #1e1e1e 100%);
    border: 2px solid #444;
    border-radius: 10px;
    cursor: pointer;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    outline: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
}

.modern-select:hover {
    border-color: #f2c94c;
    box-shadow: 0 6px 12px rgba(242, 201, 76, 0.2);
}

.modern-select:focus {
    border-color: #f2c94c;
    box-shadow: 0 0 0 3px rgba(242, 201, 76, 0.1);
}

.modern-select-wrapper::after {
    content: '▼';
    position: absolute;
    top: 50%;
    right: 16px;
    transform: translateY(-50%);
    pointer-events: none;
    color: #f2c94c;
    font-size: 12px;
    transition: transform 0.3s ease;
}

.modern-select-wrapper:hover::after {
    transform: translateY(-50%) rotate(180deg);
}

.modern-select option {
    background-color: #1e1e1e;
    color: #f9f9f9;
    padding: 10px;
}

.param-subsection {
    animation: slideIn 0.4s ease-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.btn-normal {
    width: auto;
    min-width: 180px;
    padding: 10px 20px;
}

.search-container {
    width: 100%;
    margin: 25px 0;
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
    width: 450px;
    height: 52px;
    padding: 0 20px 0 50px;
    font-size: 16px;
    border: 2px solid #444;
    border-radius: 12px;
    background: #1e1e1e;
    color: #fff;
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
    color: #666;
}
.search-container {
    width: 100%;
    margin: 25px 0;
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
    width: 450px;
    height: 52px;
    padding: 0 20px 0 50px;
    font-size: 16px;
    border: 2px solid #444;
    border-radius: 12px;
    background: #1e1e1e;
    color: #fff;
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
    color: #666;
}

.search-results-info {
    width: 100%;
    margin: 0 0 20px 0;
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

.sidebar button[onclick*="toggleSubmenu"]::after {
    content: '▼';
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 14px;
    color: #888;
    transition: all 0.3s ease;
}

.sidebar button[onclick*="toggleSubmenu"]:hover::after {
    color: #f2c94c;
}

/* Rotate arrow when submenu is open */
.sidebar button[onclick*="toggleSubmenu"].menu-open::after {
    transform: translateY(-50%) rotate(180deg);
    color: #f2c94c;
}
#nbReclamations{
    cursor: pointer;
}

</style>

</head>

<body>
    <?php
$connNotif = new mysqli("localhost", "root", "", "bd");
$nbReclamationsNonTraitees = 0;

if (!$connNotif->connect_error) {
    $sqlNotif = "SELECT COUNT(*) AS total FROM demandemaintenance WHERE etat != 'traitée'";
    $resNotif = $connNotif->query($sqlNotif);
    if ($resNotif && $resNotif->num_rows > 0) {
        $rowNotif = $resNotif->fetch_assoc();
        $nbReclamationsNonTraitees = $rowNotif['total'];
    }
    $connNotif->close();
}
?>

 <header>
    <img src="snit.png">
    <div class="header-title">
        <h1>Gestion Matériel – Interface Technicien</h1>
        <div class="notification" id="nbReclamations" onclick="showSection('reclamation')">
            <i class="fas fa-bell" ></i>
            <span id="nbReclamations"><?php echo $nbReclamationsNonTraitees ?? 0; ?></span>
        </div>
    </div>
    <?php if ($technicien_nom): ?>
    <div style="position: absolute; top: 20px; left: 20px; color: #ffffff; font-size: 16px; font-weight: 600;">
        👤 <?php echo htmlspecialchars($technicien_prenom . ' ' . $technicien_nom . ' (' . $technicien_matricule . ')'); ?>
    </div>
    <?php endif; ?>
</header>



    <div class="container">
        <div class="sidebar">
            <button onclick="showSection('gestion-utilisateurs')">👥 Gestion Utilisateurs</button>
            <button onclick="showSection('materiel')">➕ Matériel</button>
            <button onclick="showSection('affecter')">🔗 Affectation</button>
            <button onclick="showSection('reclamation')">📝 Consulter Réclamations</button>
            <button onclick="toggleSubmenu()">⚙️ Paramétrage </button>
            <div id="submenu-parametres" class="submenu">
                <button onclick="showSection('type-materiel')">📦 Type Matériel</button>
                <button onclick="showSection('direction')">🏢 Direction</button>
            </div>
        </div>
       
        <div class="content">

<!-- SECTION GESTION UTILISATEURS -->
<!-- SECTION GESTION UTILISATEURS -->
<div id="gestion-utilisateurs" class="form-section">
    <h2>Ajouter un Utilisateur</h2>
    <div class="form-style">
        <form action="ajout.php" method="post" onsubmit="return validateUserForm()">
            <input type="hidden" name="section" value="gestion-utilisateurs">
            
            <label>Numéro de Carte (NumCIN)</label>
            <input type="text" name="nci" id="nci_user"  />
            
            <label>Nom <span class="required">*</span></label>
            <input type="text" name="nom" id="nom_user" required />
            
            <label>Prénom <span class="required">*</span></label>
            <input type="text" name="prn" id="prn_user" required />
            
            <label>Mot de passe <span class="required">*</span></label>
            <div style="position: relative;">
                <input type="password" name="motdepasse" id="motdepasse_user" required style="padding-right: 45px;" />
                <i class="fa-solid fa-eye-slash" id="togglePasswordUser" 
                   style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #999; font-size: 18px;"></i>
            </div>
            
            <label>Type utilisateur <span class="required">*</span></label>
            <div style="display: flex; gap: 20px; margin: 10px 0 20px 0;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: #fff;">
                    <input type="radio" name="type" value="agent" required style="width: 18px; height: 18px; cursor: pointer; accent-color: #6a5cff;">
                    <span>👤 Agent</span>
                </label>
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: #fff;">
                    <input type="radio" name="type" value="technicien" required style="width: 18px; height: 18px; cursor: pointer; accent-color: #6a5cff;">
                    <span>🛠️ Technicien</span>
                </label>
            </div>
            
            <label>Matricule <span class="required">*</span></label>
            <input type="text" name="matricule" id="matricule_user" required />
            
            <label>Téléphone</label>
            <input type="text" name="tel" id="tel_user" />
            
            <div style="display: flex; justify-content: center; gap: 10px; margin-top: 20px;">
                <button type="submit" name="ajouter_utilisateur" style="padding: 10px 24px; font-size: 16px; background: linear-gradient(135deg, #6a5cff, #9b7bff); border: none; border-radius: 8px; color: white; cursor: pointer; font-weight: 600;">
                    ✅ Ajouter
                </button>
                <button type="reset" style="padding: 10px 24px; font-size: 16px; background: #444; border: none; border-radius: 8px; color: white; cursor: pointer;">
                    ↺ Annuler
                </button>
            </div>
        </form>
    </div>
    
    <div class="link-box" style="position: fixed; bottom: 20px; right: 20px;">
        <a href="afficher.php" >
            ↪ Voir tous les utilisateurs
        </a>
    </div>
</div>



            <div id="materiel" class="form-section active">
       

                <h2>Ajouter un Matériel</h2>
                 <div class="form-style">
                    <form method="POST" action="technicien.php">
                       <label>Type Matériel:</label>
                        <?php
$conn = new mysqli("localhost", "root", "", "bd");
if ($conn->connect_error) {
    die("Erreur connexion");
}

$types = $conn->query("SELECT id_mat, libelle_mat FROM type_mat ORDER BY libelle_mat");
?>

<select name="type_materiel" class="select2" required>
    <option value="">-- Choisir Matériel --</option>
    <?php while ($row = $types->fetch_assoc()) { ?>
        <option value="<?= $row['libelle_mat'] ?>">
            <?= $row['libelle_mat'] ?>
        </option>
    <?php } ?>
</select>

                        <label>Numéro d'inventaire:</label>
                        <input type="text" name="numinventaire" required>

                        <label>Marque:</label>
                        <input type="text" name="marque" required>
                        <div class="form-group">
    <label>Numéro de série</label>
    <input type="text" name="num_serie" required>
</div>

                        <label>État du matériel</label>
<select name="etat" class="select2" required>
    <option value="">-- Choisir l'état --</option>
    <option value="EN BON ETAT">EN BON ETAT</option>
    <option value="EN PANNE">EN PANNE</option>
    <option value="EN MAINTENANCE">EN MAINTENANCE</option>
    <option value="REFORME">REFORME</option>
</select>

                        <label>Commentaire:</label>
                      <textarea id="com" name="com" rows="6" cols="55" placeholder="observation....." ></textarea>

                     <div style="display: flex; justify-content: center; gap: 10px; margin-top: 10px;">
                         <button type="submit" name="ajouter_materiel" style="padding: 8px 16px; font-size: 17px;">Enregistrer</button>
                   
                         <button style="padding: 8px 16px; font-size: 17px;" type="reset">Annuler</button>
                      </div>
                      <div class="link-box" style="position: fixed; bottom: 20px; right: 20px;">
                           <a href="liste_materiel.php">↪ Voir la liste des matériels ajoutés</a>
                        </div>
                    </form>
                </div>
                
                <?php
                $sectionActive = $_POST['section'] ?? 'materiel';
                if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["ajouter_materiel"])) {
                     $conn = new mysqli("localhost", "root", "", "bd");
                if ($conn->connect_error) {
                     echo "<p class='message'>❌ Erreur connexion: " . $conn->connect_error . "</p>";
                exit;
                 }
                 
                  $type = $_POST["type_materiel"] ?? '';
                  $numinventaire = $_POST["numinventaire"] ?? '';
                  $marque = $_POST["marque"] ?? '';
                  $com = $_POST["com"] ?? '';
                  $num_serie = $_POST['num_serie'];
                  $etat = $_POST['etat'];


                 $verif_numinventaire = $conn->prepare("SELECT * FROM materiel WHERE numinventaire = ?");
                 $verif_numinventaire->bind_param("s", $numinventaire);
                 $verif_numinventaire->execute();
                 $result_numinventaire = $verif_numinventaire->get_result();
               
                 
                 if ($result_numinventaire->num_rows > 0) {
                     echo "<p class='message' style='color: #ff4d4f;'>⚠️ Ce Numéro d'inventaire existe déjà.</p>";
                    } 
                 else {
                   $stmt = $conn->prepare("INSERT INTO materiel (type_materiel, numinventaire, marque, commentaire, num_serie, Etat) VALUES (?, ?, ?, ?, ?, ?)");
                   $stmt->bind_param("ssssss", $type, $numinventaire, $marque, $com, $num_serie, $etat);

                       if ($stmt->execute()) {
                          header("Location: liste_materiel.php");
                        exit;
                      } else {
                         echo "<p class='message' style='color: #ff4d4f;'>❌ Erreur lors de l'ajout: " . $stmt->error . "</p>";
                      }
                   $stmt->close(); 
                }

               $verif_numinventaire->close();
                $conn->close();
                  }
                 ?>
            </div>

<?php
$conn = new mysqli("localhost", "root", "", "bd");
if ($conn->connect_error) {
    die("<p class='message'>❌ Erreur connexion: " . $conn->connect_error . "</p>");
}

$sql_agents = "SELECT matricule, nom, prenom FROM utilisateur WHERE type= 'agent'";
$result_agents = $conn->query($sql_agents);
?>

<div id="affecter" class="form-section">
    <h2>Affecter un Matériel</h2>
    <div class="form-style">
    <form method="POST" action="technicien.php">
        <input type="hidden" name="section" value="affecter">
        <label>Agent:</label>
        <select name="agent" class="select2" required>
            <option value="">-- Choisir Agent --</option>
            <?php
            if ($result_agents && $result_agents->num_rows > 0) {
                while ($row = $result_agents->fetch_assoc()) {
                    echo "<option value='" . htmlspecialchars($row['matricule']) . "'>"  . ($row['matricule']) ."--"
                         . htmlspecialchars($row['nom']) . " " . htmlspecialchars($row['prenom']) . "</option>";
                }
            } else {
                echo "<option disabled>Aucun agent trouvé</option>";
            }
            ?>
             </select>
        <label>Type Matériel:</label>
        <select id="typeMateriel" onchange="chargerSousListe(this.value)" class="select2" required>
            <option value="">-- Choisir Type --</option>
        </select>
        <select name="materiel_agent" id="listeMateriel" onchange="remplirNuminv(this.value)" class="select2" style="display:none;">
            <option value="">-- Choisir Type --</option>
        </select>
       
         <label for="num_materiel">Numéro d'inventaire du matériel:</label>
         <input type="text" id="num_materiel" name="num_materiel" readonly>


 <label>Direction</label>
<select name="direction" class="select2" required>
    <option value="">-- Choisir une direction --</option>
    <?php
    $req = $conn->query("SELECT id_dir, libelle_dir FROM type_direction ORDER BY libelle_dir");
    while ($row = $req->fetch_assoc()) {
        echo "<option value='".$row['id_dir']."'>".$row['libelle_dir']."</option>";
    }
    ?>
</select>

            <label>Numéro de bureau</label>
            <input type="text" name="num_bureau" required>




         
         <label for="date_affectation">Date d'affectation :</label>
<input type="date" id="date_affectation" name="date_affectation" required>

        <label for="commentaire">Commentaire:</label>
        <textarea id="commentaire" name="commentaire" rows="6" cols="55" placeholder="observation....." ></textarea>

            <div style="display: flex; justify-content: center; gap: 10px; margin-top: 10px;">
               <button type="submit" name="ajouter_affectation" style="padding: 8px 16px; font-size: 17px;">Enregistrer</button>
                   
                    <button style="padding: 8px 16px; font-size: 17px;" type="reset">Annuler</button>
                    </div>
        <div class="link-box" style="position: fixed; bottom: 20px; right: 20px;">
    <a href="liste_affectation.php" >↪ Voir la liste des affectations</a>
        </div>

    </form>  
    </div>
    <script>
function chargerTypes() {
    fetch('get_types.php')
        .then(res => res.json())
        .then(data => {
            const selectType = document.getElementById('typeMateriel');
            selectType.innerHTML = '<option value="">-- Choisir Matériel --</option>';
            data.forEach(type => {
                const option = document.createElement('option');
                option.value = type.type_materiel;
                option.textContent = type.type_materiel;
                selectType.appendChild(option);
            });
        })
        .catch(err => console.error(err));
}

function chargerSousListe(type) {
    if (!type) return;
    fetch('get_materiels_by_type.php?type=' + encodeURIComponent(type))
        .then(res => res.json())
        .then(data => {
            const selectMateriel = document.getElementById('listeMateriel');
            const champNum = document.getElementById('num_materiel');

            selectMateriel.innerHTML = '';

            if (data.length === 1) {
    selectMateriel.style.display = 'block';
    selectMateriel.innerHTML = `
        <option value="${data[0].numinventaire}" selected>
            ${data[0].marque} (N°: ${data[0].numinventaire})
        </option>
    `;
    champNum.value = data[0].numinventaire;

    if ($(selectMateriel).hasClass("select2-hidden-accessible")) {
        $(selectMateriel).trigger('change');
    }
} else if (data.length > 1) {
                selectMateriel.style.display = 'block';
                selectMateriel.innerHTML = '<option value="">-- Choisir --</option>';
                data.forEach(m => {
                    const option = document.createElement('option');
                    option.value = m.numinventaire;
                    option.textContent = `${m.marque} (N°: ${m.numinventaire})`;
                    selectMateriel.appendChild(option);
                });
                champNum.value = '';
            } else {
                champNum.value = '';
                selectMateriel.style.display = 'none';

                selectMateriel.innerHTML = '';
            }
        })
        .catch(err => console.error(err));
}

function remplirNuminv(num) {
    document.getElementById('num_materiel').value = num || '';
}

document.addEventListener('DOMContentLoaded', () => {
    chargerTypes(); 
    document.getElementById('typeMateriel').addEventListener('change', function() {
        chargerSousListe(this.value);
    });
});

</script>
    <?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["ajouter_affectation"])) {

    $conn = new mysqli("localhost", "root", "", "bd");
    if ($conn->connect_error) {
        die("<p class='message'>❌ Connexion échouée: " . $conn->connect_error . "</p>");
    }

    $id_agent = $_POST["agent"]; 
    $id_materiel = $_POST["materiel_agent"]  ?? $_POST["num_materiel"] ?? null; 
    $date_affectation = str_replace('T', ' ', $_POST["date_affectation"]) . ':00';
    $commentaire = $_POST["commentaire"]; 

    $id_direction = $_POST['direction'];
$num_bureau = $_POST['num_bureau'];


    $check = $conn->prepare("SELECT * FROM affectation WHERE id_agent = ? AND id_materiel = ? AND date_affectation = ?");
    $check->bind_param("sss", $id_agent, $id_materiel, $date_affectation);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "<p class='message' style='color: #ff4d4f;'>⚠️ Cette affectation existe déjà.</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO affectation (id_agent, id_materiel, date_affectation, commentaire, num_bureau, direction) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $id_agent, $id_materiel, $date_affectation, $commentaire, $num_bureau, $id_direction);

        if ($stmt->execute()) {
         header("Location: liste_affectation.php");
        exit;

    } else {
        echo "<p class='message' style='color: #ff4d4f;'>❌ Erreur lors de l'ajout: " . $stmt->error . "</p>";
     }


        $stmt->close();
    }

    $check->close();
    $conn->close();
}
?>
</div>
<?php
// Traitement de la recherche par AGENT
$search_performed_agent = false;
$search_results_agent = [];
$date_debut_agent = '';
$date_fin_agent = '';
$matricule_search = '';
$etat_traite_agent = false;
$etat_non_traite_agent = false;
$etat_tous_agent = false;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["rechercher_agent"])) {
    // Store search data in session
    $_SESSION['search_agent_data'] = [
        'date_debut' => $_POST['date_debut_agent'] ?? '',
        'date_fin' => $_POST['date_fin_agent'] ?? '',
        'matricule' => $_POST['matricule_search'] ?? '',
        'etat_traite' => isset($_POST['etat_traite_agent']),
        'etat_non_traite' => isset($_POST['etat_non_traite_agent']),
        'etat_tous' => isset($_POST['etat_tous_agent'])
    ];
    
    // Redirect to avoid form resubmission
    header("Location: technicien.php?section=reclamation&search_agent=1");
    exit;
}

// Check if we should display agent search results
if (isset($_GET['search_agent']) && isset($_SESSION['search_agent_data'])) {
    $search_performed_agent = true;
    $search_data = $_SESSION['search_agent_data'];
    
    $date_debut_agent = $search_data['date_debut'];
    $date_fin_agent = $search_data['date_fin'];
    $matricule_search = $search_data['matricule'];
    $etat_traite_agent = $search_data['etat_traite'];
    $etat_non_traite_agent = $search_data['etat_non_traite'];
    $etat_tous_agent = $search_data['etat_tous'];
    
    $conn = new mysqli("localhost", "root", "", "bd");
    if (!$conn->connect_error) {
        $sql = "SELECT 
                    u.matricule,
                    u.nom,
                    u.prenom,
                    m.type_materiel,
                    m.numinventaire,
                    COUNT(DISTINCT d.id) as nombre_reclamations
                FROM demandemaintenance d
                JOIN materiel m ON d.id_materiel = m.numinventaire
                JOIN utilisateur u ON d.id_agent = u.matricule
                WHERE 1=1";
        
        if (!empty($date_debut_agent)) {
            $sql .= " AND DATE(d.date_demande) >= '" . $conn->real_escape_string($date_debut_agent) . "'";
        }
        if (!empty($date_fin_agent)) {
            $sql .= " AND DATE(d.date_demande) <= '" . $conn->real_escape_string($date_fin_agent) . "'";
        }
        if (!empty($matricule_search)) {
            $sql .= " AND u.matricule LIKE '%" . $conn->real_escape_string($matricule_search) . "%'";
        }
        
        if (!$etat_tous_agent) {
            if ($etat_traite_agent && !$etat_non_traite_agent) {
                $sql .= " AND d.etat = 'traitée'";
            } elseif ($etat_non_traite_agent && !$etat_traite_agent) {
                $sql .= " AND d.etat != 'traitée'";
            }
        }
        
        $sql .= " GROUP BY u.matricule, u.nom, u.prenom, m.type_materiel, m.numinventaire
                  ORDER BY nombre_reclamations DESC, u.nom, u.prenom";
        
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $search_results_agent[] = $row;
            }
        }
        $conn->close();
    }
}

// Traitement de la recherche par MATERIEL
$search_performed_materiel = false;
$search_results_materiel = [];
$date_debut_materiel = '';
$date_fin_materiel = '';
$materiel_search = '';
$numinventaire_search = '';
$etat_traite_materiel = false;
$etat_non_traite_materiel = false;
$etat_tous_materiel = false;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["rechercher_materiel"])) {
    // Store search data in session
    $_SESSION['search_materiel_data'] = [
        'date_debut' => $_POST['date_debut_materiel'] ?? '',
        'date_fin' => $_POST['date_fin_materiel'] ?? '',
        'materiel' => $_POST['materiel_search'] ?? '',
        'numinventaire' => $_POST['numinventaire_search'] ?? '',
        'etat_traite' => isset($_POST['etat_traite_materiel']),
        'etat_non_traite' => isset($_POST['etat_non_traite_materiel']),
        'etat_tous' => isset($_POST['etat_tous_materiel'])
    ];
    
    // Redirect to avoid form resubmission
    header("Location: technicien.php?section=reclamation&search_materiel=1");
    exit;
}

// Check if we should display materiel search results
if (isset($_GET['search_materiel']) && isset($_SESSION['search_materiel_data'])) {
    $search_performed_materiel = true;
    $search_data = $_SESSION['search_materiel_data'];
    
    $date_debut_materiel = $search_data['date_debut'];
    $date_fin_materiel = $search_data['date_fin'];
    $materiel_search = $search_data['materiel'];
    $numinventaire_search = $search_data['numinventaire'];
    $etat_traite_materiel = $search_data['etat_traite'];
    $etat_non_traite_materiel = $search_data['etat_non_traite'];
    $etat_tous_materiel = $search_data['etat_tous'];
    
    $conn = new mysqli("localhost", "root", "", "bd");
    if (!$conn->connect_error) {
        $sql = "SELECT 
                    m.type_materiel,
                    m.numinventaire,
                    m.Etat as etat_materiel,
                    m.marque,
                    m.num_serie,
                    COUNT(DISTINCT d.id) as nombre_reclamations
                FROM demandemaintenance d
                JOIN materiel m ON d.id_materiel = m.numinventaire
                WHERE 1=1";
        
        if (!empty($date_debut_materiel)) {
            $sql .= " AND DATE(d.date_demande) >= '" . $conn->real_escape_string($date_debut_materiel) . "'";
        }
        if (!empty($date_fin_materiel)) {
            $sql .= " AND DATE(d.date_demande) <= '" . $conn->real_escape_string($date_fin_materiel) . "'";
        }
        if (!empty($materiel_search)) {
            $sql .= " AND m.type_materiel LIKE '%" . $conn->real_escape_string($materiel_search) . "%'";
        }
        if (!empty($numinventaire_search)) {
            $sql .= " AND m.numinventaire LIKE '%" . $conn->real_escape_string($numinventaire_search) . "%'";
        }
        
        if (!$etat_tous_materiel) {
            if ($etat_traite_materiel && !$etat_non_traite_materiel) {
                $sql .= " AND d.etat = 'traitée'";
            } elseif ($etat_non_traite_materiel && !$etat_traite_materiel) {
                $sql .= " AND d.etat != 'traitée'";
            }
        }
        
        $sql .= " GROUP BY m.numinventaire, m.type_materiel, m.Etat, m.marque, m.num_serie
                  ORDER BY nombre_reclamations DESC, m.type_materiel";
        
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $search_results_materiel[] = $row;
            }
        }
        $conn->close();
    }
}
?>
<script>
function closeModalRecherche(modalId) {
    document.getElementById(modalId).style.display = 'none';
    
    // Clear search results and redirect when closing results modals
    if (modalId === 'modalResultatsAgent' || modalId === 'modalResultatsMateriel') {
        // Clear the session data and redirect
        window.location.href = 'technicien.php?section=reclamation&clear_search=1';
    }
}
</script>

<div id="reclamation" class="form-section">
    <h2>Consulter Réclamations</h2>
    
    <!-- NEW PROFESSIONAL LAYOUT -->
    <div style="background-color: #1e1e1e; padding: 20px; border-radius: 12px; border: 2px solid #444; margin-bottom: 25px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            
            <!-- Left: Search by Matricule -->
            <div style="flex: 1; min-width: 280px;">
                <div style="position: relative; width: 100%; max-width: 350px;">
                    <input type="text" id="rechercheMatricule" placeholder="Recherche par matricule..."
                        style="width: 100%; padding: 12px 12px 12px 42px; border-radius: 8px; border: 1px solid #555;
                               background-color: #2c2c2c; color: #fff; font-size: 14px; box-shadow: inset 0 0 3px #000;">
                    <span style="position: absolute; top: 50%; left: 14px; transform: translateY(-50%);
                                 color: #aaa; font-size: 18px;">🔍</span>
                </div>
            </div>
            
            <!-- Right: Advanced Search Buttons -->
            <div style="display: flex; gap: 12px; align-items: center;">
                <button onclick="openModalRecherche('modalRechercheAgent')" 
                        style="padding: 12px 20px; font-size: 14px; background: linear-gradient(135deg, #6a5cff, #9b7bff); 
                               border: none; border-radius: 8px; color: white; cursor: pointer; font-weight: 600; 
                               box-shadow: 0 3px 8px rgba(106, 92, 255, 0.3); transition: all 0.2s; white-space: nowrap;"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 5px 12px rgba(106, 92, 255, 0.4)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 3px 8px rgba(106, 92, 255, 0.3)'">
                    👤 Recherche Agent
                </button>
                <button onclick="openModalRecherche('modalRechercheMateriel')" 
                        style="padding: 12px 20px; font-size: 14px; background: linear-gradient(135deg, #f2c94c, #f4a261); 
                               border: none; border-radius: 8px; color: #000; cursor: pointer; font-weight: 600; 
                               box-shadow: 0 3px 8px rgba(242, 201, 76, 0.3); transition: all 0.2s; white-space: nowrap;"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 5px 12px rgba(242, 201, 76, 0.4)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 3px 8px rgba(242, 201, 76, 0.3)'">
                    🔧 Recherche Matériel
                </button>
            </div>
        </div>
    </div>

    <!-- Liste complète des réclamations -->
    <div style="background-color: #1e1e1e; padding: 25px; border-radius: 12px; border: 2px solid #444;">
        <h3 style="color: #f2c94c; margin-bottom: 20px;">📝 Toutes les Réclamations</h3>
        
        <!-- REMOVE the old search bar that was here -->
        
        <table>
            <thead>
                <tr>
                    <th>Matériel</th>
                    <th>Numéro d'inventaire</th>
                    <th>Observation</th>
                    <th>Consommable</th>
                    <th>Urgent</th>
                    <th>Agent</th>
                    <th>Date</th>
                    <th>Pièce jointe</th>
                    <th>Commentaire Technicien</th>
                    <th>Traiter</th>
                </tr>
            </thead>
            <tbody>



                <?php
// Add this at the top of technicien.php with other pagination variables
$limit_reclamation = 10;
$page_reclamation = isset($_GET['page_reclamation']) ? (int)$_GET['page_reclamation'] : 1;
if ($page_reclamation < 1) $page_reclamation = 1;
$offset_reclamation = ($page_reclamation - 1) * $limit_reclamation;
?>

<!-- Replace the SQL query in the reclamation section with this -->
<?php
        $conn = new mysqli("localhost", "root", "", "bd");
        if ($conn->connect_error) {
            echo "<tr><td colspan='10'>Erreur connexion: " . $conn->connect_error . "</td></tr>";
        }

        // Count total records
        $countQuery = "SELECT COUNT(DISTINCT d.id) as total 
                       FROM demandemaintenance d
                       JOIN materiel m ON d.id_materiel = m.numinventaire
                       JOIN utilisateur u ON d.id_agent = u.matricule";
        $countResult = $conn->query($countQuery);
        $totalRow = $countResult->fetch_assoc();
        $totalPages_reclamation = ceil($totalRow['total'] / $limit_reclamation);

        $sql = "SELECT DISTINCT
            d.id,
            m.type_materiel,
            m.numinventaire,
            d.observation,
            d.consommable,
            d.urgent,
            d.piece_jointe,
            d.commentaire_technicien,
            u.nom,
            u.prenom,
            u.matricule,
            d.etat,
            d.date_demande
        FROM demandemaintenance d
        JOIN materiel m ON d.id_materiel = m.numinventaire
        JOIN utilisateur u ON d.id_agent = u.matricule
        ORDER BY 
            CASE WHEN d.etat = 'traitée' THEN 1 ELSE 0 END,
            d.date_demande DESC
        LIMIT $limit_reclamation OFFSET $offset_reclamation";

        $result = $conn->query($sql);
        if (!isset($_SESSION['traiter_list'])) {
            $_SESSION['traiter_list'] = [];
        }

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $etat = $row['etat'];
                $isTraitee = ($etat === 'traitée');
                $bgColor = $isTraitee ? "#a5d6a7" : "#eb6a77ff";
                $commentaireTech = htmlspecialchars($row['commentaire_technicien'] ?? '');

                echo "<tr class='ligne-reclamation' data-id='" . $row['id'] . "' style='background-color: $bgColor;'>
            <td style='padding:10px; border: 1px solid #444;'>" . htmlspecialchars($row['type_materiel']) . "</td>
            <td style='padding:10px; border: 1px solid #444;'>" . htmlspecialchars($row['numinventaire']) . "</td>
            <td style='padding:10px; border: 1px solid #444;'>" . htmlspecialchars($row['observation']) . "</td>
            <td style='padding:10px; border: 1px solid #444;'>" . htmlspecialchars($row['consommable']) . "</td>
            <td style='padding:10px; border: 1px solid #444;'>" . htmlspecialchars($row['urgent']) . "</td>
            <td style='padding:10px; border: 1px solid #444;'>" . htmlspecialchars($row['nom'] . ' ' . $row['prenom'] . ' (' . $row['matricule'] . ')') . "</td>
            <td style='padding:10px; border: 1px solid #444;'>" . htmlspecialchars($row['date_demande']) . "</td>
            <td style='padding:10px; border: 1px solid #444; text-align:center;'>" .
                    (!empty($row['piece_jointe'])
                        ? "<a href='uploads/demandes/" . htmlspecialchars($row['piece_jointe']) . "' 
               target='_blank'
               style='
                   display:inline-flex;
                   align-items:center;
                   gap:6px;
                   padding:4px 12px;
                   border-radius:999px;
                   background:rgba(255,255,255,0.15);
                   color:;
                   font-size:12px;
                   text-decoration:none;
                   transition:0.2s;
               '
               onmouseover=\"this.style.background='rgba(255,255,255,0.25)'\"
               onmouseout=\"this.style.background='rgba(255,255,255,0.15)'\"
            >
               <span style='font-size:13px;'>↓</span>
               Télécharger
            </a>"
                        : "—"
                    ) .
                "</td>
            <td style='padding:10px; border: 1px solid #444; position: relative;'>
                <div class='comment-cell' data-id='" . $row['id'] . "'>
                    <span class='comment-display'>" . ($commentaireTech ?: "Aucun commentaire") . "</span>
                    <i class='fas fa-edit icon-edit-comment' title='Modifier commentaire' style='position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #6a5cff; display: none;'></i>
                </div>
            </td>
            <td style='padding:10px; border: 1px solid #444; text-align: center;'>
                <input type='checkbox' class='check-traite' data-id='" . $row['id'] . "' data-etat='" . $etat . "' " . ($isTraitee ? 'checked disabled' : '') . ">
            </td>
        </tr>";
            }
        } else {
            echo "<tr><td colspan='10'>Aucune demande trouvée</td></tr>";
        }
        $conn->close();
        ?>
            </tbody>
        </table>
    <div class="pagination">
<?php
$range = 2;

if ($page_reclamation > 1) {
    echo '<a href="?section=reclamation&page_reclamation='.($page_reclamation-1).'" class="nav">◀</a>';
}

if ($page_reclamation > $range + 1) {
    echo '<a href="?section=reclamation&page_reclamation=1">1</a>';
    echo '<span class="dots">...</span>';
}

for ($i = max(1, $page_reclamation - $range); $i <= min($totalPages_reclamation, $page_reclamation + $range); $i++) {
    if ($i == $page_reclamation) {
        echo '<a class="active">'.$i.'</a>';
    } else {
        echo '<a href="?section=reclamation&page_reclamation='.$i.'">'.$i.'</a>';
    }
}

if ($page_reclamation < $totalPages_reclamation - $range) {
    echo '<span class="dots">...</span>';
    echo '<a href="?section=reclamation&page_reclamation='.$totalPages_reclamation.'">'.$totalPages_reclamation.'</a>';
}

if ($page_reclamation < $totalPages_reclamation) {
    echo '<a href="?section=reclamation&page_reclamation='.($page_reclamation+1).'" class="nav">▶</a>';
}
?>
</div>

        
        <div style="text-align: right; padding: 0 20px; margin-top: 15px;">
           <input type="button" onclick="exporterPDF()" class="btn-export-pdf" value="📄 Exporter PDF">
        </div>
    </div>
</div>

<!-- Modal Recherche Agent -->
<div id="modalRechercheAgent" class="modal">
    <div class="modal-content" style="max-width: 700px;">
        <span class="close-btn" onclick="closeModalRecherche('modalRechercheAgent')">&times;</span>
        <h3 style="color: #6a5cff; margin-bottom: 25px;">👤 Recherche Avancée par Agent</h3>
        
        <form method="POST" action="technicien.php">
            <input type="hidden" name="section" value="reclamation">
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label>Date Début:</label>
                    <input type="date" name="date_debut_agent" value="<?= htmlspecialchars($date_debut_agent) ?>">
                </div>
                
                <div>
                    <label>Date Fin:</label>
                    <input type="date" name="date_fin_agent" value="<?= htmlspecialchars($date_fin_agent) ?>">
                </div>
            </div>
            
           <div style="margin-bottom: 20px;">
    <label>Agent:</label>
    <select name="matricule_search" class="select2-modal-agent">
        <option value="">-- Choisir Agent --</option>
        <?php
        $conn_modal = new mysqli("localhost", "root", "", "bd");
        $agents_modal = $conn_modal->query("SELECT matricule, nom, prenom FROM utilisateur WHERE type='agent' ORDER BY nom");
        while ($row = $agents_modal->fetch_assoc()) {
            $selected = ($matricule_search == $row['matricule']) ? 'selected' : '';
            echo "<option value='" . htmlspecialchars($row['matricule']) . "' $selected>" 
                 . htmlspecialchars($row['matricule']) . " -- " 
                 . htmlspecialchars($row['nom']) . " " . htmlspecialchars($row['prenom']) . "</option>";
        }
        $conn_modal->close();
        ?>
    </select>
</div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 10px; font-weight: 600;">État des réclamations:</label>
                <div style="display: flex; gap: 30px; flex-wrap: wrap;">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="etat_tous_agent" value="1" <?= $etat_tous_agent ? 'checked' : '' ?> 
                               style="width: 18px; height: 18px; cursor: pointer; accent-color: #6a5cff;">
                        <span>Tous</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="etat_traite_agent" value="1" <?= $etat_traite_agent ? 'checked' : '' ?>
                               style="width: 18px; height: 18px; cursor: pointer; accent-color: #a5d6a7;">
                        <span style="color: #a5d6a7;">Traitées</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="etat_non_traite_agent" value="1" <?= $etat_non_traite_agent ? 'checked' : '' ?>
                               style="width: 18px; height: 18px; cursor: pointer; accent-color: #eb6a77ff;">
                        <span style="color: #eb6a77ff;">Non Traitées</span>
                    </label>
                </div>
            </div>
            
            <div style="display: flex; justify-content: center; gap: 15px; margin-top: 25px;">
                <button type="submit" name="rechercher_agent" style="padding: 12px 30px; font-size: 16px; background: linear-gradient(135deg, #6a5cff, #9b7bff); border: none; border-radius: 8px; color: white; cursor: pointer; font-weight: 600;">
                    🔍 Rechercher
                </button>
                <button type="button" onclick="closeModalRecherche('modalRechercheAgent')" style="padding: 12px 30px; font-size: 16px; background: #444; border: none; border-radius: 8px; color: white; cursor: pointer;">
                    Annuler
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Recherche Matériel -->
<div id="modalRechercheMateriel" class="modal">
    <div class="modal-content" style="max-width: 700px;">
        <span class="close-btn" onclick="closeModalRecherche('modalRechercheMateriel')">&times;</span>
        <h3 style="color: #f2c94c; margin-bottom: 25px;">🔧 Recherche Avancée par Matériel</h3>
        
        <form method="POST" action="technicien.php">
            <input type="hidden" name="section" value="reclamation">
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label>Date Début:</label>
                    <input type="date" name="date_debut_materiel" value="<?= htmlspecialchars($date_debut_materiel) ?>">
                </div>
                
                <div>
                    <label>Date Fin:</label>
                    <input type="date" name="date_fin_materiel" value="<?= htmlspecialchars($date_fin_materiel) ?>">
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
    <label>Type Matériel:</label>
    <select name="materiel_search" class="select2-modal-mat">
        <option value="">-- Choisir Type --</option>
        <?php
        $conn_modal2 = new mysqli("localhost", "root", "", "bd");
        $types_modal = $conn_modal2->query("SELECT DISTINCT libelle_mat FROM type_mat ORDER BY libelle_mat");
        while ($row = $types_modal->fetch_assoc()) {
            $selected = ($materiel_search == $row['libelle_mat']) ? 'selected' : '';
            echo "<option value='" . htmlspecialchars($row['libelle_mat']) . "' $selected>" 
                 . htmlspecialchars($row['libelle_mat']) . "</option>";
        }
        $conn_modal2->close();
        ?>
    </select>
</div>
                
                <div>
                    <label>N° Inventaire:</label>
                    <input type="text" name="numinventaire_search" placeholder="Ex: INV001..." value="<?= htmlspecialchars($numinventaire_search) ?>">
                </div>
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 10px; font-weight: 600;">État des réclamations:</label>
                <div style="display: flex; gap: 30px; flex-wrap: wrap;">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="etat_tous_materiel" value="1" <?= $etat_tous_materiel ? 'checked' : '' ?> 
                               style="width: 18px; height: 18px; cursor: pointer; accent-color: #f2c94c;">
                        <span>Tous</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="etat_traite_materiel" value="1" <?= $etat_traite_materiel ? 'checked' : '' ?>
                               style="width: 18px; height: 18px; cursor: pointer; accent-color: #a5d6a7;">
                        <span style="color: #a5d6a7;">Traitées</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="etat_non_traite_materiel" value="1" <?= $etat_non_traite_materiel ? 'checked' : '' ?>
                               style="width: 18px; height: 18px; cursor: pointer; accent-color: #eb6a77ff;">
                        <span style="color: #eb6a77ff;">Non Traitées</span>
                    </label>
                </div>
            </div>
            
            <div style="display: flex; justify-content: center; gap: 15px; margin-top: 25px;">
                <button type="submit" name="rechercher_materiel" style="padding: 12px 30px; font-size: 16px; background: linear-gradient(135deg, #f2c94c, #f4a261); border: none; border-radius: 8px; color: #000; cursor: pointer; font-weight: 600;">
                    🔍 Rechercher
                </button>
                <button type="button" onclick="closeModalRecherche('modalRechercheMateriel')" style="padding: 12px 30px; font-size: 16px; background: #444; border: none; border-radius: 8px; color: white; cursor: pointer;">
                    Annuler
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Résultats Agent -->
<?php if ($search_performed_agent): ?>
<div id="modalResultatsAgent" class="modal" style="display: block;">
    <div class="modal-content" style="max-width: 900px; max-height: 90vh; overflow: hidden; display: flex; flex-direction: column; padding: 0;">
        <!-- Fixed Header -->
        <div style="padding: 20px 20px 0 20px; flex-shrink: 0;">
            <span class="close-btn" onclick="closeModalRecherche('modalResultatsAgent')">&times;</span>
            <h3 style="color: #6a5cff; margin-bottom: 15px;">📊 Résultats - Recherche par Agent</h3>
            
            <?php if (count($search_results_agent) > 0): ?>
                <div style="margin-bottom: 15px; color: #fff;">
                    <strong><?= count($search_results_agent) ?></strong> résultat(s) trouvé(s)
                </div>
            <?php endif; ?>
        </div>
        
        <?php if (count($search_results_agent) > 0): ?>
            <!-- Scrollable Content -->
            <div style="flex: 1; overflow-y: auto; padding: 0 20px; min-height: 0;">
                <table style="width: 100%; background-color: #1e1e1e; border-collapse: collapse;">
                    <thead style="position: sticky; top: 0; background-color: #333; z-index: 10;">
                        <tr>
                            <th style="padding: 12px; border: 1px solid #444;">Matricule</th>
                            <th style="padding: 12px; border: 1px solid #444;">Nom</th>
                            <th style="padding: 12px; border: 1px solid #444;">Prénom</th>
                            <th style="padding: 12px; border: 1px solid #444;">Matériel</th>
                            <th style="padding: 12px; border: 1px solid #444;">N° Inventaire</th>
                            <th style="padding: 12px; border: 1px solid #444;">Nb Réclamations</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($search_results_agent as $row): ?>
                            <tr>
                                <td style="padding: 10px; border: 1px solid #444; text-align: center;"><?= htmlspecialchars($row['matricule']) ?></td>
                                <td style="padding: 10px; border: 1px solid #444;"><?= htmlspecialchars($row['nom']) ?></td>
                                <td style="padding: 10px; border: 1px solid #444;"><?= htmlspecialchars($row['prenom']) ?></td>
                                <td style="padding: 10px; border: 1px solid #444;"><?= htmlspecialchars($row['type_materiel']) ?></td>
                                <td style="padding: 10px; border: 1px solid #444; text-align: center;"><?= htmlspecialchars($row['numinventaire']) ?></td>
                                <td style="padding: 10px; border: 1px solid #444; text-align: center;">
                                    <span style="background: linear-gradient(135deg, #6a5cff, #9b7bff); padding: 6px 15px; border-radius: 20px; color: white; font-weight: 600;">
                                        <?= $row['nombre_reclamations'] ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Fixed Footer -->
            <div style="padding: 20px; border-top: 2px solid #444; background-color: #1e1e1e; flex-shrink: 0; display: flex; justify-content: space-between; align-items: center;">
                <button onclick="exporterRechercheAgentPDF()" class="btn-export-pdf" style="margin: 0;">📄 Exporter PDF</button>
                <a href="technicien.php?section=reclamation&clear_search=1" 
                   style="display: inline-block; padding: 10px 25px; background: #444; border: none; border-radius: 8px; color: white; cursor: pointer; text-decoration: none; font-weight: 600;">
                    Fermer
                </a>
            </div>
        <?php else: ?>
            <div style="flex: 1; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 30px;">
                <i class="fas fa-search" style="font-size: 48px; margin-bottom: 15px; opacity: 0.5; color: #999;"></i>
                <p style="font-size: 18px; color: #999;">Aucun résultat trouvé</p>
            </div>
            <div style="padding: 20px; border-top: 2px solid #444; text-align: center; flex-shrink: 0;">
                <a href="technicien.php?section=reclamation&clear_search=1" 
                   style="display: inline-block; padding: 10px 25px; background: #444; border: none; border-radius: 8px; color: white; cursor: pointer; text-decoration: none;">
                    Fermer
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<!-- Modal Résultats Matériel -->
<?php if ($search_performed_materiel): ?>
<div id="modalResultatsMateriel" class="modal" style="display: block;">
    <div class="modal-content" style="max-width: 1000px; max-height: 90vh; overflow: hidden; display: flex; flex-direction: column; padding: 0;">
        <!-- Fixed Header -->
        <div style="padding: 20px 20px 0 20px; flex-shrink: 0;">
            <span class="close-btn" onclick="closeModalRecherche('modalResultatsMateriel')">&times;</span>
            <h3 style="color: #f2c94c; margin-bottom: 15px;">📊 Résultats - Recherche par Matériel</h3>
            
            <?php if (count($search_results_materiel) > 0): ?>
                <div style="margin-bottom: 15px; color: #fff;">
                    <strong><?= count($search_results_materiel) ?></strong> résultat(s) trouvé(s)
                </div>
            <?php endif; ?>
        </div>
        
        <?php if (count($search_results_materiel) > 0): ?>
            <!-- Scrollable Content -->
            <div style="flex: 1; overflow-y: auto; padding: 0 20px; min-height: 0;">
                <table style="width: 100%; background-color: #1e1e1e; border-collapse: collapse;">
                    <thead style="position: sticky; top: 0; background-color: #333; z-index: 10;">
                        <tr>
                            <th style="padding: 12px; border: 1px solid #444;">Matériel</th>
                            <th style="padding: 12px; border: 1px solid #444;">N° Inventaire</th>
                            <th style="padding: 12px; border: 1px solid #444;">État</th>
                            <th style="padding: 12px; border: 1px solid #444;">Marque</th>
                            <th style="padding: 12px; border: 1px solid #444;">N° Série</th>
                            <th style="padding: 12px; border: 1px solid #444;">Nb Réclamations</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($search_results_materiel as $row): ?>
                            <tr>
                                <td style="padding: 10px; border: 1px solid #444;"><?= htmlspecialchars($row['type_materiel']) ?></td>
                                <td style="padding: 10px; border: 1px solid #444; text-align: center;"><?= htmlspecialchars($row['numinventaire']) ?></td>
                                <td style="padding: 10px; border: 1px solid #444; text-align: center;">
                                    <span style="padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;
                                        <?php
                                        $etat = $row['etat_materiel'];
                                        if ($etat === 'EN BON ETAT') echo 'background: #a5d6a7; color: #000;';
                                        elseif ($etat === 'EN PANNE') echo 'background: #eb6a77ff; color: #fff;';
                                        elseif ($etat === 'EN MAINTENANCE') echo 'background: #f4a261; color: #000;';
                                        else echo 'background: #666; color: #fff;';
                                        ?>">
                                        <?= htmlspecialchars($etat) ?>
                                    </span>
                                </td>
                                <td style="padding: 10px; border: 1px solid #444;"><?= htmlspecialchars($row['marque']) ?></td>
                                <td style="padding: 10px; border: 1px solid #444; text-align: center;"><?= htmlspecialchars($row['num_serie']) ?></td>
                                <td style="padding: 10px; border: 1px solid #444; text-align: center;">
                                    <span style="background: linear-gradient(135deg, #f2c94c, #f4a261); padding: 6px 15px; border-radius: 20px; color: #000; font-weight: 600;">
                                        <?= $row['nombre_reclamations'] ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Fixed Footer -->
            <div style="padding: 20px; border-top: 2px solid #444; background-color: #1e1e1e; flex-shrink: 0; display: flex; justify-content: space-between; align-items: center;">
                <button onclick="exporterRechercheMaterielPDF()" class="btn-export-pdf" style="margin: 0;">📄 Exporter PDF</button>
                <a href="technicien.php?section=reclamation&clear_search=1" 
                   style="display: inline-block; padding: 10px 25px; background: #444; border: none; border-radius: 8px; color: white; cursor: pointer; text-decoration: none; font-weight: 600;">
                    Fermer
                </a>
            </div>
        <?php else: ?>
            <div style="flex: 1; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 30px;">
                <i class="fas fa-search" style="font-size: 48px; margin-bottom: 15px; opacity: 0.5; color: #999;"></i>
                <p style="font-size: 18px; color: #999;">Aucun résultat trouvé</p>
            </div>
            <div style="padding: 20px; border-top: 2px solid #444; text-align: center; flex-shrink: 0;">
                <a href="technicien.php?section=reclamation&clear_search=1" 
                   style="display: inline-block; padding: 10px 25px; background: #444; border: none; border-radius: 8px; color: white; cursor: pointer; text-decoration: none;">
                    Fermer
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<script>
// Ouvrir modal de recherche
function openModalRecherche(modalId) {
    document.getElementById(modalId).style.display = 'block';
}
// Fermer modal de recherche
function closeModalRecherche(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Fermer modal en cliquant à l'extérieur
window.onclick = function(event) {
    if (event.target.className === 'modal') {
        event.target.style.display = 'none';
    }
}

// Export PDF pour recherche Agent
function exporterRechercheAgentPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('landscape');
    
    // Get dates from PHP
    const dateDebut = "<?= htmlspecialchars($date_debut_agent) ?>";
    const dateFin = "<?= htmlspecialchars($date_fin_agent) ?>";
    
    const headers = ["Matricule", "Nom", "Prénom", "Matériel", "N° Inventaire", "Nb Réclamations"];
    const tableRows = [];
    
    document.querySelectorAll('#modalResultatsAgent table tbody tr').forEach(row => {
        const cells = row.querySelectorAll('td');
        const rowData = [];
        for (let i = 0; i < cells.length; i++) {
            rowData.push(cells[i].innerText.trim());
        }
        tableRows.push(rowData);
    });
    
    const pageWidth = doc.internal.pageSize.getWidth();
    doc.setFontSize(18);
    doc.setFont("helvetica", "bold");
    
    // Dynamic title with dates
    let titre = "Liste des réclamations des agents";
    if (dateDebut && dateFin) {
        titre += " du " + dateDebut + " à " + dateFin;
    } else if (dateDebut) {
        titre += " à partir du " + dateDebut;
    } else if (dateFin) {
        titre += " jusqu'au " + dateFin;
    }
    
    doc.text(titre, pageWidth / 2, 20, { align: "center" });
    
    doc.setFontSize(10);
    doc.setFont("helvetica", "normal");
    const dateStr = new Date().toLocaleDateString('fr-FR');
    doc.text("Date d'export: " + dateStr, 14, 28);
    
    doc.autoTable({
        startY: 35,
        head: [headers],
        body: tableRows,
        styles: { fontSize: 9, cellPadding: 3 },
        headStyles: { fillColor: [106, 92, 255], textColor: 255 }
    });
    
    // Dynamic filename with date range
    let filename = "reclamations_agents";
    if (dateDebut && dateFin) {
        filename += "_" + dateDebut + "_a_" + dateFin;
    }
    filename += ".pdf";
    
    doc.save(filename.replace(/\//g, '-'));
}

// Export PDF pour recherche Matériel
function exporterRechercheMaterielPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('landscape');
    
    // Get dates from PHP
    const dateDebut = "<?= htmlspecialchars($date_debut_materiel) ?>";
    const dateFin = "<?= htmlspecialchars($date_fin_materiel) ?>";
    
    const headers = ["Matériel", "N° Inventaire", "État", "Marque", "N° Série", "Nb Réclamations"];
    const tableRows = [];
    
    document.querySelectorAll('#modalResultatsMateriel table tbody tr').forEach(row => {
        const cells = row.querySelectorAll('td');
        const rowData = [];
        for (let i = 0; i < cells.length; i++) {
            rowData.push(cells[i].innerText.trim());
        }
        tableRows.push(rowData);
    });
    
    const pageWidth = doc.internal.pageSize.getWidth();
    doc.setFontSize(18);
    doc.setFont("helvetica", "bold");
    
    // Dynamic title with dates
    let titre = "Liste des réclamations par matériel";
    if (dateDebut && dateFin) {
        titre += " du " + dateDebut + " à " + dateFin;
    } else if (dateDebut) {
        titre += " à partir du " + dateDebut;
    } else if (dateFin) {
        titre += " jusqu'au " + dateFin;
    }
    
    doc.text(titre, pageWidth / 2, 20, { align: "center" });
    
    doc.setFontSize(10);
    doc.setFont("helvetica", "normal");
    const dateStr = new Date().toLocaleDateString('fr-FR');
    doc.text("Date d'export: " + dateStr, 14, 28);
    
    doc.autoTable({
        startY: 35,
        head: [headers],
        body: tableRows,
        styles: { fontSize: 9, cellPadding: 3 },
        headStyles: { fillColor: [242, 201, 76], textColor: 0 }
    });
    
    // Dynamic filename with date range
    let filename = "reclamations_materiel";
    if (dateDebut && dateFin) {
        filename += "_" + dateDebut + "_a_" + dateFin;
    }
    filename += ".pdf";
    
    doc.save(filename.replace(/\//g, '-'));
}
// Recherche par matricule dans la liste complète
document.getElementById("rechercheMatricule").addEventListener("input", function() {
    var filter = this.value.toLowerCase();
    var rows = document.querySelectorAll(".ligne-reclamation");

    rows.forEach(function(row) {
        var agentCell = row.cells[5];
        if (agentCell) {
            var text = agentCell.textContent.toLowerCase();
            if (text.includes(filter)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        }
    });
});
</script>

<?php
$conn = new mysqli("localhost", "root", "", "bd");
if ($conn->connect_error) {
    die("Erreur connexion: " . $conn->connect_error);
}
?>

<!-- Section Type Matériel -->
<div id="type-materiel" class="form-section">
    <?php
    if (isset($_SESSION['success_message_type'])) {
        echo "<p style='color: #4CAF50; background-color: #1e1e1e; padding: 15px; border-radius: 8px; border: 1px solid #4CAF50; margin-bottom: 20px;'>" . $_SESSION['success_message_type'] . "</p>";
        unset($_SESSION['success_message_type']);
    }
    ?>
    <h2>Gestion des Types de Matériel</h2>
    
    <!-- Bouton Ajouter -->
    <div style="margin-bottom: 20px;">
        <button onclick="toggleFormAjout()" class="btn-normal">
            ➕ Ajouter Type Matériel
        </button>
    </div>

    <!-- Search Bar -->
    <div class="search-container">
        <div class="search-input-wrapper">
            <i class="fas fa-search"></i>
            <input 
                type="text" 
                id="liveSearchType"
                class="search-bar" 
                placeholder="Rechercher par code ou libellé..."
                value="<?= htmlspecialchars($search_type) ?>"
                autocomplete="off"
            >
        </div>
    </div>

    <?php if (!empty($search_type)): ?>
    <div class="search-results-info">
        <span class="badge" id="typeBadge"></span>
    </div>
    <?php endif; ?>

    <!-- Tableau des types de matériel -->
    <table style="width: 100%; background-color: #1e1e1e; border-collapse: collapse;">
        <thead>
            <tr style="background-color: #333;">
                <th style="padding: 12px; border: 1px solid #444; text-align: center;">Code</th>
                <th style="padding: 12px; border: 1px solid #444; text-align: center;">Type matériel</th>
                <th style="padding: 12px; border: 1px solid #444; text-align: center; width: 200px;">Actions</th>
            </tr>
        </thead>
        <tbody id="typeTableBody">
            <?php
            $conn_type = new mysqli("localhost", "root", "", "bd");
            if (!$conn_type->connect_error) {
                $whereClause_type = "";
                if (!empty($search_type)) {
                    $searchEscaped_type = $conn_type->real_escape_string($search_type);
                    $whereClause_type = "WHERE code_mat LIKE '%$searchEscaped_type%' OR libelle_mat LIKE '%$searchEscaped_type%'";
                }

                $sql_types = "SELECT id_mat, code_mat, libelle_mat FROM type_mat $whereClause_type ORDER BY code_mat LIMIT $limit_type OFFSET $offset_type";
                $result_types = $conn_type->query($sql_types);
                
                $countQuery_type = "SELECT COUNT(*) as total FROM type_mat $whereClause_type";
                $countResult_type = $conn_type->query($countQuery_type);
                $totalRow_type = $countResult_type->fetch_assoc();
                $totalPages_type = ceil($totalRow_type['total'] / $limit_type);
                
                if ($result_types && $result_types->num_rows > 0) {
                    while ($row = $result_types->fetch_assoc()) {
                        echo "<tr style='border: 1px solid #444;' class='type-row'>
                            <td style='padding: 10px; border: 1px solid #444;' class='code-type'>" . htmlspecialchars($row['code_mat']) . "</td>
                            <td style='padding: 10px; border: 1px solid #444;' class='libelle-type'>" . htmlspecialchars($row['libelle_mat']) . "</td>
                            <td style='padding: 10px; border: 1px solid #444; text-align: center;'>
                                <a href='modifier_type.php?id=" . $row['id_mat'] . "' style='padding: 6px 12px; background-color: #2196F3; color: white; text-decoration: none; border-radius: 4px; margin-right: 5px;'>
                                    ✏️
                                </a>
                                <a href='supprimer_type.php?id=" . $row['id_mat'] . "' onclick=\"return confirm('Voulez-vous vraiment supprimer ce type de matériel ?');\" style='padding: 6px 12px; background-color: #f44336; color: white; text-decoration: none; border-radius: 4px;'>
                                    🗑️
                                </a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' style='padding: 20px; text-align: center; color: #999;'>Aucun type de matériel trouvé</td></tr>";
                }
            }
            ?>
        </tbody>
    </table>

    <!-- Pagination Type Matériel -->
    <div class="pagination">
    <?php
    $range = 2;
    $searchParam_type = !empty($search_type) ? '&search_type=' . urlencode($search_type) : '';

    if ($page_type > 1) {
        echo '<a href="?section=type-materiel&page_type='.($page_type-1).$searchParam_type.'" class="nav">◀</a>';
    }

    if ($page_type > $range + 1) {
        echo '<a href="?section=type-materiel&page_type=1'.$searchParam_type.'">1</a>';
        echo '<span class="dots">...</span>';
    }

    for ($i = max(1, $page_type - $range); $i <= min($totalPages_type, $page_type + $range); $i++) {
        if ($i == $page_type) {
            echo '<a class="active">'.$i.'</a>';
        } else {
            echo '<a href="?section=type-materiel&page_type='.$i.$searchParam_type.'">'.$i.'</a>';
        }
    }

    if ($page_type < $totalPages_type - $range) {
        echo '<span class="dots">...</span>';
        echo '<a href="?section=type-materiel&page_type='.$totalPages_type.$searchParam_type.'">'.$totalPages_type.'</a>';
    }

    if ($page_type < $totalPages_type) {
        echo '<a href="?section=type-materiel&page_type='.($page_type+1).$searchParam_type.'" class="nav">▶</a>';
    }
    ?>
    </div>
    <?php $conn_type->close(); ?>
</div>

<!-- Section Direction -->
<div id="direction" class="form-section">
    <?php
    if (isset($_SESSION['success_message_dir'])) {
        echo "<p style='color: #4CAF50; background-color: #1e1e1e; padding: 15px; border-radius: 8px; border: 1px solid #4CAF50; margin-bottom: 20px;'>" . $_SESSION['success_message_dir'] . "</p>";
        unset($_SESSION['success_message_dir']);
    }
    ?>
    <h2>Gestion des Directions</h2>
    
    <!-- Bouton Ajouter Direction -->
    <div style="margin-bottom: 20px;">
        <button onclick="toggleFormDirection()" class="btn-normal">
            ➕ Ajouter Direction
        </button>
    </div>

    <!-- Search Bar -->
    <div class="search-container">
        <div class="search-input-wrapper">
            <i class="fas fa-search"></i>
            <input 
                type="text" 
                id="liveSearchDir"
                class="search-bar" 
                placeholder="Rechercher par code ou libellé..."
                value="<?= htmlspecialchars($search_dir) ?>"
                autocomplete="off"
            >
        </div>
    </div>

    <?php if (!empty($search_dir)): ?>
    <div class="search-results-info">
        <span class="badge" id="dirBadge"></span>
    </div>
    <?php endif; ?>

    <!-- Tableau des directions -->
    <table style="width: 100%; background-color: #1e1e1e; border-collapse: collapse;">
        <thead>
            <tr style="background-color: #333;">
                <th style="padding: 12px; border: 1px solid #444; text-align: center;">Code</th>
                <th style="padding: 12px; border: 1px solid #444; text-align: center;">Directions</th>
                <th style="padding: 12px; border: 1px solid #444; text-align: center; width: 200px;">Actions</th>
            </tr>
        </thead>
        <tbody id="dirTableBody">
            <?php
            $conn_dir = new mysqli("localhost", "root", "", "bd");
            if (!$conn_dir->connect_error) {
                $whereClause_dir = "";
                if (!empty($search_dir)) {
                    $searchEscaped_dir = $conn_dir->real_escape_string($search_dir);
                    $whereClause_dir = "WHERE core_dir LIKE '%$searchEscaped_dir%' OR libelle_dir LIKE '%$searchEscaped_dir%'";
                }

                $sql_dir = "SELECT id_dir, core_dir, libelle_dir FROM type_direction $whereClause_dir ORDER BY core_dir LIMIT $limit_dir OFFSET $offset_dir";
                $result_dir = $conn_dir->query($sql_dir);
                
                $countQuery_dir = "SELECT COUNT(*) as total FROM type_direction $whereClause_dir";
                $countResult_dir = $conn_dir->query($countQuery_dir);
                $totalRow_dir = $countResult_dir->fetch_assoc();
                $totalPages_dir = ceil($totalRow_dir['total'] / $limit_dir);
                
                if ($result_dir && $result_dir->num_rows > 0) {
                    while ($row = $result_dir->fetch_assoc()) {
                        echo "<tr style='border: 1px solid #444;' class='dir-row'>
                            <td style='padding: 10px; border: 1px solid #444;' class='code-dir'>" . htmlspecialchars($row['core_dir']) . "</td>
                            <td style='padding: 10px; border: 1px solid #444;' class='libelle-dir'>" . htmlspecialchars($row['libelle_dir']) . "</td>
                            <td style='padding: 10px; border: 1px solid #444; text-align: center;'>
                                <a href='modifier_direction.php?id=" . $row['id_dir'] . "' style='padding: 6px 12px; background-color: #2196F3; color: white; text-decoration: none; border-radius: 4px; margin-right: 5px;'>
                                    ✏️
                                </a>
                                <a href='supprimer_direction.php?id=" . $row['id_dir'] . "' onclick=\"return confirm('Voulez-vous vraiment supprimer cette direction ?');\" style='padding: 6px 12px; background-color: #f44336; color: white; text-decoration: none; border-radius: 4px;'>
                                    🗑️
                                </a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' style='padding: 20px; text-align: center; color: #999;'>Aucune direction trouvée</td></tr>";
                }
            }
            ?>
        </tbody>
    </table>

    <!-- Pagination Direction -->
    <div class="pagination">
    <?php
    $range = 2;
    $searchParam_dir = !empty($search_dir) ? '&search_dir=' . urlencode($search_dir) : '';

    if ($page_dir > 1) {
        echo '<a href="?section=direction&page_dir='.($page_dir-1).$searchParam_dir.'" class="nav">◀</a>';
    }

    if ($page_dir > $range + 1) {
        echo '<a href="?section=direction&page_dir=1'.$searchParam_dir.'">1</a>';
        echo '<span class="dots">...</span>';
    }

    for ($i = max(1, $page_dir - $range); $i <= min($totalPages_dir, $page_dir + $range); $i++) {
        if ($i == $page_dir) {
            echo '<a class="active">'.$i.'</a>';
        } else {
            echo '<a href="?section=direction&page_dir='.$i.$searchParam_dir.'">'.$i.'</a>';
        }
    }

    if ($page_dir < $totalPages_dir - $range) {
        echo '<span class="dots">...</span>';
        echo '<a href="?section=direction&page_dir='.$totalPages_dir.$searchParam_dir.'">'.$totalPages_dir.'</a>';
    }

    if ($page_dir < $totalPages_dir) {
        echo '<a href="?section=direction&page_dir='.($page_dir+1).$searchParam_dir.'" class="nav">▶</a>';
    }
    ?>
    </div>
    <?php $conn_dir->close(); ?>
</div>

<!-- Modal Type Materiel -->
<div id="modalType" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('modalType')">&times;</span>
        <h3 style="color: #f2c94c;">Nouveau Type de Matériel</h3>
        <form method="POST" action="technicien.php">
            <input type="hidden" name="section" value="type-materiel">
            
            <label>Code Matériel:</label>
            <input type="text" name="code_mat" required placeholder="Ex: ORD, IMP, PC...">

            <label>Libellé Matériel:</label>
            <input type="text" name="libelle_mat" required placeholder="Ex: Ordinateur, Imprimante...">

            <div style="display: flex; justify-content: center; gap: 10px; margin-top: 15px;">
                <button type="submit" name="ajouter_type" style="padding: 8px 16px; font-size: 17px;">Enregistrer</button>
                <button type="button" onclick="closeModal('modalType')" style="padding: 8px 16px; font-size: 17px;">Annuler</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Direction -->
<div id="modalDirection" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('modalDirection')">&times;</span>
        <h3 style="color: #f2c94c;">Nouvelle Direction</h3>
        <form method="POST" action="technicien.php">
            <input type="hidden" name="section" value="direction">
            
            <label>Code Direction:</label>
            <input type="text" name="core_dir" required placeholder="Ex: DRH, DG, DTI...">

            <label>Libellé Direction:</label>
            <input type="text" name="libelle_dir" required placeholder="Ex: Direction des Ressources Humaines...">

            <div style="display: flex; justify-content: center; gap: 10px; margin-top: 15px;">
                <button type="submit" name="ajouter_direction" style="padding: 8px 16px; font-size: 17px;">Enregistrer</button>
                <button type="button" onclick="closeModal('modalDirection')" style="padding: 8px 16px; font-size: 17px;">Annuler</button>
            </div>
        </form>
    </div>
</div>

</div> <!-- End content -->

    
<script>
    function showSection(sectionId) {
    document.querySelectorAll('.form-section').forEach(section => {
        section.classList.remove('active');
    });
    document.getElementById(sectionId).classList.add('active');
}

function toggleSubmenu() {
    const submenu = document.getElementById('submenu-parametres');
    const parametresButton = document.querySelector('button[onclick*="toggleSubmenu"]');
    
    submenu.classList.toggle('active');
    parametresButton.classList.toggle('menu-open');
}

function toggleFormAjout() {
    document.getElementById('modalType').style.display = 'block';
}

function toggleFormDirection() {
    document.getElementById('modalDirection').style.display = 'block';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Close when clicking outside
window.onclick = function(event) {
    if (event.target.className === 'modal') {
        event.target.style.display = 'none';
    }
}
</script>

<?php
// Traitement de l'ajout TYPE MATERIEL
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["ajouter_type"])) {
    $conn = new mysqli("localhost", "root", "", "bd");
    if ($conn->connect_error) {
        echo "<p class='message' style='color: #ff4d4f;'>❌ Erreur connexion: " . $conn->connect_error . "</p>";
    } else {
        $code_mat = $_POST["code_mat"] ?? '';
        $libelle_mat = $_POST["libelle_mat"] ?? '';

        $verif = $conn->prepare("SELECT * FROM type_mat WHERE code_mat = ?");
        $verif->bind_param("s", $code_mat);
        $verif->execute();
        $result = $verif->get_result();

        if ($result->num_rows > 0) {
            echo "<script>alert('⚠️ Ce code de Materiel existe déjà');</script>";
        } else {
            $stmt = $conn->prepare("INSERT INTO type_mat (code_mat, libelle_mat) VALUES (?, ?)");
            $stmt->bind_param("ss", $code_mat, $libelle_mat);

            if ($stmt->execute()) {
    $_SESSION['success_message_type'] = '✅ Type de matériel ajouté avec succès !';
    header("Location: technicien.php?section=type-materiel");
    exit;
}
            else {
                echo "<p class='message' style='color: #ff4d4f;'>❌ Erreur lors de l'ajout: " . $stmt->error . "</p>";
            }
            $stmt->close();
        }
        $verif->close();
        $conn->close();
    }
}

// Traitement de l'ajout DIRECTION
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["ajouter_direction"])) {
    $conn = new mysqli("localhost", "root", "", "bd");
    if ($conn->connect_error) {
        echo "<p class='message' style='color: #ff4d4f;'>❌ Erreur connexion: " . $conn->connect_error . "</p>";
    } else {
        $core_dir = $_POST["core_dir"] ?? '';
        $libelle_dir = $_POST["libelle_dir"] ?? '';

        $verif = $conn->prepare("SELECT * FROM type_direction WHERE core_dir = ?");
        $verif->bind_param("s", $core_dir);
        $verif->execute();
        $result = $verif->get_result();

        if ($result->num_rows > 0) {
           echo "<script>alert('⚠️ Ce code de direction existe déjà');</script>";
        } else {
            $stmt = $conn->prepare("INSERT INTO type_direction (core_dir, libelle_dir) VALUES (?, ?)");
            $stmt->bind_param("ss", $core_dir, $libelle_dir);

           if ($stmt->execute()) {
    $_SESSION['success_message_dir'] = '✅ Direction ajoutée avec succès !';
    header("Location: technicien.php?section=direction");
    exit;
}
            else {
                echo "<p class='message' style='color: #ff4d4f;'>❌ Erreur lors de l'ajout: " . $stmt->error . "</p>";
            }
            $stmt->close();
        }
        $verif->close();
        $conn->close();
    }
}
?>



  <div class="logout-container">
    <a href="connexion.php" class="logout-button">Déconnexion</a>
  </div>  



  
<script>
document.addEventListener("DOMContentLoaded", function () {
    const checkboxes = document.querySelectorAll(".check-traite");
    checkboxes.forEach(checkbox => {
        const row = checkbox.closest("tr");
        const demandeId = checkbox.dataset.id;
        const etat = checkbox.dataset.etat;
        if (etat === "traitée") {
            row.style.backgroundColor = "#a5d6a7"; 
            checkbox.checked = true;
            checkbox.disabled = true;
            localStorage.removeItem("orange_" + demandeId);
        } else if (localStorage.getItem("orange_" + demandeId) === "true") {
            row.style.backgroundColor = "#e8ab5aff";
            checkbox.checked = true;
        } else {
            row.style.backgroundColor = "#eb6a77ff"; 
        }
        checkbox.addEventListener("change", function () {
            if (etat === "traitée") return; 

            if (this.checked) {
                row.style.backgroundColor = "#e8ab5aff"; 
                localStorage.setItem("orange_" + demandeId, "true");
                this.disabled = true;
            } else {
                row.style.backgroundColor = "#eb6a77ff";
                localStorage.removeItem("orange_" + demandeId);
            }
        });
    });
});
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>
<script>
function exporterPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    
     const headers = ["Matériel", "Numéro d'inventaire", "Observation", "Consommable", "Urgent", "Agent", "Date", "Traiter"];
    const lignes = Array.from(document.querySelectorAll(".ligne-reclamation"))
        .filter(row => row.offsetParent !== null);
     const tableRows = [];
    lignes.forEach(row => {
        const cells = row.querySelectorAll("td");
        const rowData = [];

        for (let i = 0; i < cells.length - 1; i++) {
            rowData.push(cells[i].innerText.trim());
        }

        const checkbox = cells[cells.length - 1].querySelector("input[type='checkbox']");
        rowData.push(checkbox && checkbox.checked ? "Oui" : "Non");

        tableRows.push(rowData);
    });
      const pageWidth = doc.internal.pageSize.getWidth();
    doc.setFontSize(16);
    doc.setFont("helvetica", "bold");
    doc.text("Réclamations", pageWidth / 2, 20, { align: "center" });

    doc.autoTable({
        startY: 30,
        head: [headers],
        body: tableRows,
        styles: { fontSize: 10, cellPadding: 3 },
        headStyles: { fillColor: [33, 150, 243] }
    });

    doc.save("reclamations.pdf");
}
</script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>



<script>
$(document).ready(function () {
   $('.select2').select2({
    width: '100%',
    minimumResultsForSearch: 0
   });
   
   // Initialize Select2 for modals when they open
   $('#modalRechercheAgent').on('shown', function() {
       $('.select2-modal-agent').select2({
           width: '100%',
           minimumResultsForSearch: 0,
           dropdownParent: $('#modalRechercheAgent')
       });
   });
   
   $('#modalRechercheMateriel').on('shown', function() {
       $('.select2-modal-mat').select2({
           width: '100%',
           minimumResultsForSearch: 0,
           dropdownParent: $('#modalRechercheMateriel')
       });
   });
});

// Initialize Select2 when modals are opened
function openModalRecherche(modalId) {
    document.getElementById(modalId).style.display = 'block';
    
    // Wait for modal to be visible, then initialize Select2
    setTimeout(function() {
        if (modalId === 'modalRechercheAgent') {
            $('.select2-modal-agent').select2({
                width: '100%',
                minimumResultsForSearch: 0,
                dropdownParent: $('#modalRechercheAgent')
            });
        } else if (modalId === 'modalRechercheMateriel') {
            $('.select2-modal-mat').select2({
                width: '100%',
                minimumResultsForSearch: 0,
                dropdownParent: $('#modalRechercheMateriel')
            });
        }
    }, 100);
}
</script>



<script>
   window.addEventListener("DOMContentLoaded", () => {
    const urlParams = new URLSearchParams(window.location.search);
    const section = urlParams.get('section') || 'materiel';
    
    if (section) {
        showSection(section);
        
        // Auto-open submenu if section is type-materiel or direction
        if (section === 'type-materiel' || section === 'direction') {
            document.getElementById('submenu-parametres').classList.add('active');
        }
    }
});
</script>
<?php
ob_end_flush();
?>

<script>
// Live Search for Type Matériel - Instant filtering
const searchInputType = document.getElementById('liveSearchType');
const typeRows = document.querySelectorAll('.type-row');

if (searchInputType) {
    searchInputType.addEventListener('input', function() {
        const searchValue = this.value.toLowerCase().trim();
        
        typeRows.forEach(row => {
            const code = row.querySelector('.code-type')?.textContent.toLowerCase() || '';
            const libelle = row.querySelector('.libelle-type')?.textContent.toLowerCase() || '';
            
            if (code.includes(searchValue) || libelle.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
}

// Live Search for Direction - Instant filtering
const searchInputDir = document.getElementById('liveSearchDir');
const dirRows = document.querySelectorAll('.dir-row');

if (searchInputDir) {
    searchInputDir.addEventListener('input', function() {
        const searchValue = this.value.toLowerCase().trim();
        
        dirRows.forEach(row => {
            const code = row.querySelector('.code-dir')?.textContent.toLowerCase() || '';
            const libelle = row.querySelector('.libelle-dir')?.textContent.toLowerCase() || '';
            
            if (code.includes(searchValue) || libelle.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
}
</script>


<script>
// Live Search for Type Matériel
let searchTimeoutType;
const searchInputType = document.getElementById('liveSearchType');

if (searchInputType) {
    searchInputType.addEventListener('input', function() {
        clearTimeout(searchTimeoutType);
        const searchValue = this.value.trim();
        
        searchTimeoutType = setTimeout(() => {
            const currentUrl = new URL(window.location.href);
            currentUrl.searchParams.set('section', 'type-materiel');
            if (searchValue) {
                currentUrl.searchParams.set('search_type', searchValue);
            } else {
                currentUrl.searchParams.delete('search_type');
            }
            currentUrl.searchParams.set('page_type', '1');
            window.location.href = currentUrl.toString();
        }, 500);
    });
}

// Live Search for Direction
let searchTimeoutDir;
const searchInputDir = document.getElementById('liveSearchDir');

if (searchInputDir) {
    searchInputDir.addEventListener('input', function() {
        clearTimeout(searchTimeoutDir);
        const searchValue = this.value.trim();
        
        searchTimeoutDir = setTimeout(() => {
            const currentUrl = new URL(window.location.href);
            currentUrl.searchParams.set('section', 'direction');
            if (searchValue) {
                currentUrl.searchParams.set('search_dir', searchValue);
            } else {
                currentUrl.searchParams.delete('search_dir');
            }
            currentUrl.searchParams.set('page_dir', '1');
            window.location.href = currentUrl.toString();
        }, 500);
    });
}
</script>
<script>
// Comment editing functionality
document.addEventListener("DOMContentLoaded", function() {
    
    function attachCommentEvents(cell) {
        const icon = cell.querySelector('.icon-edit-comment');
        
        // Remove old event listeners by cloning
        const newIcon = icon.cloneNode(true);
        icon.parentNode.replaceChild(newIcon, icon);
        
        // Show/hide edit icon on hover
        cell.onmouseenter = function() {
            this.querySelector('.icon-edit-comment').style.display = 'inline-block';
        };
        
        cell.onmouseleave = function() {
            if (!this.classList.contains('editing')) {
                this.querySelector('.icon-edit-comment').style.display = 'none';
            }
        };
        
        // Edit comment on click
        newIcon.addEventListener('click', function() {
            const display = cell.querySelector('.comment-display');
            const currentText = display.textContent === "Aucun commentaire" ? "" : display.textContent;
            const demandeId = cell.dataset.id;

            if (!cell.classList.contains('editing')) {
                cell.classList.add('editing');
                cell.innerHTML = `
                    <textarea class='comment-textarea' style='width: 100%; min-height: 60px; padding: 8px; background: #2c2c2c; border: 2px solid #6a5cff; border-radius: 6px; color: #fff; font-size: 14px; resize: vertical;'>${currentText}</textarea>
                    <div style='display: flex; gap: 5px; margin-top: 5px;'>
                        <button class='btn-save-comment' style='padding: 4px 12px; font-size: 13px; background: linear-gradient(135deg, #6a5cff, #9b7bff); border: none; border-radius: 4px; color: white; cursor: pointer;'>
                            <i class='fas fa-check'></i> Enregistrer
                        </button>
                        <button class='btn-cancel-comment' style='padding: 4px 12px; font-size: 13px; background: #444; border: none; border-radius: 4px; color: white; cursor: pointer;'>
                            <i class='fas fa-times'></i> Annuler
                        </button>
                    </div>
                `;

                // Focus on textarea
                const textarea = cell.querySelector('.comment-textarea');
                textarea.focus();
                textarea.setSelectionRange(textarea.value.length, textarea.value.length);

                // Save comment
                cell.querySelector('.btn-save-comment').addEventListener('click', function() {
                    const newComment = cell.querySelector('.comment-textarea').value.trim();
                    
                    fetch('add_comment_technicien.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `id=${demandeId}&commentaire=${encodeURIComponent(newComment)}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            cell.classList.remove('editing');
                            cell.innerHTML = `
                                <span class='comment-display'>${newComment || "Aucun commentaire"}</span>
                                <i class='fas fa-edit icon-edit-comment' title='Modifier commentaire' style='position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #6a5cff; display: none;'></i>
                            `;
                            
                            // Re-attach event listeners
                            attachCommentEvents(cell);
                        } else {
                            alert('Erreur: ' + (data.error || 'Erreur inconnue'));
                        }
                    })
                    .catch(error => {
                        alert('Erreur de connexion au serveur');
                        console.error(error);
                    });
                });

                // Cancel edit
                cell.querySelector('.btn-cancel-comment').addEventListener('click', function() {
                    cell.classList.remove('editing');
                    cell.innerHTML = `
                        <span class='comment-display'>${currentText || "Aucun commentaire"}</span>
                        <i class='fas fa-edit icon-edit-comment' title='Modifier commentaire' style='position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #6a5cff; display: none;'></i>
                    `;
                    
                    // Re-attach event listeners
                    attachCommentEvents(cell);
                });
            }
        });
    }
    
    // Initialize all comment cells
    document.querySelectorAll('.comment-cell').forEach(cell => {
        attachCommentEvents(cell);
    });
});
</script>


<script>
// Form validation
function validateUserForm() {
    const nom = document.getElementById('nom_user').value.trim();
    const prenom = document.getElementById('prn_user').value.trim();
    const password = document.getElementById('motdepasse_user').value.trim();
    const matricule = document.getElementById('matricule_user').value.trim();
    const typeRadios = document.querySelectorAll('input[name="type"]');
    const regexNomPrenom = /^[A-Za-zÀ-ÿ\s]+$/;
    
    let typeSelected = false;

  if (!nom || !regexNomPrenom.test(nom)) {
       alert('⚠️ Nom invalide (lettres et espaces seulement)');
        return false;
    }

    if (!prenom || !regexNomPrenom.test(prenom)) {
       alert('⚠️ Prénom invalide (lettres et espaces seulement)');
        return false;
    }



    typeRadios.forEach(radio => {
        if (radio.checked) typeSelected = true;
    });
    
    if (!nom || !prenom || !password || !matricule || !typeSelected) {
        alert('⚠️ Veuillez remplir tous les champs obligatoires');
        return false;
    }
    
    if (password.length < 4) {
        alert('⚠️ Le mot de passe doit contenir au moins 4 caractères');
        return false;
    }
    
    return true;
}


// Password toggle - Moved to end of file to ensure DOM is loaded
document.addEventListener("DOMContentLoaded", function() {
    const toggleBtn = document.getElementById("togglePasswordUser");
    if (toggleBtn) {
        toggleBtn.addEventListener("click", function() {
            const passwordInput = document.getElementById("motdepasse_user");
            if (passwordInput) {
                if (passwordInput.type === "password") {
                    passwordInput.type = "text";
                    this.classList.remove("fa-eye-slash");
                    this.classList.add("fa-eye");
                } else {
                    passwordInput.type = "password";
                    this.classList.remove("fa-eye");
                    this.classList.add("fa-eye-slash");
                }
            }
        });
    }
});
</script>

</body>
</html>