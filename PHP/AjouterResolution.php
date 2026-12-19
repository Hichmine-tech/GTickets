<?php
include 'config.php';
include 'IsLoggedOut.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['idTicket'])) {
    if (empty($_POST['editor'])) {
        die("Erreur : description manquante.");
    }

    $ticketId = $_POST['idTicket'];
    $description = $_POST['editor'];

    // Gestion du fichier joint
    $filePath = null;
    if (isset($_FILES['fichierResolution']) && $_FILES['fichierResolution']['error'] === UPLOAD_ERR_OK) {
        $filePath = 'uploads/' . basename($_FILES['fichierResolution']['name']);
        move_uploaded_file($_FILES['fichierResolution']['tmp_name'], $filePath);
    }

    // Insertion de la solution
    $query = "INSERT INTO Solution (Description, FichierJoint, idTicket) VALUES (:description, :fichier, :ticketId)";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':description', $description, PDO::PARAM_STR);
    $stmt->bindParam(':fichier', $filePath, PDO::PARAM_STR);
    $stmt->bindParam(':ticketId', $ticketId, PDO::PARAM_INT);

    if ($stmt->execute()) {
        // Mise à jour du ticket à 'Résolu'
        $updateQuery = "UPDATE Ticket SET idEtat = (SELECT idEtat FROM Etat WHERE LibelléEtat = 'Résolu') WHERE idTicket = :ticketId";
        $stmtUpdate = $pdo->prepare($updateQuery);
        $stmtUpdate->bindParam(':ticketId', $ticketId, PDO::PARAM_INT);
        $stmtUpdate->execute();

        header("Location: ModifierTicket.php?id=$ticketId&success=1");
        exit();
    } else {
        echo "Erreur lors de l'ajout de la solution.";
    }
} else {
    echo "Requête invalide.";
}
