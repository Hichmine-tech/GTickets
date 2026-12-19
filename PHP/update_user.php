<?php

require 'config.php';
include 'IsLoggedOut.php';

if (!isset($_SESSION['idUtilisateur'])) {
    die("Accès interdit.");
}

$id = $_SESSION['idUtilisateur'];
$prenom = trim($_POST['prenom']);
$nom = trim($_POST['nom']);
$email = trim($_POST['email']);
$telephone = trim($_POST['telephone']);
$entite = trim($_POST['entite']);
$password = trim($_POST['password']);

// Vérification que les champs obligatoires ne sont pas vides
if (empty($prenom) || empty($nom) || empty($email) || empty($telephone) || empty($entite)) {
    header("Location: Profil.php?error=emptyError");
    exit();
}

try {
    // Si un mot de passe a été fourni, on le met à jour après hachage
    if (!empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE Utilisateur SET Prénom = :prenom, Nom = :nom, Email = :email, Telephone = :telephone, EntitéAdministrative = :entite, MotDePasse = :password WHERE idUtilisateur = :id");
        $stmt->execute([
            'prenom' => $prenom,
            'nom' => $nom,
            'email' => $email,
            'telephone' => $telephone,
            'entite' => $entite,
            'password' => $hashedPassword,
            'id' => $id
        ]);
    } else {
        // Mise à jour sans modifier le mot de passe
        $stmt = $pdo->prepare("UPDATE Utilisateur SET Prénom = :prenom, Nom = :nom, Email = :email, Telephone = :telephone, EntitéAdministrative = :entite WHERE idUtilisateur = :id");
        $stmt->execute([
            'prenom' => $prenom,
            'nom' => $nom,
            'email' => $email,
            'telephone' => $telephone,
            'entite' => $entite,
            'id' => $id
        ]);
    }

    // Redirection avec message de succès
    header("Location: Profil.php?success=1");
    exit();
} catch (PDOException $e) {
    header("Location: Profil.php?error=updateError");
    exit();
}
