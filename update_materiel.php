<?php
$conn = new mysqli("localhost", "root", "", "bd");
if ($conn->connect_error) {
    die("Erreur connexion");
}

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $old = $_GET["numinventaire"] ?? "";

    $stmt = $conn->prepare("SELECT * FROM materiel WHERE numinventaire = ?");
    $stmt->bind_param("s", $old);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();

    if (!$row) {
        die("Matériel introuvable");
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old = $_POST["old_numinventaire"];
    $new = $_POST["numinventaire"];
    $type = $_POST["type_materiel"];
    $marque = $_POST["marque"];
    $commentaire = $_POST["commentaire"];

    $stmt = $conn->prepare(
        "UPDATE materiel 
         SET numinventaire=?, type_materiel=?, marque=?, commentaire=?
         WHERE numinventaire=?"
    );
    $stmt->bind_param("sssss", $new, $type, $marque, $commentaire, $old);
    $stmt->execute();

    header("Location: liste_materiel.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Modifier Matériel</title>
    <link rel="stylesheet" href="style.css">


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
    <h1>Modifier un Utilisateur</h1>
</header>

<main>
    <div class="animate-in">
        <form  method="POST">
    <input type="hidden" name="old_numinventaire" value="<?= htmlspecialchars($row['numinventaire']) ?>">

    <label>Type Matériel</label>
    <input type="text" name="type_materiel" value="<?= htmlspecialchars($row['type_materiel']) ?>" required>

    <label>Numéro d’inventaire</label>
    <input type="text" name="numinventaire" value="<?= htmlspecialchars($row['numinventaire']) ?>" required>

    <label>Marque</label>
    <input type="text" name="marque" value="<?= htmlspecialchars($row['marque']) ?>" required>

    <label>Commentaire</label>
    <input type="text" name="commentaire" value="<?= htmlspecialchars($row['commentaire']) ?>">

    <br><br>

    <div class="btn-group">
    <button type="submit"> Modifier</button>
    <a href="liste_materiel.php"> Annuler</a></div>
 </form>
    </div>
</main>

</body>
</html>
