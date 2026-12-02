<?php
session_start();
$conn = new mysqli("localhost", "root", "", "bd");
if ($conn->connect_error) die("Erreur connexion");

$id = $_GET['id'] ?? null;
if (!$id) header("Location: technicien.php?section=type-materiel");

$res = $conn->query("SELECT * FROM type_mat WHERE id_mat = $id");
$type = $res->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $code = $_POST['code_mat'];
    $libelle = $_POST['libelle_mat'];

    $stmt = $conn->prepare("UPDATE type_mat SET code_mat=?, libelle_mat=? WHERE id_mat=?");
    $stmt->bind_param("ssi", $code, $libelle, $id);
    $stmt->execute();

    $_SESSION['success_message_type'] = "✅ Type modifié avec succès";
    header("Location: technicien.php?section=type-materiel");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier type Matériel</title>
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
    <h1>Modifier type Matériel</h1>
</header>

<main>
    <div class="animate-in">
<form method="POST">
    <label>Code Matériel</label>
    <input type="text" name="code_mat" value="<?= $type['code_mat'] ?>" required>

    <label>Libellé</label>
    <input type="text" name="libelle_mat" value="<?= $type['libelle_mat'] ?>" required>
<div class="btn-group">
    <button type="submit">Enregistrer</button>
    <br>
    <a href="technicien.php?section=type-materiel" class="btn btn-secondary">
        Annuler
    </a>
</div>
</form>

</div>
</main>
</body>
</html>