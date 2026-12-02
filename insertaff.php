<?php
die("INSER AFF CALLED");
// Connexion MySQL
$cox = mysqli_connect("localhost", "root", "", "bd") or die("Connexion �chou�e : " . mysqli_connect_error());

// Ouvrir le fichier CSV (plac� dans le m�me dossier)
if (($handle = fopen("liste_materiel.csv", "r")) !== FALSE) {
    $isFirstRow = true;

    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        // Ignorer la premi�re ligne (en-t�tes)
        if ($isFirstRow) {
            $isFirstRow = false;
            continue;
        }

        // Colonnes du fichier CSV :
        // 0 = num_bureau, 1 = direction, 2 = texte contenant pr�nom, 
        // 3 = type_materiel, 4 = marque, 5 = numinventaire
        $num_bureau = trim($data[0]);
        $direction  = trim($data[1]);
        $prenom_txt = trim($data[2]);
        $type_m     = trim($data[3]);
        $marque     = trim($data[4]);
        $inventaire = trim($data[5]);

        // Ignorer les lignes incompl�tes
        if (empty($prenom_txt) || empty($type_m) || empty($inventaire)) continue;

        // ? Trouver l�agent correspondant (si la colonne 2 contient le pr�nom)
        $prenom_txt_escaped = mysqli_real_escape_string($cox, $prenom_txt);
        $sqlAgent = "SELECT ncin FROM utilisateur 
                     WHERE '$prenom_txt_escaped' LIKE CONCAT('%', prenom, '%')
                     LIMIT 1";
        $resAgent = mysqli_query($cox, $sqlAgent);
        $id_agent = null;
        if ($resAgent && mysqli_num_rows($resAgent) > 0) {
            $rowA = mysqli_fetch_assoc($resAgent);
            $id_agent = $rowA['ncin'];
        }

        // ? Trouver le mat�riel correspondant
        $sqlMat = "SELECT id FROM materiel 
                   WHERE type_materiel = '" . mysqli_real_escape_string($cox, $type_m) . "'
                   AND marque = '" . mysqli_real_escape_string($cox, $marque) . "'
                   AND numinventaire = '" . mysqli_real_escape_string($cox, $inventaire) . "'
                   LIMIT 1";
        $resMat = mysqli_query($cox, $sqlMat);
        $id_materiel = null;
        if ($resMat && mysqli_num_rows($resMat) > 0) {
            $rowM = mysqli_fetch_assoc($resMat);
            $id_materiel = $rowM['id'];
        }

        // ? V�rifier si l�affectation existe d�j�
        $exists = false;
        if ($id_agent && $id_materiel) {
            $check = "SELECT id FROM affectation 
                      WHERE id_agent='$id_agent' AND id_materiel='$id_materiel'";
            $resCheck = mysqli_query($cox, $check);
            if ($resCheck && mysqli_num_rows($resCheck) > 0) {
                $exists = true;
            }
        }

        // ? Ins�rer si on trouve les deux et que ce n�est pas un doublon
        if ($id_agent && $id_materiel && !$exists) {
            $sqlInsert = "INSERT INTO affectation (id_agent, id_materiel, date_affectation, commentaire, num_bureau, direction)
                          VALUES ('$id_agent', '$id_materiel', NULL, NULL,
                                  '" . mysqli_real_escape_string($cox, $num_bureau) . "',
                                  '" . mysqli_real_escape_string($cox, $direction) . "')";
            if (!mysqli_query($cox, $sqlInsert)) {
                echo "?? Erreur insertion (agent $id_agent / mat�riel $id_materiel) : " . mysqli_error($cox) . "<br>";
            } else {
                echo "? Affectation ajout�e ? Agent: $id_agent / Mat�riel: $id_materiel<br>";
            }
        } elseif ($exists) {
            echo "? D�j� existant ? Agent: $id_agent / Mat�riel: $id_materiel<br>";
        } else {
            echo "? Non trouv� ? Agent: '$prenom_txt', Mat�riel: '$type_m / $marque / $inventaire'<br>";
        }
    }

    fclose($handle);
    echo "<br>? Importation termin�e avec succ�s !";
} else {
    echo "? Impossible d�ouvrir le fichier liste_materiel.csv";
}

mysqli_close($cox);
?>