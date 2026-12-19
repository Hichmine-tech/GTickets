<?php

session_start();
require 'config.php';

// Vérification des données du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['motdepasse'];

    // Requête pour vérifier les informations de l'utilisateur
    $stmt = $pdo->prepare("SELECT * FROM Utilisateur WHERE Email = :email");
    // $stmt->bindParam(':email', $email);
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        if (password_verify($password, $user['Motdepasse'])) {
            $_SESSION['idUtilisateur'] = $user['idUtilisateur'];
            $_SESSION['Nom'] = $user['Nom'];
            $_SESSION['Prénom'] = $user['Prénom'];
            $_SESSION['Role'] = $user['Role'];
            if ($user['Role'] === 'administrateur') {
                header("Location: Statistiques.php"); // Redirige vers une page d'acceuil
                exit;
            } else {
                header("Location: VosTicketsTousEtats.php"); // Redirige vers une page d'acceuil
                exit;
            }
        } else {
            header("Location: connexion.php?error=mot_de_passe_incorrect");
            // echo "Mot de passe incorrect.";
        }
    } else {
        header("Location: connexion.php?error=email_incorrect");
        // echo "Aucun utilisateur trouvé avec cet email.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Gestion des Tickets</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #60a0e9, #225e90);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-card {
            background: #fff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
            width: 300px;
            /* Définir la largeur */
            height: 350px;
            text-align: center;
        }

        .login-card h2 {
            margin-bottom: 20px;
            color: #145388;
            font-weight: bold;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
            position: relative;
        }

        .form-group i {
            position: absolute;
            top: 50%;
            left: 10px;
            transform: translateY(-50%);
            color: #4a90e2;
        }

        .form-group input {
            width: 85%;
            padding: 12px 12px 12px 40px;
            border: 1px solid #ccc;
            border-radius: 10px;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            border-color: #4a90e2;
            box-shadow: 0 0 8px rgba(74, 144, 226, 0.6);
        }

        .btn-login {
            width: 100%;
            padding: 16px;
            background: #4a90e2;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s ease;
        }

        .btn-login:hover {
            background: #357abd;
        }

        .error {
            color: red;
            margin-bottom: 15px;
        }

        .create-account {
            margin-top: 15px;
        }

        .create-account a {
            color: #4a90e2;
            font-size: 14px;
            text-decoration: none;
        }

        .create-account a:hover {
            text-decoration: underline;
        }
    </style>
    <link rel="stylesheet" href="/CSS/MessageError.css">
</head>

<body>
    <div class="login-card">
        
        <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
            <div class="message success">Compte créé avec succès. Veuillez vous se connecter</div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <?php if ($_GET['error'] == 'mot_de_passe_incorrect'): ?>
                <div class="message error"> Mot de passe incorrect.</div>
            <?php else: ?>
                <div class="message error"> Aucun utilisateur trouvé avec cet email.</div>
            <?php endif; ?>
        <?php endif; ?>
        <h2>Connexion</h2>

        <form action="connexion.php" method="POST">
            <div class="form-group">
                <i class="fas fa-envelope"></i>
                <input type="email" id="email" name="email" placeholder="E-mail" required>
            </div>
            <div class="form-group">
                <i class="fas fa-lock"></i>
                <input type="password" id="motdepasse" name="motdepasse" placeholder="Mot de passe" required>
            </div>
            <button type="submit" class="btn-login">Se connecter</button>
        </form>

        <!-- Lien vers la page de création de compte -->
        <div class="create-account">
            <p>Vous n'avez pas de compte ? <a href="inscription.php">Créer un compte</a></p>
        </div>
    </div>
</body>

</html>