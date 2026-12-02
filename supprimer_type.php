<?php
session_start();
$conn = new mysqli("localhost", "root", "", "bd");
if ($conn->connect_error) die("Erreur connexion");

$id = $_GET['id'] ?? null;
if ($id) {
    $conn->query("DELETE FROM type_mat WHERE id_mat = $id");
    $_SESSION['success_message_type'] = "🗑️ Type de matériel supprimé";
}

header("Location: technicien.php?section=type-materiel");
exit;