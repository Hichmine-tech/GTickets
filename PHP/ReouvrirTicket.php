<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reopen_id'])) {
    $idTicket = $_POST['reopen_id'];

    // Modifier l'état du ticket en "Réouvert" 
    $stmt = $pdo->prepare("
        UPDATE Ticket 
        SET idEtat = (SELECT idEtat FROM Etat WHERE LibelléEtat = 'Réouvert')
        WHERE idTicket = ?
    ");
    $stmt->execute([$idTicket]);

    header("Location: VosTicketsResolus.php");
    exit();
}
?>
