<?php
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(['success' => false, 'error' => 'Méthode non autorisée']);
    exit;
}

$id = $_POST['id'] ?? '';

if (empty($id)) {
    echo json_encode(['success' => false, 'error' => 'ID manquant']);
    exit;
}

$conn = new mysqli("localhost", "root", "", "bd");
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'error' => 'Erreur de connexion']);
    exit;
}

// Delete the affectation
// When this record is deleted, the material will automatically become available again
// because get_materiels_by_type.php excludes materials that exist in affectation table
$stmt = $conn->prepare("DELETE FROM affectation WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $stmt->error]);
}

$stmt->close();
$conn->close();
?>