<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "bd");
if ($conn->connect_error) {
    echo json_encode(['error' => 'Erreur de connexion']);
    exit;
}

$type = $_GET['type'] ?? '';

if (empty($type)) {
    echo json_encode([]);
    exit;
}

// Query to get materials that are NOT currently assigned
// We exclude materials that exist in the affectation table
$sql = "SELECT m.numinventaire, m.marque 
        FROM materiel m 
        WHERE m.type_materiel = ? 
        AND m.numinventaire NOT IN (
            SELECT id_materiel FROM affectation
        )
        ORDER BY m.marque, m.numinventaire";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $type);
$stmt->execute();
$result = $stmt->get_result();

$materiels = [];
while ($row = $result->fetch_assoc()) {
    $materiels[] = $row;
}

echo json_encode($materiels);

$stmt->close();
$conn->close();
?>