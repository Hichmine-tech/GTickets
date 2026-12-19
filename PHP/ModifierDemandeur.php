<?php
include 'IsLoggedOut.php';
include 'IsNotAdmin.php';

// Connexion à la base de données
require 'config.php';
// Récupérer les données depuis l'URL (s'ils existent)
if (isset($_GET['id'])) {
    $_SESSION['id'] = $_GET['id'];
}
$id = $_SESSION['id'];
$stmtTech = $pdo->prepare("SELECT * FROM Utilisateur WHERE idUtilisateur = ?");
$stmtTech->execute([$id]);
$tech = $stmtTech->fetch(PDO::FETCH_ASSOC);

$nom = $tech['Nom'] ?? '';
$prenom = $tech['Prénom'] ?? '';
$telephone = $tech['Telephone'] ?? '';
$entiteAdministrative = $tech['EntitéAdministrative'] ?? '';

$message = '';
// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    $id = $_POST['identifiant'];
    $NvNom = $_POST['nom'];
    $NvPrenom = $_POST['prenom'];
    $NvPassword = $_POST['motdepasse'];
    $confirmNvPassword = $_POST['confirm_motdepasse'];
    $NvTelephone = $_POST['telephone'];
    $NvEntiteAdministrative = $_POST['division'];

    // Vérifier si les mots de passe correspondent
    if ($NvPassword !== $confirmNvPassword) {
        $message = '<div class="message error">Erreur : Les mots de passe ne correspondent pas.</div>';
    } else {
        try {
            // Hasher le mot de passe si non vide
            if (!empty($NvPassword)) {
                $hashedPassword = password_hash($NvPassword, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare("UPDATE Utilisateur SET Nom = ?, Prénom = ?, Motdepasse = ?, Telephone = ?, EntitéAdministrative = ? WHERE idUtilisateur = ?");
                $params = [$NvNom, $NvPrenom, $hashedPassword, $NvTelephone, $NvEntiteAdministrative, $id];
                $stmt->execute($params);
            } else {
                $stmt = $pdo->prepare("UPDATE Utilisateur SET Nom = ?, Prénom = ?, Telephone = ?, EntitéAdministrative = ? WHERE idUtilisateur = ?");
                $params = [$NvNom, $NvPrenom, $NvTelephone, $NvEntiteAdministrative, $id];
                $stmt->execute($params);
            }

            // Rediriger après la modification
            header("Location: Division.php?success=1");
            exit();
        } catch (Exception $e) {
            $message = '<div class="message error">Erreur lors de modification. Veuillez réessayer.</div>';
            error_log("Erreur SQL : " . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>modifier un demandeur</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        h2 {
            text-align: center;
            color: #007BFF;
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
            width: 99%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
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
            <?= $message ?>
            <h2><i class="fas fa-user-plus"></i> Modifier un division</h2>
            <form id="user-form" action="ModifierDemandeur.php" method="POST">
                <div class="form-group">
                    <label>Identifiant :</label>
                    <input type="text" name="identifiant" value="<?= htmlspecialchars($id) ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Nom :</label>
                    <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" required>
                </div>
                <div class="form-group">
                    <label>Prénom :</label>
                    <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom) ?>" required>
                </div>
                <div class="form-group">
                    <label>Mot de passe :</label>
                    <input type="password" id="motdepasse" name="motdepasse">
                </div>
                <div class="form-group">
                    <label>Confirmer le mot de passe :</label>
                    <input type="password" id="confirm-motdepasse" name="confirm_motdepasse">
                </div>
                <div class="form-group">
                    <label>Téléphone :</label>
                    <input type="tel" id="telephone" name="telephone" value="<?= htmlspecialchars($telephone) ?>" required>
                </div>
                <div class="form-group">
                    <label>Division :</label>
                    <input type="text" id="division" name="division" value="<?= htmlspecialchars($entiteAdministrative) ?>" required>
                </div>

                <div class="form-group">
                    <label>Profil :</label>
                    <input type="text" value="technicien" name="profil" readonly>
                </div>
                <button type="submit" class="submit-btn">Modifier</button>
            </form>
            <button class="cancel-btn" onclick="window.location.href='Division.php'">Annuler</button>
        </div>
    </div>
    <script src="/JS/DropDown.js" defer></script>
</body>

</html>