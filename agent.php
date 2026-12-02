<?php
session_start();



if (!isset($_SESSION['nom'], $_SESSION['prenom'], $_SESSION['matricule']) || 
    !isset($_SESSION['type']) || 
    ($_SESSION['type'] !== 'Agent' && $_SESSION['type'] !== 'agent')) {
    header("Location: connexion.php");
    exit();
}

$nom = $_SESSION['nom'];
$prenom = $_SESSION['prenom'];
$matricule = $_SESSION['matricule'];

$conn = mysqli_connect("localhost", "root", "", "bd");
if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}


$piece_jointe = null;

if (!empty($_FILES['piece_jointe']['name'])) {
    $nom_fichier = time() . '_' . basename($_FILES['piece_jointe']['name']);
    $chemin = 'uploads/demandes/' . $nom_fichier;

    if (move_uploaded_file($_FILES['piece_jointe']['tmp_name'], $chemin)) {
        $piece_jointe = $nom_fichier;
    }
}

$sql = "SELECT DISTINCT
            a.id_materiel,
            m.type_materiel,
            m.numinventaire
        FROM affectation a
        JOIN materiel m ON a.id_materiel = m.numinventaire
        WHERE a.id_agent = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $matricule);
mysqli_stmt_execute($stmt);
$materiels = mysqli_stmt_get_result($stmt);

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enregistrer_demande'])) {
    $materiel = $_POST['materiel'] ?? '';
    $consommable = isset($_POST['consommable']) ? 'oui' : 'non';
    $observation = $_POST['observation'] ?? '';
    $urgent = $_POST['urgent'] ?? '';

    $sql = "INSERT INTO demandemaintenance (id_agent, id_materiel, observation, urgent, consommable, piece_jointe)
        VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssss", $matricule, $materiel, $observation, $urgent, $consommable,$piece_jointe);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: demande_agent.php");
        exit;
    } else {
        $message = "<div class='error-message'>❌ Erreur lors de l'enregistrement : " . mysqli_error($conn) . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace Agent</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="snit.png" type="image/png" />
    
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    
    <style>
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

        .form-style {
            background-color: #1e1e1e;
            padding: 30px 40px;
            border-radius: 16px;
            box-shadow: 0 0 12px rgba(255, 255, 255, 0.08);
            width: 100%;
            max-width: 400px;
        }

        /* Select2 Styling - Same as technicien.php */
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

        /* Input Styling - Same as technicien.php */
        input[type="text"],
        textarea,
        select:not(.select2-hidden-accessible) {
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
        textarea:hover,
        select:not(.select2-hidden-accessible):hover {
            border-color: #6a5cff !important;
            box-shadow: 0 4px 8px rgba(106, 92, 255, 0.2) !important;
        }

        input[type="text"]:focus,
        textarea:focus,
        select:not(.select2-hidden-accessible):focus {
            border-color: #6a5cff !important;
            box-shadow: 0 0 0 3px rgba(106, 92, 255, 0.1) !important;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        /* Checkbox styling */
        input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
            accent-color: #6a5cff;
        }

        /* Button Styling - Same as technicien.php */
        button {
            padding: 12px 24px;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        button[type="submit"],
        button:not([type="reset"]) {
            background: linear-gradient(135deg, #6a5cff, #9b7bff);
            color: white;
        }

        button[type="submit"]:hover,
        button:not([type="reset"]):hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(106, 92, 255, 0.4);
        }

        button[type="reset"] {
            background: #444;
            color: white;
        }

        button[type="reset"]:hover {
            background: #555;
            transform: translateY(-2px);
        }

        /* Label styling */
        label {
            display: block;
            margin-bottom: 8px;
            color: #f9f9f9;
            font-weight: 500;
            font-size: 14px;
        }

        .form-style label {
            margin-top: 15px;
        }

        .form-style label:first-of-type {
            margin-top: 0;
        }
    </style>
</head>
<body>
  <header>
    <img src="snit.png" alt="SNIT Logo" class="logo">
    <h1>Espace Agent</h1>
    <div style="position: absolute; top: 20px; left: 20px; color: #ffffff; font-size: 16px; font-weight: 600;">
        👤 <?php echo htmlspecialchars($prenom . ' ' . $nom . ' (' . $matricule . ')'); ?>
    </div>
</header>

    <main>
        <div class="animate-in">
            
            <form method="POST" class="form-style" enctype="multipart/form-data">
                <label for="materiel">Matériel :</label>
                <select name="materiel" class="select2" required>
                    <option value="">-- Choisir un matériel --</option>
                    <?php while ($row = mysqli_fetch_assoc($materiels)) { ?>
                        <option value="<?php echo $row['numinventaire']; ?>" data-type="<?php echo htmlspecialchars($row['type_materiel']); ?>">
                            <?php echo $row['type_materiel'] . " - " . $row['numinventaire']; ?>
                        </option>
                    <?php } ?>
                </select>
        
                <div id="consommable-section" style="display:none; margin-top: 15px;">
                    <label for="consommable" style="display: inline-block; margin-right: 10px;">Consommable :</label>
                    <input type="checkbox" name="consommable" id="consommable" style="display: inline-block;">
                </div>

                <label for="observation">Observation :</label>
                <textarea name="observation" rows="4" placeholder="Décrivez le problème ou la situation..."></textarea>

                <label for="urgent">Urgent :</label>
                <select name="urgent" class="select2" required>
                    <option value="">-- Choisir --</option>
                    <option value="oui">Oui</option>
                    <option value="non">Non</option>
                </select>
                <label style="display:block; margin-bottom:6px; color:#ccc; font-size:13px;">
    📎 Pièce jointe
</label>

<label
    style="
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:6px 14px;
        border-radius:999px;
        background:rgba(255,255,255,0.12);
        color:#fff;
        font-size:13px;
        cursor:pointer;
        transition:0.2s;
    "
    onmouseover="this.style.background='rgba(255,255,255,0.22)'"
    onmouseout="this.style.background='rgba(255,255,255,0.12)'"
>
    <span style="font-size:14px;">📎</span>
    Ajouter un fichier
    <input type="file" name="piece_jointe" hidden>
</label>

<script>
document.querySelector("input[name='piece_jointe']").addEventListener("change", function () {
    document.getElementById("file-name").textContent = this.files[0]?.name || "";
});
</script>

<div id="file-name" style="margin-top:6px; font-size:12px; color:#aaa;"></div>

                <div style="display: flex; justify-content: center; gap: 10px; margin-top: 20px;">
                    <button type="submit" name="enregistrer_demande" value="1">
                        Enregistrer
                    </button>
                    <button type="reset">
                        Annuler
                    </button>
                </div>
            </form>
        </div>

        <div class="link-box" style="position: fixed; bottom: 20px; right: 20px;">
            <a href="statistiques_agent.php" >
        📊 Statistiques
    </a>
            <a href="demande_agent.php">↪ Voir mes demandes</a>
        </div>
 
        <div class="logout-container">
            <a href="connexion.php" class="logout-button">Déconnexion</a>
        </div>  
    </main>

    <center>
        <div class="message">
            <?php if (!empty($message)) echo $message; ?>
        </div>
    </center>

    <!-- jQuery and Select2 JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const msg = document.querySelector('.message');
            if (msg) {
                setTimeout(() => {
                    msg.style.display = 'none';
                }, 3000); 
            }
        });

        // Initialize Select2
        $(document).ready(function () {
            $('.select2').select2({
                width: '100%',
                minimumResultsForSearch: 0
            });

            // Consommable toggle using Select2 event
            $('select[name="materiel"]').on('select2:select', function (e) {
                const selectedOption = e.params.data.element;
                const type = $(selectedOption).data('type');
                
                if (type && (type.toLowerCase().includes("imprimante") || type.toLowerCase().includes("photocopieur"))) {
                    $('#consommable-section').show();
                } else {
                    $('#consommable-section').hide();
                    $('#consommable').prop('checked', false);
                }
            });
        });
    </script>
</body>
</html>