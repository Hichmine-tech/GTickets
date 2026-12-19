<?php

// Connexion à la base de données
require 'config.php';
include 'IsLoggedOut.php';
include 'IsNotAdmin.php';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $password = $_POST['motdepasse'];
    $confirmPassword = $_POST['confirm_motdepasse'];
    $telephone = $_POST['telephone'];
    $entiteAdministrative = $_POST['division'];
    $role = $_POST['profil'];

    // Vérifier si les mots de passe correspondent
    if ($password !== $confirmPassword) {
        header("Location: AjouterDivision.php?success=0&error=confirmPassword_error");
        exit;
    }

    // Vérifier si l'email est déjà utilisé
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM Utilisateur WHERE Email = :email");
    $stmt->execute(['email' => $email]);
    $emailExists = $stmt->fetchColumn();

    if ($emailExists) {
        header("Location: AjouterDivision.php?success=0&error=email_existe");
        exit;
    }

    // Hasher le mot de passe
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Insérer l'utilisateur dans la base de données
    $stmt = $pdo->prepare("INSERT INTO Utilisateur (Nom, Prénom, Email, Motdepasse,Telephone, EntitéAdministrative, Role)
        VALUES (:nom, :prenom, :email, :motdepasse,:telephone, :entiteAdministrative, :role)
    ");

    try {
        $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'motdepasse' => $hashedPassword,
            'telephone' => $telephone,
            'entiteAdministrative' => $entiteAdministrative,
            'role' => $role
        ]);
        header("Location: Division.php?success=1");
    } catch (Exception $e) {
        header("Location: AjouterDivision.php?success=0&error=insert_error");
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un utilisateur</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        h2 {
            text-align: center;
            color: #007bff;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            font-size: 14px;
            display: block;
            margin-bottom: 5px;
        }

        .container input,
        select {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        .container button {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        .submit-btn {
            background-color: #28a745;
            color: white;
        }

        .cancel-btn {
            background-color: #dc3545;
            color: white;
            margin-top: 10px;
        }

        .back {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<link rel="stylesheet" href="/CSS/index.css">
<link rel="stylesheet" href="/CSS/MessageError.css">

<body>
    <!-- Conteneur du header -->
    <div id="header-container">
        <?php include './header.php'; ?>
    </div>
    <div class="content">
        <!-- Conteneur de la barre latérale -->
        <div id="sidebar-container show">
            <?php include './sidebar.php'; ?>
        </div>
        <div id="icon-sidebar-container">
            <?php include './iconSidebar.php'; ?>
        </div>

        <div class="container">
            <a href="Division.php" class="back">⬅</a>
            <?php if (isset($_GET['success'])): ?>
                <?php if ($_GET['success'] == 1): ?>
                    <div class="message success">Compte créé avec succès.</div>
                <?php elseif ($_GET['success'] == 0): ?>
                    <?php
                    $error = isset($_GET['error']) ? $_GET['error'] : null;
                    switch ($error) {
                        case 'confirmPassword_error':
                            echo '<div class="message error">Erreur : Les mots de passe ne correspondent pas.</div>';
                            break;
                        case 'email_existe':
                            echo '<div class="message error">Erreur : Cet email est déjà utilisé. Veuillez choisir un autre.</div>';
                            break;
                        default:
                            echo '<div class="message error">Erreur lors de la création du compte. Veuillez réessayer.</div>';
                    }
                    ?>
                <?php endif; ?>
            <?php endif; ?>
            <h2><i class="fas fa-user-plus"></i> Ajouter une Entité Administrative </h2>
            <form id="user-form" action="AjouterDivision.php" method="POST">
                <div class="form-group">
                    <label>Division :</label>
                    <input type="text" id="division" name="division" required>
                </div>
                <div class="form-group">
                    <label>Nom :</label>
                    <input type="text" id="nom" name="nom" required>
                </div>
                <div class="form-group">
                    <label>Prénom :</label>
                    <input type="text" id="prenom" name="prenom" required>
                </div>
                <div class="form-group">
                    <label>Mot de passe :</label>
                    <input type="password" id="motdepasse" name="motdepasse" required>
                </div>
                <div class="form-group">
                    <label>Confirmer le mot de passe :</label>
                    <input type="password" id="confirm-motdepasse" name="confirm_motdepasse" required>
                </div>
                <div class="form-group">
                    <label>Email :</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Téléphone :</label>
                    <input type="tel" id="telephone" name="telephone" required>
                </div>
                <div class="form-group">
                    <label>Profil :</label>
                    <input type="text" value="Demandeur" name="profil" readonly>
                </div>
                <button type="submit" class="submit-btn">Créer</button>
            </form>
            <button class="cancel-btn" onclick="window.location.href='Division.php'">Annuler</button>
        </div>
    </div>
    <script src="/JS/DropDown.js" defer></script>
</body>

</html>