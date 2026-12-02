<?php
session_start();
$conn = new mysqli("localhost", "root", "", "bd");
if ($conn->connect_error) die("Erreur connexion");

$id = $_GET['id'] ?? null;
if (!$id) header("Location: technicien.php?section=direction");

$res = $conn->query("SELECT * FROM type_direction WHERE id_dir = $id");
$direction = $res->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $code = $_POST['core_dir'];
    $libelle = $_POST['libelle_dir'];

    $stmt = $conn->prepare("UPDATE type_direction SET core_dir=?, libelle_dir=? WHERE id_dir=?");
    $stmt->bind_param("ssi", $code, $libelle, $id);
    $stmt->execute();

    $_SESSION['success_message_dir'] = "✅ Direction modifiée avec succès";
    header("Location: technicien.php?section=direction");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Direction</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="snit.png" type="image/png" />
    <style>
  .animate-in {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeSlideIn 0.8s ease forwards;
  }

  @keyframes fadeSlideIn {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
</style>
</head>
<body>
<header>
    <img src="snit.png" alt="Logo SNIT" class="logo">
    <h1>Modifier Direction</h1>
</header>

<main>
    <div class="animate-in">
<form method="POST">
    <label>Code Direction</label>
    <input type="text" name="core_dir" value="<?= $direction['core_dir'] ?>" required>

    <label>Libellé</label>
    <input type="text" name="libelle_dir" value="<?= $direction['libelle_dir'] ?>" required>
<div class="btn-group">
    <button type="submit">Enregistrer</button>
    <br>
    <a href="technicien.php?section=direction" class="btn btn-secondary">
        Annuler
    </a>
</div>
</form>

</div>
</main>
</body>
</html>