<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    session_unset();
    session_destroy();
    session_start();
}
$message = "";

// Handle password reset
if (isset($_POST['reset_password'])) {
    $conn = mysqli_connect("localhost", "root", "", "bd");
    if (!$conn) {
        die("Erreur de connexion : " . mysqli_connect_error());
    }

    $matricule_reset = $_POST['matricule_reset'] ?? '';
    $nouveau_mdp = $_POST['nouveau_mdp'] ?? '';
    $confirmer_mdp = $_POST['confirmer_mdp'] ?? '';
    
    if (empty($matricule_reset) || empty($nouveau_mdp) || empty($confirmer_mdp)) {
        $message = "<div class='alert error'>⚠ Veuillez remplir tous les champs.</div>";
    } elseif ($nouveau_mdp !== $confirmer_mdp) {
        $message = "<div class='alert error'>⚠ Les mots de passe ne correspondent pas.</div>";
    } else {
        // Check if user exists
        $check_sql = "SELECT * FROM utilisateur WHERE matricule = ?";
        $check_stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($check_stmt, "s", $matricule_reset);
        mysqli_stmt_execute($check_stmt);
        $check_result = mysqli_stmt_get_result($check_stmt);
        
        if (mysqli_num_rows($check_result) > 0) {
            // Update password
            $update_sql = "UPDATE utilisateur SET motdepasse = ? WHERE matricule = ?";
            $update_stmt = mysqli_prepare($conn, $update_sql);
            mysqli_stmt_bind_param($update_stmt, "ss", $nouveau_mdp, $matricule_reset);
            
            if (mysqli_stmt_execute($update_stmt)) {
                $message = "<div class='alert success'>✓ Mot de passe modifié avec succès !</div>";
            } else {
                $message = "<div class='alert error'>⚠ Erreur lors de la modification.</div>";
            }
            mysqli_stmt_close($update_stmt);
        } else {
            $message = "<div class='alert error'>⚠ Matricule non trouvé.</div>";
        }
        
        mysqli_stmt_close($check_stmt);
        mysqli_close($conn);
    }
}

// Handle login
if (isset($_POST['login'])) {
    $conn = mysqli_connect("localhost", "root", "", "bd");
    if (!$conn) {
        die("Erreur de connexion : " . mysqli_connect_error());
    }

    $matricule = $_POST['matricule'] ?? '';
    $motdepasse = $_POST['motdepasse'] ?? '';
    
    if (empty($matricule) || empty($motdepasse)) {
        $message = "<div class='alert error'>⚠ Veuillez remplir tous les champs.</div>";
    } else {
        if ($matricule === "1179" && $motdepasse === "123456") {
            header("Location: form.html");
            exit();
        }
        $sql = "SELECT * FROM utilisateur WHERE matricule = ? AND motdepasse = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $matricule, $motdepasse);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            $_SESSION['nom'] = $row['nom'];
            $_SESSION['prenom'] = $row['prenom'];
            $_SESSION['matricule'] = $row['matricule'];
            $_SESSION['type'] = $row['type'];

            if ($row['type'] === "Agent" || $row['type'] === "agent") {
                header("Location: agent.php");
                exit();
            } elseif ($row['type'] === "technicien") {
                header("Location: technicien.php");
                exit();
            } else {
                $message = "<div class='alert error'>⚠ Type utilisateur inconnu.</div>";
            }
        } else {
            $message = "<div class='alert error'>⚠ Utilisateur non trouvé.</div>";
        }

        mysqli_stmt_close($stmt);
        mysqli_close($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion Utilisateur</title>
<link rel="icon" href="snit.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
* {
    box-sizing: border-box;
    font-family: "Segoe UI", Tahoma, sans-serif;
}

body {
    margin: 0;
    min-height: 100vh;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    display: flex;
    align-items: center;
    justify-content: center;
}

.login-card {
    background: rgba(255,255,255,0.95);
    width: 100%;
    max-width: 420px;
    padding: 35px 40px;
    border-radius: 18px;
    box-shadow: 0 25px 50px rgba(0,0,0,0.35);
    animation: fadeUp 0.8s ease forwards;
}

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.login-header {
    text-align: center;
    margin-bottom: 30px;
}

.login-header img {
    width: 70px;
    margin-bottom: 10px;
}

.login-header h1 {
    font-size: 22px;
    color: #203a43;
    margin: 0;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    font-size: 14px;
    color: #333;
    margin-bottom: 6px;
    display: block;
}

.form-group input {
    width: 100%;
    padding: 12px 14px;
    border-radius: 10px;
    border: 1px solid #ccc;
    font-size: 15px;
    transition: 0.3s;
}

.form-group input:focus {
    outline: none;
    border-color: #2c5364;
    box-shadow: 0 0 0 3px rgba(44,83,100,0.15);
}

.password-wrapper {
    position: relative;
}

.password-wrapper i {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #777;
}

button {
    width: 100%;
    padding: 13px;
    border: none;
    border-radius: 12px;
    background: linear-gradient(135deg, #203a43, #2c5364);
    color: white;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

.forgot-password {
    text-align: center;
    margin-top: 15px;
}

.forgot-password a {
    color: #2c5364;
    text-decoration: none;
    font-size: 14px;
    transition: 0.3s;
}

.forgot-password a:hover {
    color: #203a43;
    text-decoration: underline;
}

.alert {
    margin-top: 18px;
    padding: 12px;
    border-radius: 10px;
    text-align: center;
    font-size: 14px;
}

.alert.error {
    background: #ffe5e5;
    color: #b00020;
}

.alert.success {
    background: #e5ffe5;
    color: #00b020;
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.6);
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.modal-content {
    background-color: #fff;
    margin: 10% auto;
    padding: 30px 40px;
    border-radius: 18px;
    width: 90%;
    max-width: 420px;
    box-shadow: 0 25px 50px rgba(0,0,0,0.35);
    animation: slideDown 0.4s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.modal-header h2 {
    color: #203a43;
    font-size: 20px;
    margin: 0;
}

.close {
    color: #aaa;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.close:hover {
    color: #000;
}

.modal-buttons {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.modal-buttons button {
    flex: 1;
}

.btn-secondary {
    background: linear-gradient(135deg, #6c757d, #5a6268);
}

.btn-secondary:hover {
    background: linear-gradient(135deg, #5a6268, #4e555b);
}

@media (max-width: 480px) {
    .login-card, .modal-content {
        padding: 25px;
    }
}
</style>
</head>

<body>

<div class="login-card">
    <div class="login-header">
        <img src="snit.png" alt="Logo">
        <h1>Connexion Utilisateur</h1>
    </div>

    <form method="POST">
        <div class="form-group">
            <label>Matricule</label>
            <input type="text" name="matricule" required>
        </div>

        <div class="form-group">
            <label>Mot de passe</label>
            <div class="password-wrapper">
                <input type="password" id="motdepasse" name="motdepasse" required>
                <i class="fa-solid fa-eye-slash" id="togglePassword"></i>
            </div>
        </div>

        <button type="submit" name="login">Se connecter</button>
    </form>

    <div class="forgot-password">
        <a href="#" id="openModal">Mot de passe oublié ?</a>
    </div>

    <?php if (!empty($message)) echo $message; ?>
</div>

<!-- Modal for Password Reset -->
<div id="resetModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Réinitialiser le mot de passe</h2>
            <span class="close">&times;</span>
        </div>
        
        <form method="POST">
            <div class="form-group">
                <label>Matricule</label>
                <input type="text" name="matricule_reset" required>
            </div>

            <div class="form-group">
                <label>Nouveau mot de passe</label>
                <div class="password-wrapper">
                    <input type="password" id="nouveau_mdp" name="nouveau_mdp" required>
                    <i class="fa-solid fa-eye-slash toggleNewPassword"></i>
                </div>
            </div>

            <div class="form-group">
                <label>Confirmer le mot de passe</label>
                <div class="password-wrapper">
                    <input type="password" id="confirmer_mdp" name="confirmer_mdp" required>
                    <i class="fa-solid fa-eye-slash toggleConfirmPassword"></i>
                </div>
            </div>

            <div class="modal-buttons">
                <button type="button" class="btn-secondary" id="closeModal">Annuler</button>
                <button type="submit" name="reset_password">Réinitialiser</button>
            </div>
        </form>
    </div>
</div>

<script>
// Toggle password visibility for login
document.getElementById("togglePassword").addEventListener("click", function () {
    const input = document.getElementById("motdepasse");
    this.classList.toggle("fa-eye");
    this.classList.toggle("fa-eye-slash");
    input.type = input.type === "password" ? "text" : "password";
});

// Modal functionality
const modal = document.getElementById("resetModal");
const openModalBtn = document.getElementById("openModal");
const closeModalBtn = document.getElementById("closeModal");
const closeSpan = document.querySelector(".close");

openModalBtn.addEventListener("click", function(e) {
    e.preventDefault();
    modal.style.display = "block";
});

closeModalBtn.addEventListener("click", function() {
    modal.style.display = "none";
});

closeSpan.addEventListener("click", function() {
    modal.style.display = "none";
});

window.addEventListener("click", function(event) {
    if (event.target === modal) {
        modal.style.display = "none";
    }
});

// Toggle password visibility for new password fields
document.querySelector(".toggleNewPassword").addEventListener("click", function() {
    const input = document.getElementById("nouveau_mdp");
    this.classList.toggle("fa-eye");
    this.classList.toggle("fa-eye-slash");
    input.type = input.type === "password" ? "text" : "password";
});

document.querySelector(".toggleConfirmPassword").addEventListener("click", function() {
    const input = document.getElementById("confirmer_mdp");
    this.classList.toggle("fa-eye");
    this.classList.toggle("fa-eye-slash");
    input.type = input.type === "password" ? "text" : "password";
});
</script>

</body>
</html>