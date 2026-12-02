<?php
if (!isset($_GET['ncin'])) {
    echo '<div class="message-succes">❌ Erreur : aucun NCIN fourni.</div>';
    exit;
}

$ncin = $_GET['ncin'];
$cox = mysqli_connect("localhost", "root", "", "bd") or die("Connexion échouée");

$res = mysqli_query($cox, "SELECT * FROM utilisateur WHERE ncin = '$ncin'");
if (mysqli_num_rows($res) == 0) {
    echo '<div class="message-succes">❌ Utilisateur introuvable.</div>';
    exit;
}

$data = mysqli_fetch_assoc($res);
mysqli_close($cox);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Utilisateur</title>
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
    <h1>Modifier un Utilisateur</h1>
</header>

<main>
    <div class="animate-in">
        <form action="update.php" method="POST">
            <input type="hidden" name="ncin" value="<?php echo $data['ncin']; ?>">

            <label for="nom">Nom</label>
            <input type="text" name="nom" value="<?php echo $data['nom']; ?>" required>

            <label for="prn">Prénom</label>
            <input type="text" name="prn" value="<?php echo $data['prenom']; ?>" required>

            <label for="motdepasse">Mot de passe</label>
            <input type="text" name="motdepasse" value="<?php echo $data['motdepasse']; ?>" required>

            <label for="matricule">Matricule</label>
            <input type="text" name="matricule" value="<?php echo $data['matricule']; ?>" required>

            <label for="tel">Téléphone</label>
            <input type="text" name="tel" value="<?php echo $data['tel']; ?>" required>

            <div class="btn-group">
                <button type="submit">Enregistrer</button>
                <br>
                <a href="afficher.php"  >Annuler</a>
            </div>
        </form>
    </div>
</main>
</body>
</html>
