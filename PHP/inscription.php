<?php
session_start();

// Connexion à la base de données
require 'config.php';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Récupérer les données du formulaire
  $nom = $_POST['nom'];
  $prenom = $_POST['prenom'];
  $email = $_POST['email'];
  $password = $_POST['motdepasse'] ?? null;
  $confirmPassword = $_POST['confirm_motdepasse'] ?? null;
  $telephone = $_POST['telephone'];
  $entiteAdministrative = $_POST['entiteAdministrative'];

  // Vérifier si l'email est déjà utilisé
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM utilisateur WHERE Email = :email");
  $stmt->execute(['email' => $email]);
  $emailExists = $stmt->fetchColumn();

  if ($emailExists) {
    header("Location: inscription.php?success=0&error=email_existe");
    exit;
  }

  // Vérifier si les mots de passe correspondent
  if ($password !== $confirmPassword) {
    header("Location: inscription.php?success=0&error=confirmPassword_error");
    exit;
  }

  // Hasher le mot de passe
  $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

  // Insérer l'utilisateur dans la base de données
  $stmt = $pdo->prepare("INSERT INTO utilisateur (Nom, Prénom, Email, Motdepasse,Telephone, EntitéAdministrative)
        VALUES (:nom, :prenom, :email, :motdepasse,:telephone, :entiteAdministrative)
    ");

  try {
    $stmt->execute([
      'nom' => $nom,
      'prenom' => $prenom,
      'email' => $email,
      'motdepasse' => $hashedPassword,
      'telephone' => $telephone,
      'entiteAdministrative' => $entiteAdministrative,
    ]);
    header("Location: connexion.php?success=1");
  } catch (Exception $e) {
    header("Location: inscription.php?success=0&error=insert_error");
  }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Créer un compte</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #60a0e9, #225e90);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 140vh;
      color: #495057;
    }

    .container {
      background-color: #ffffff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
      position: relative;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .container:hover {
      transform: scale(1.02);
      box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
    }

    .back-btn {
      position: absolute;
      top: 15px;
      right: 170px;
      background-color: transparent;
      border: none;
      font-size: 20px;
      cursor: pointer;
      color: #4a90e2;
    }

    .back-btn:hover {
      color: #0056b3;
    }

    h2 {

      text-align: center;
      margin-bottom: 20px;
      font-size: 20px;
      font-weight: bold;
      color: #495057;
      text-transform: uppercase;
      text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
      letter-spacing: 2px;

    }

    .input-group {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
      border: 1px solid #ced4da;
      border-radius: 5px;
      padding: 10px;
      transition: border-color 0.3s;
    }

    .input-group i {
      margin-right: 10px;
      color: #495057;
    }

    input {
      border: none;
      outline: none;
      width: 100%;
      padding: 10px;
      font-size: 14px;
      color: #495057;
    }

    .input-group input:focus {
      border: 1px solid #007bff;
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: #4a90e2;
      color: white;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .link {
      text-align: center;
      margin-top: 15px;
    }

    .link a {
      color: #007bff;
      text-decoration: none;
      font-size: 14px;
    }

    .link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<link rel="stylesheet" href="/CSS/MessageError.css">

<body>
  <div class="container">
    <button class="back-btn" onclick="window.location.href='connexion.php'">
      <i class="fas fa-arrow-left"></i>
    </button><br>
    <?php if (isset($_GET['success'])): ?>
      <?php if ($_GET['success'] == 0): ?>
        <?php
        $error = isset($_GET['error']) ? $_GET['error'] : null;
        switch ($error) {
          case 'confirmPassword_error':
            echo '<div class="message error">Les mots de passe ne correspondent pas.</div>';
            break;
          case 'email_existe':
            echo '<div class="message error">Cet email est déjà utilisé. Veuillez choisir un autre.</div>';
            break;
          default:
            echo '<div class="message error">Erreur lors de la création du compte. Veuillez réessayer.</div>';
        }
        ?>
      <?php endif; ?>
    <?php endif; ?>
    <form id="signup-form" action="inscription.php" method="POST">
      <h2>Créer un compte</h2>

      <div class="input-group">
        <i class="fas fa-user"></i>
        <input type="text" id="nom" name="nom" placeholder="Nom" required>
      </div>

      <div class="input-group">
        <i class="fas fa-user"></i>
        <input type="text" id="prenom" name="prenom" placeholder="Prénom" required>
      </div>

      <div class="input-group">
        <i class="fas fa-envelope"></i>
        <input type="email" id="email" name="email" placeholder="Email" required>
      </div>

      <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" id="motdepasse" name="motdepasse" placeholder="Mot de passe" required>
      </div>

      <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" id="confirm-motdepasse" name="confirm_motdepasse" placeholder="Confirmation mot de passe" required>
      </div>

      <div class="input-group">
        <i class="fas fa-phone"></i>
        <input type="tel" id="telephone" name="telephone" placeholder="Téléphone" required>
      </div>

      <div class="input-group">
        <i class="fas fa-building"></i>
        <input type="text" id="entiteAdministrative" name="entiteAdministrative" placeholder="Entité Administrative" required>
      </div>

      <button type="submit" id="submit-btn">Créer le compte</button>

    </form>
  </div>

</body>

</html>