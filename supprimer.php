<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat de l'opération</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="snit.png" type="image/png" />
    <style>
        .message-box {
            background-color: #f9f9f9;
            border-left: 8px solid #4CAF50;
            padding: 20px;
            margin: 40px auto;
            width: 60%;
            border-radius: 10px;
            font-size: 18px;
        }
        .error {
            border-left-color: #f44336;
            color: #d8000c;
        }
        .success {
            border-left-color: #4CAF50;
            color: #256029;
        }
        .links {
            margin-top: 20px;
        }
        .links a {
            margin-right: 20px;
            text-decoration: none;
            color: #0077cc;
        }
        
    </style>
</head>
<body>

<header>
    <img src="snit.png" alt="Logo SNIT" class="logo">
    <h1>SNIT - Résultat</h1>
</header>

<main>
    <?php
if (!isset($message)) {
    $message = '';
}
if (!isset($type)) {
    $type = '';
}
?>
    <div class="form-container">
        <div class="message-box <?php echo $type; ?>">
            <?php echo $message; ?>
            <div class="links">
                <?php
if (isset($_GET['ncin'])) {
    $ncin = $_GET['ncin'];
    $cox = mysqli_connect("localhost", "root", "", "bd") or die("Connexion échouée");
    $check = mysqli_query($cox, "SELECT * FROM utilisateur WHERE ncin = '$ncin'");
    if (mysqli_num_rows($check) == 0) {
        echo '<div class="message-succes">⚠️ Ce utilisateur n\'existe pas dans la base de données.</div>';
    } else {
        $sql = "DELETE FROM utilisateur WHERE ncin = '$ncin'";
        if (mysqli_query($cox, $sql)) {
            echo '<div class="message-succes">✅ utilisateur supprimé avec succès.</div>';
        } else {
            echo '<div class="message-succes">❌ Erreur lors de la suppression: ' . mysqli_error($cox) . '</div>';
        }
    }

    mysqli_close($cox);
} 
else {
    echo '<div class="message-succes">❌ Erreur: Aucun NCIN fourni.</div>' ;
}
?> <br>
<div class="lien-group">
                <a href="technicien.php?section=gestion-utilisateurs">↩ Retour au formulaire</a>
                <a href="afficher.php">👀 Voir les utilisateurs</a>
                </div>

            </div>
        </div>
    </div>
</main>
</body>
</html>


