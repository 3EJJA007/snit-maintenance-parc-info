<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['matricule'])) {
    echo json_encode(['success' => false, 'error' => 'Non authentifié']);
    exit;
}

$conn = new mysqli("localhost", "root", "", "bd");
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'error' => 'Erreur de connexion']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['commentaire'])) {
    $id = $_POST['id'];
    $commentaire = trim($_POST['commentaire']);
    
    $stmt = $conn->prepare("UPDATE demandemaintenance SET commentaire_technicien = ? WHERE id = ?");
    $stmt->bind_param("si", $commentaire, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }
    
    $stmt->close();
}

$conn->close();
?>