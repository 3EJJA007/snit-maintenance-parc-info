<?php
// ?? Connexion MySQL
$cox = mysqli_connect("localhost", "root", "", "bd") or die("Connexion échouée");

// ?? Ouvrir le fichier CSV
$fichier = fopen("AGENT.csv", "r");
if (!$fichier) {
    die("? Impossible d'ouvrir le fichier AGENT.csv");
}

// ?? Ignorer la première ligne si elle contient des titres
$entete = true;
while (($row = fgetcsv($fichier, 1000, ",")) !== FALSE) {
    if ($entete) { 
        $entete = false;
        continue;
    }

    // Colonnes : A=IDT_MATAG, B=IDT_NOMAG, C=IDT_PRNAG
    $IDT_MATAG = trim($row[0]);
    $IDT_NOMAG = trim($row[1]);
    $IDT_PRNAG = trim($row[2]);

    if (empty($IDT_MATAG)) continue; // ignorer lignes vides

    // ?? Requête d’insertion
    $sql = "INSERT INTO utilisateur (ncin, nom, prenom, motdepasse, tel, matricule, type)
            VALUES ('$IDT_MATAG', '$IDT_NOMAG', '$IDT_PRNAG', '$IDT_MATAG', NULL, '$IDT_MATAG', 'Agent')";

    if (!mysqli_query($cox, $sql)) {
        echo "?? Erreur pour $IDT_MATAG : " . mysqli_error($cox) . "<br>";
    }
}

fclose($fichier);
mysqli_close($cox);

echo "? Importation terminée avec succès !";
?>