<?php
// update_etat_encours.php - Set demande to "en cours" (orange state)
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $conn = new mysqli("localhost", "root", "", "bd");
    
    if ($conn->connect_error) {
        echo json_encode(['success' => false, 'error' => 'Connection failed']);
        exit;
    }
    
    $id = $_POST['id'];
    
    // Update to "en cours" state
    $stmt = $conn->prepare("UPDATE demandemaintenance SET etat = 'en cours' WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }
    
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}
?>