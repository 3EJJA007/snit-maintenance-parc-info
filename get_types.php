<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "bd");
if ($conn->connect_error) {
    echo json_encode(['error' => 'Erreur de connexion']);
    exit;
}

// Get distinct material types that have at least one unassigned material
$sql = "SELECT DISTINCT m.type_materiel 
        FROM materiel m 
        WHERE m.numinventaire NOT IN (
            SELECT id_materiel FROM affectation
        )
        ORDER BY m.type_materiel";

$result = $conn->query($sql);

$types = [];
while ($row = $result->fetch_assoc()) {
    $types[] = $row;
}

echo json_encode($types);

$conn->close();
?>