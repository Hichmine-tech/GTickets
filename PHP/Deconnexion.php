<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
session_destroy(); // Détruire la session
header('Location: connexion.php'); // Rediriger vers la page de connexion
exit();
