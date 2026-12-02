<?php
$conn = new mysqli("localhost", "root", "", "bd");

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Erreur connexion"]);
    exit;
}

$sql = "SELECT numinventaire, type_materiel FROM materiel";
$result = $conn->query($sql);

$materiels = [];

while ($row = $result->fetch_assoc()) {
    $materiels[] = $row;
}

header('Content-Type: application/json');
echo json_encode($materiels);

$conn->close();
?>
