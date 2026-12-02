<?php
$conn = mysqli_connect("localhost", "root", "", "bd");
if (!$conn) {
    http_response_code(500);
    echo json_encode(['error' => "Erreur connexion : " . mysqli_connect_error()]);
    exit;
}
$id = $_POST['id'];
$sql = "DELETE FROM demandemaintenance WHERE id=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
if (mysqli_stmt_execute($stmt)) {
    http_response_code(200);
    echo json_encode(['success' => true]);
} else {
    http_response_code(500);
    echo json_encode(['error' => "Erreur suppression"]);
}
mysqli_stmt_close($stmt);
mysqli_close($conn);
?> 
