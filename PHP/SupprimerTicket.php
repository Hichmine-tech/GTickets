<?php
include 'config.php';
// Gestion de la suppression
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    try {
        $sql = "DELETE FROM Ticket WHERE idTicket = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_POST['delete_id']]);
        header("Location: TousEtats.php?succes=delete");
        exit;
        if ($user['Role'] === 'administrateur') {
            header("Location: TousEtas.php?succes=delete"); // Redirige vers une page d'acceuil
            exit;
        } else {
            header("Location: VosTicketsTousEtats.php?succes=delete"); // Redirige vers une page d'acceuil
            exit;
        }
    } catch (PDOException $e) {
        die("Erreur SQL : " . $e->getMessage());
        header("Location: TousEtats.php?error=delete");
        exit;
    }
}
