<?php
if (isset($_GET['numinventaire'])) {
    $numinventaire = $_GET['numinventaire'];

    $conn = new mysqli("localhost", "root", "", "bd");
    if ($conn->connect_error) {
        die("Erreur connexion: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("SELECT numinventaire FROM materiel WHERE numinventaire = ? LIMIT 1");
    $stmt->bind_param("s", $numinventaire);
    $stmt->execute();
    $stmt->bind_result($numinventaire);

    if ($stmt->fetch()) {
        echo $numinventaire;
    } else {
        echo "Aucune numéro d'inventaire trouvée";
    }

    $stmt->close();
    $conn->close();
}
?>

