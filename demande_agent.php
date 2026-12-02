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

$sql = "SELECT DISTINCT
    d.id,
    d.id_materiel,
    m.type_materiel,
    m.numinventaire,
    m.marque,
    d.observation,
    d.urgent,
    d.consommable,
    d.date_demande,
    d.etat,
    d.commentaire_technicien
FROM demandemaintenance d
JOIN materiel m ON d.id_materiel = m.numinventaire
WHERE d.id_agent = ?
ORDER BY d.date_demande DESC";



$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $matricule);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Demandes</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" href="snit.png" type="image/png" />
    <link rel="stylesheet" href="style.css">
    <style>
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
     
        .row-green {
    background-color: #a5d6a7 !important;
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
 .retour{
            position: absolute;
            top: 4px;
            right: 40px;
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
<body style="background-color: #111;" class="animate-in">
    <div class="header">
        <h2>🛠️Demandes de maintenance de <?php echo htmlspecialchars($prenom . ' ' . $nom); ?></h2>
    </div>

    <table>
        <tr>
             <th>Rang</th> 
            <th>Type Matériel</th>
            <th>Numéro d'inventaire</th>
            <th>Marque</th>
            <th>Observation</th>
            <th>Urgent</th>
            <th>Consommable</th>
            <th>Date</th>
            <th>Commentaire Technicien</th>
            <th>Traiter</th>
            <th>Actions</th>
        </tr>
        <?php 
$rang = 1;
while ($row = mysqli_fetch_assoc($result)) { 
    $commentaireTech = htmlspecialchars($row['commentaire_technicien'] ?? '');
?>
<tr class='ligne-reclamation <?php echo ($row['etat'] === 'traitée') ? 'row-green' : ''; ?>'
     data-id="<?php echo $row['id']; ?>">
    <td><?php echo $rang++; ?></td>
    <td><?php echo htmlspecialchars($row['type_materiel']); ?></td>
    <td><?php echo htmlspecialchars($row['id_materiel']); ?></td>
    <td><?php echo htmlspecialchars($row['marque']); ?></td>
    <td class="obs"><?php echo htmlspecialchars($row['observation']); ?></td>
    <td class="urg"><?php echo htmlspecialchars($row['urgent']); ?></td>
    <td class="cons"><?php echo htmlspecialchars($row['consommable']); ?></td>
    <td><?php echo htmlspecialchars($row['date_demande']); ?></td>
  <td style="max-width: 250px; padding: 10px;">
    <?php if (!empty($commentaireTech)): ?>
        <div style="padding: 12px;">
            
            <p style="margin: 0; color: #000000; font-size: 13px; line-height: 1.5;">
                <?php echo $commentaireTech; ?>
            </p>
        </div>
    <?php else: ?>
        <div style="padding: 10px; background: rgba(255,255,255,0.03); border: 1px dashed rgba(255,255,255,0.15); border-radius: 6px; text-align: center;">
            <span style="color: #888; font-size: 12px;">Aucun commentaire</span>
        </div>
    <?php endif; ?>
</td>
    <td>
        <input type='checkbox' class='check-traite'
         data-id='<?php echo $row['id']; ?>'
         data-etat='<?php echo $row['etat']; ?>'
         <?php if ($row['etat'] === 'traitée') echo 'checked disabled'; ?>>
    </td>
    <td>
        <i class="fas fa-edit icon-modifier" title="Modifier"></i>
        <i class="fas fa-trash icon-supprimer" title="Supprimer"></i>
    </td>
</tr>
<?php } ?>
    </table>
   <div class="center-link">
    <a href="agent.php" class="retour">
        ← Retour à l'Espace Agent
    </a>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".check-traite").forEach(checkbox => {
        const row = checkbox.closest("tr");
        const demandeId = checkbox.dataset.id;
        const etat = checkbox.dataset.etat;

        // Check if treated (green)
        if (etat === 'traitée') {
            row.style.backgroundColor = "#a5d6a7";
            checkbox.checked = true;
            checkbox.disabled = true;
        } 
        // Check if orange state exists in localStorage (technicien checked it)
        else if (localStorage.getItem("orange_" + demandeId) === "true") {
            row.style.backgroundColor = "#e8ab5aff"; // Orange
            checkbox.checked = false; // Keep unchecked until agent confirms
            checkbox.disabled = false;
        }

        checkbox.addEventListener("change", function () {
            const idDemande = this.dataset.id;

            if (this.checked) {
                fetch('update_etat.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'id=' + encodeURIComponent(idDemande)
                })
                .then(response => response.text())
                .then(data => {
                    row.style.backgroundColor = "#a5d6a7"; // Green when agent confirms
                    checkbox.disabled = true;
                    localStorage.removeItem("orange_" + idDemande); // Remove orange state
                })
                .catch(error => {
                    alert("Erreur lors de la mise à jour.");
                    console.error(error);
                });
            } else {
                // If unchecked, remove orange state
                row.style.backgroundColor = "#eb6a77ff"; // Back to red
                localStorage.removeItem("orange_" + idDemande);
            }
        });
    });

    // Icon handlers (modifier/supprimer) - keep existing code
    document.querySelectorAll(".icon-modifier").forEach(icon => {
        icon.addEventListener("click", function () {
            const row = this.closest("tr");
            const id = row.dataset.id;
            const obsCell = row.querySelector(".obs");
            const urgCell = row.querySelector(".urg");
            const consCell = row.querySelector(".cons");

            if (!row.classList.contains("editing")) {
                row.classList.add("editing");
                obsCell.innerHTML = `<input type="text" value="${obsCell.textContent}">`;
                urgCell.innerHTML = `<input type="text" value="${urgCell.textContent}">`;
                consCell.innerHTML = `<input type="text" value="${consCell.textContent}">`;
                this.classList.remove("fa-edit");
                this.classList.add("fa-save");
                this.style.color = "#4caf50";
            } else {
                const newObs = obsCell.querySelector("input").value;
                const newUrg = urgCell.querySelector("input").value;
                const newCons = consCell.querySelector("input").value;
                fetch('updtdemd.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `id=${id}&observation=${encodeURIComponent(newObs)}&urgent=${encodeURIComponent(newUrg)}&consommable=${encodeURIComponent(newCons)}`
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success){
                        obsCell.textContent = newObs;
                        urgCell.textContent = newUrg;
                        consCell.textContent = newCons;
                        row.classList.remove("editing");
                        this.classList.remove("fa-save");
                        this.classList.add("fa-edit");
                        this.style.color = "#ff9800";
                    } else {
                        alert("Erreur lors de la mise à jour: " + (data.error || "Erreur inconnue"));
                    }
                })
                .catch(() => alert("Erreur de connexion au serveur"));
            }
        });
    });

    document.querySelectorAll(".icon-supprimer").forEach(icon => {
        icon.addEventListener("click", function () {
            const row = this.closest("tr");
            const id = row.dataset.id;
            if (confirm("Voulez-vous vraiment supprimer cette demande ?")) {
                fetch('delete_demande.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `id=${id}`
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success){
                        row.remove();
                    } else {
                        alert("Erreur lors de la suppression: " + (data.error || "Erreur inconnue"));
                    }
                })
                .catch(() => alert("Erreur de connexion au serveur"));
            }
        });
    });
});


</script>
</body>
</html> 
