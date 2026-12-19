<?php
include './config.php';
include 'IsLoggedOut.php';
include 'ItIsAdmin.php';

// Définir le nombre de tickets par page
$perPage = 8;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

try {
    // Compter le nombre total de tickets
    $sqlCount = "SELECT COUNT(*) as total FROM Ticket t
                 LEFT JOIN Etat e ON t.idEtat = e.idEtat
                 WHERE (t.idTechnicien = :idUser OR t.idDemandeur = :idUser) AND e.LibelléEtat = 'Résolu'";
    $stmtCount = $pdo->prepare($sqlCount);
    $stmtCount->execute([':idUser' => $_SESSION['idUtilisateur']]);
    $totalTickets = $stmtCount->fetch(PDO::FETCH_ASSOC)['total'];
    $totalPages = ceil($totalTickets / $perPage);

    $sql = "SELECT 
                t.idTicket, t.dateCreation, t.Priorité, 
                d.Nom AS DemandeurNom, d.Prénom AS DemandeurPrenom, 
                te.Nom AS TechnicienNom, te.Prénom AS TechnicienPrenom, 
                sc.LibelléSousCatégorie, c.LibelléCatégorie, 
                e.LibelléEtat
            FROM Ticket t
            LEFT JOIN Utilisateur d ON t.idDemandeur = d.idUtilisateur
            LEFT JOIN Utilisateur te ON t.idTechnicien = te.idUtilisateur
            LEFT JOIN SousCatégorie sc ON t.idSousCatégorie = sc.idSousCatégorie
            LEFT JOIN Catégorie c ON sc.idCatégorie = c.idCatégorie
            LEFT JOIN Etat e ON t.idEtat = e.idEtat
            WHERE (t.idTechnicien = :idUser OR t.idDemandeur = :idUser) AND LibelléEtat = 'Résolu'
            ORDER BY t.dateCreation DESC
            LIMIT :perPage OFFSET :offset";

    $stmt = $pdo->prepare($sql);
    $idUser = $_SESSION['idUtilisateur'];
    $stmt->bindParam(':idUser', $idUser, PDO::PARAM_INT);
    $stmt->bindParam(':perPage', $perPage, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur SQL : " . $e->getMessage());
}
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link rel="stylesheet" href="/CSS/TableauxTickets.css">
<link rel="stylesheet" href="/CSS/index.css">

<!-- Conteneur du header -->
<div id="header-container">
    <?php include './Header.php'; ?>
</div>
<div class="content">
    <!-- Conteneur de la barre latérale -->
    <div id="sidebar-container show">
        <?php include './SideBar.php'; ?>
    </div>

    <div id="icon-sidebar-container">
        <?php include './IconSidebar.php'; ?>
    </div>
    <!-- <link rel="stylesheet" href="/CSS/MainTable.css" /> -->
    <div class="container">
        <h2>Tickets Résolus</h2>
        <div class="search-container">
            <input type="text" class="search-bar" placeholder="Rechercher..." onkeyup="searchTickets()">
            <i class="fa-solid fa-magnifying-glass"></i>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Numéro</th>
                    <?php if ($_SESSION['Role'] === 'technicien'): ?>
                        <th>Demandeur</th>
                    <?php endif; ?>
                    <th>Catégorie</th>
                    <th>Sous-catégorie</th>
                    <th>Date de création</th>
                    <th>Priorité</th>
                    <th>État</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($tickets)) : ?>
                    <?php foreach ($tickets as $ticket) : ?>
                        <?php
                        $etat = $ticket['LibelléEtat'];
                        $couleur = "";
                        $icon = "";
                        if ($etat == "En attente") {
                            $icon = "fa-clock";
                            $couleur = " #3498db";
                        } elseif ($etat == "En cours") {
                            $icon = "fa-hourglass-half";
                            $couleur = "orange";
                        } elseif ($etat == "Résolu") {
                            $icon = "fa-check-circle";
                            $couleur = "green";
                        }
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($ticket['idTicket']) ?></td>
                            <?php if ($_SESSION['Role'] === 'technicien'): ?>
                                <td><?= htmlspecialchars($ticket['DemandeurNom'] . ' ' . $ticket['DemandeurPrenom']) ?></td>
                            <?php endif; ?>
                            <td><?= htmlspecialchars($ticket['LibelléCatégorie']) ?></td>
                            <td><?= htmlspecialchars($ticket['LibelléSousCatégorie']) ?></td>
                            <td><?= htmlspecialchars($ticket['dateCreation']) ?></td>
                            <td><?= htmlspecialchars($ticket['Priorité']) ?></td>
                            <td style="color: <?= $couleur ?>; font-weight: bold;">
                                <i class="fas <?= $icon ?>"></i>
                                <?= htmlspecialchars($etat) ?>

                            </td>
                            <td>
                                <?php if ($_SESSION['Role'] === 'demandeur'): ?>
                                    <button type="button" class="view" onclick="window.location.href='SolutionUser.php?idTicket=<?= $ticket['idTicket'] ?>'"><i class="fas fa-eye"></i></button>
                                <?php endif; ?>
                                <button type="button" class="edit" onclick="window.location.href='ModifierTicket.php?id=<?= $ticket['idTicket'] ?>'"><i class="fas fa-edit"></i></button>
                                <?php if ($_SESSION['Role'] === 'demandeur'): ?>
                                    <form method="post" action="FermerTicket.php" style="display:inline;">
                                        <input type="hidden" name="close_id" value="<?= $ticket['idTicket'] ?>">
                                        <button type="submit" name="close" class="close" onclick="return confirm('Confirmer la fermeture ?')"><i class="fa-solid fa-lock"></i></button>
                                    </form>
                                <?php endif; ?>
                                
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="10" style="text-align: center">Aucun ticket disponible</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <!-- Pagination -->
        <div class="pagination">
            <?php if ($page > 1) : ?>
                <a href="?page=<?= $page - 1 ?>" class="prev"><i class="fas fa-chevron-left"></i></a>
            <?php endif; ?>

            <span>Page <?= $page ?> sur <?= $totalPages ?></span>

            <?php if ($page < $totalPages) : ?>
                <a href="?page=<?= $page + 1 ?>" class="next"><i class="fas fa-chevron-right"></i></a>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="/JS/DropDown.js" defer></script>
<script src="/JS/SearchBar.js" defer></script>