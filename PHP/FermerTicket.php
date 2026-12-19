<?php
include './config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['close_id'])) {
    $ticketId = (int) $_POST['close_id'];
    
    try {
        // Mettre à jour l'état du ticket à "Fermé"
        $sqlUpdate = "UPDATE Ticket SET idEtat = (SELECT idEtat FROM Etat WHERE LibelléEtat = 'Fermé') WHERE idTicket = :ticketId";
        $stmtUpdate = $pdo->prepare($sqlUpdate);
        $stmtUpdate->execute([':ticketId' => $ticketId]);

        // Redirection avec message de succès
        header("Location: VosTicketsFermés.php?message=Ticket fermé avec succès");
        exit();
    } catch (PDOException $e) {
        die("Erreur SQL : " . $e->getMessage());
    }
} else {
    die("Requête invalide");
}
