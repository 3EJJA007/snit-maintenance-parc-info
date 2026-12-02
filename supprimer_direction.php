<?php
session_start();
$conn = new mysqli("localhost", "root", "", "bd");
if ($conn->connect_error) die("Erreur connexion");

$id = $_GET['id'] ?? null;
if ($id) {
    $conn->query("DELETE FROM type_direction WHERE id_dir = $id");
    $_SESSION['success_message_dir'] = "🗑️ Direction supprimée avec succès";
}

header("Location: technicien.php?section=direction");
exit;