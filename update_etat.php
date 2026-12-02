<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {
    $id = $_POST["id"];

    $conn = mysqli_connect("localhost", "root", "", "bd");
    if (!$conn) {
        http_response_code(500);
        exit("Erreur connexion DB");
    }
    $sql = "UPDATE demandemaintenance SET etat = 'traitée' WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        echo "ok";
    } else {
        http_response_code(400);
        echo "Rien à mettre à jour.";
    }
} else {
    http_response_code(400);
    echo "Données manquantes.";
}
?>
