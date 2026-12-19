<?php
include 'config.php';
include 'IsLoggedOut.php';

// Vérifier si des tickets réouverts existent pour l'utilisateur
$userId = htmlspecialchars($_SESSION['idUtilisateur']); // Utilisateur connecté
$role = htmlspecialchars($_SESSION['Role']);
$hasReopenedTickets = false;
$hasAllReopenedTickets = false;

if ($role != 'administrateur') {
    $query = "SELECT COUNT(*) AS count FROM Ticket WHERE idEtat = (SELECT idEtat FROM Etat WHERE LibelléEtat = 'Réouvert') AND (idTechnicien = :idUser OR idDemandeur = :idUser)";
    $stmt = $pdo->prepare($query);
    $stmt->execute([':idUser' => $userId]);
    $result = $stmt->fetch();
    $hasReopenedTickets = $result['count'] > 0;
} else {
    $query = "SELECT COUNT(*) AS count FROM Ticket WHERE idEtat = (SELECT idEtat FROM Etat WHERE LibelléEtat = 'Réouvert')";
    $stmt = $pdo->query($query);
    $result = $stmt->fetch();
    $hasAllReopenedTickets = $result['count'] > 0;
}
?>
<link rel="stylesheet" href="/CSS/SideBar.css">
<div class="sidebar show" id="sidebar-container">
    <a href="./AjouterTicket.php">
        <button type="button" class="new-ticket-btn"> + Nouveau ticket</button>
    </a>
    <ul>
        <?php if (htmlspecialchars($_SESSION['Role']) != 'administrateur'): ?>
            <li class="has-dropdown">
                <a href="#">Vos Tickets <i class="fas fa-chevron-down"></i></a>
                <ul class="dropdown">
                    <li><a href="VosTicketsTousEtats.php" id="vosTickets">Tous les états</a></li>
                    <li><a href="VosTicketsEnAttentes.php">En Attents</a></li>
                    <li><a href="VosTicketsEnCours.php">En cours</a></li>
                    <li><a href="VosTicketsResolus.php">Résolus</a></li>
                    <li><a href="VosTicketsFermés.php">Fermés</a></li>
                    <?php if ($hasReopenedTickets): ?>
                        <li><a href="VosTicketsReouverts.php">Réouverts <i class="fas fa-exclamation-circle" style="color: red;"></i></a></li>
                    <?php endif; ?>
                </ul>
            </li>
        <?php endif; ?>
        <?php if (htmlspecialchars($_SESSION['Role']) == 'administrateur'): ?>
            <li class="has-dropdown">
                <a href="#">Tous les Tickets <i class="fas fa-chevron-down"></i></a>
                <ul class="dropdown">
                    <li><a href="./TousEtats.php" id="tousTickets">Tous les états</a></li>
                    <li><a href="EnAttentes.php">En Attents</a></li>
                    <li><a href="EnCours.php">En cours</a></li>
                    <li><a href="Resolus.php">Résolus</a></li>
                    <li><a href="Fermés.php">Fermés</a></li>
                    <?php if ($hasAllReopenedTickets): ?>
                        <li><a href="Reouverts.php">Réouverts <i class="fas fa-exclamation-circle" style="color: red;"></i></a></li>
                    <?php endif; ?>
                </ul>
            </li>
            <li class="has-dropdown">
                <a href="#">Administration<i class="fas fa-chevron-down"></i></a>
                <ul class="dropdown">
                    <li><a href="./Division.php">Entité Administrative</a></li>
                    <li><a href="./Tech.php">Technicien</a></li>
                    <li><a href="./AjouterCategorie.php">Liste des Catégories</a></li>
                    <li><a href="./AjouterSousCategorie.php">Liste des sous Catégories</a></li>
                </ul>
            </li>
        <?php endif; ?>
        <?php if (htmlspecialchars($_SESSION['Role']) != 'demandeur'): ?>
            <li>
                <a href="procedures.php"> Procédure</a>
            </li>
        <?php endif; ?>
        <?php if (htmlspecialchars($_SESSION['Role']) == 'administrateur'): ?>
            <li>
                <a href="Statistiques.php"> Statistiques </a>
            </li>
        <?php endif; ?>
    </ul>
</div>
<!-- <script src="/JS/SearchBar.js" defer></script> -->