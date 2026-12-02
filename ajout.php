<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat de l'opération</title>
    <link rel="stylesheet" href="style.css">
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
$cox = mysqli_connect("localhost", "root", "", "bd") or die("Connexion échouée");
$ncin = $_POST["nci"];
$nom = $_POST["nom"];
$prn = $_POST["prn"];
$motdepasse = $_POST["motdepasse"];
$tel = $_POST["tel"];
$typ = $_POST["type"];
$matricule = $_POST["matricule"];

$check = mysqli_query($cox, "SELECT * FROM utilisateur WHERE ncin = '$ncin' OR matricule = '$matricule'");

if (mysqli_num_rows($check) > 0) {
    $message = "";
    while ($row = mysqli_fetch_assoc($check)) {
        if ($row['ncin'] == $ncin) {
            $message .= '<div class="message-succes">❌ Ce numéro de carte d\'identité existe déjà ! </div> <br>';
        }
        if ($row['matricule'] == $matricule) {
            $message .= '<div class="message-succes">❌ Ce matricule existe déjà </div> <br>';
        }
    }
    echo '<div class="message-error">' . $message . '</div>';
}
else {
    $sql = "INSERT INTO utilisateur (ncin, nom, prenom, motdepasse, tel, type, matricule) 
            VALUES ('$ncin', '$nom', '$prn', '$motdepasse' , '$tel', '$typ', '$matricule')";
    
    if (mysqli_query($cox, $sql)) {
        echo '<div class="message-succes">✅ Utilisateur ajouté avec succès.</div>';
    } else {
        echo '<div class="message-succes">❌ Erreur: ' . mysqli_error($cox) . '</div>';
    }
}
mysqli_close($cox);

?>

<br>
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

