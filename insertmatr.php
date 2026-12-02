<?php
// Connexion MySQL
$cox = mysqli_connect("localhost", "root", "", "bd") or die("Connexion échouée");

// Ouvrir le fichier CSV
if (($handle = fopen("liste_materiel.csv", "r")) !== FALSE) {
    $isFirstRow = true;

    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        // Ignorer la première ligne (en-têtes)
        if ($isFirstRow) { 
            $isFirstRow = false;
            continue;
        }

        // Colonnes : A=designation, B=n° d'inventaire, C=Modèle, D=Etat, E=n°serie
        $designation = trim($data[3]);
        $inventaire  = trim($data[5]);
        $modele      = trim($data[4]);
        $etat        = trim($data[7]);
        $numserie    = trim($data[6]);
        $commentaire = NULL;

        // Ignorer les lignes sans inventaire
        if (empty($inventaire)) continue;

        // Sécuriser les valeurs pour éviter les erreurs SQL
        $designation = mysqli_real_escape_string($cox, $designation);
        $inventaire  = mysqli_real_escape_string($cox, $inventaire);
        $modele      = mysqli_real_escape_string($cox, $modele);
        $etat        = mysqli_real_escape_string($cox, $etat);
        $numserie    = mysqli_real_escape_string($cox, $numserie);

        // Requête d’insertion
        $sql = "INSERT INTO materiel (type_materiel, numinventaire, marque, commentaire, Etat, num_serie)
                VALUES ('$designation', '$inventaire', '$modele', NULL, '$etat', '$numserie')";

        if (!mysqli_query($cox, $sql)) {
            echo "?? Erreur pour l’inventaire $inventaire : " . mysqli_error($cox) . "<br>";
        }
    }

    fclose($handle);
    echo "<br>? Importation terminée avec succès !";
} else {
    echo "? Impossible d’ouvrir le fichier liste_materiel.csv";
}

mysqli_close($cox);
?>