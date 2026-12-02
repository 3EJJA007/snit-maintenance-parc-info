<?php
header('Content-Type: application/json');
$conn = mysqli_connect("localhost", "root", "", "bd");
if (!$conn) {
    http_response_code(500);
    echo json_encode(['error' => "Erreur connexion : " . mysqli_connect_error()]);
    exit;
}
$id = $_POST['id'] ?? null;
$obs = $_POST['observation'] ?? '';
$urg = $_POST['urgent'] ?? '';
$cons = $_POST['consommable'] ?? '';
$sql = "UPDATE demandemaintenance 
        SET observation=?, urgent=?, consommable=? 
        WHERE id=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sssi", $obs, $urg, $cons, $id);

if (mysqli_stmt_execute($stmt)) {
    http_response_code(200);
    echo json_encode(['success' => true]);
} else {
    http_response_code(500);
    echo json_encode(['error' => "Erreur mise à jour"]);
}
mysqli_stmt_close($stmt);
mysqli_close($conn);
?> 
