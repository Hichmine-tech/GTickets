<?php
include './config.php';
include 'IsLoggedOut.php';
include 'IsNotAdmin.php';

// Définir le nombre de tickets par page
$perPage = 8;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

try {
    // Compter le nombre total de tickets
    $sqlCount = "SELECT COUNT(*) as total FROM Ticket t
                 LEFT JOIN Etat e ON t.idEtat = e.idEtat
                 WHERE e.LibelléEtat = 'En attente'";
    $stmtCount = $pdo->query($sqlCount);
    $totalTickets = $stmtCount->fetch(PDO::FETCH_ASSOC)['total'];
    $totalPages = ceil($totalTickets / $perPage);

    // Récupération des tickets avec pagination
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
            WHERE LibelléEtat = 'En attente'
            ORDER BY t.dateCreation DESC
            LIMIT :perPage OFFSET :offset";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':perPage', $perPage, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
    // Récupération des techniciens
    $sqlTechs = "SELECT idUtilisateur, Nom, Prénom FROM Utilisateur WHERE Role = 'Technicien'";
    $stmtTechs = $pdo->prepare($sqlTechs);
    $stmtTechs->execute();
    $techniciens = $stmtTechs->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur SQL : " . $e->getMessage());
}
// Traitement du formulaire d'assignation
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["idTicket"], $_POST["idTechnicien"])) {
    $idTicket = $_POST["idTicket"];
    $idTechnicien = $_POST["idTechnicien"];

    try {
        $sql = "UPDATE Ticket SET idTechnicien = :idTechnicien WHERE idTicket = :idTicket";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":idTechnicien", $idTechnicien, PDO::PARAM_INT);
        $stmt->bindParam(":idTicket", $idTicket, PDO::PARAM_INT);
        $stmt->execute();
        header("Location: EnAttentes.php"); // Recharge la page après modification
        exit;
    } catch (PDOException $e) {
        die("Erreur SQL : " . $e->getMessage());
    }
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
        <h2>Tickets en attentes</h2>
        <div class="search-container">
            <input type="text" class="search-bar" placeholder="Rechercher..." onkeyup="searchTickets()">
            <i class="fa-solid fa-magnifying-glass"></i>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Numéro</th>
                    <th>Technicien</th>
                    <th>Demandeur</th>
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
                        <tr>
                            <td><?= htmlspecialchars($ticket['idTicket']) ?></td>
                            <td>
                                <span id="technicien-<?= $ticket['idTicket'] ?>">
                                    <?php if (!empty($ticket['TechnicienNom'])) : ?>
                                        <?= htmlspecialchars($ticket['TechnicienNom'] . ' ' . $ticket['TechnicienPrenom']) ?>
                                    <?php else : ?>
                                        Non assigné
                                    <?php endif; ?>
                                </span>
                                <!-- Input caché pour assigner -->
                                <form method="post" id="assign-form-<?= $ticket['idTicket'] ?>" class="hidden">
                                    <input type="hidden" name="idTicket" value="<?= $ticket['idTicket'] ?>">
                                    <select name="idTechnicien" onchange="document.getElementById('assign-form-<?= $ticket['idTicket'] ?>').submit()">
                                        <option value="">Sélectionner un technicien</option>
                                        <?php foreach ($techniciens as $tech) : ?>
                                            <option value="<?= $tech['idUtilisateur'] ?>">
                                                <?= htmlspecialchars($tech['Nom'] . ' ' . $tech['Prénom']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </form>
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
                            </td>
                            <td><?= htmlspecialchars($ticket['DemandeurNom'] . ' ' . $ticket['DemandeurPrenom']) ?></td>
                            <td><?= htmlspecialchars($ticket['LibelléCatégorie']) ?></td>
                            <td><?= htmlspecialchars($ticket['LibelléSousCatégorie']) ?></td>
                            <td><?= htmlspecialchars($ticket['dateCreation']) ?></td>
                            <td><?= htmlspecialchars($ticket['Priorité']) ?></td>
                            <td style="color: <?= $couleur ?>; font-weight: bold;">
                                <i class="fas <?= $icon ?>"></i>
                                <?= htmlspecialchars($etat) ?>

                            </td>
                            <td>
                                <button type="button" class="assign" onclick="showTechnicianDropdown(<?= $ticket['idTicket'] ?>)"><i class="fas fa-user-plus"></i></button>
                                <button type="button" class="edit" onclick="window.location.href='ModifierTicket.php?id=<?= $ticket['idTicket'] ?>'"><i class="fas fa-edit"></i></button>
                                <form method="post" action="SupprimerTicket.php" style="display:inline;">
                                    <input type="hidden" name="delete_id" value="<?= $ticket['idTicket'] ?>">
                                    <button type="submit" name="delete" class="delete" onclick="return confirm('Confirmer la suppression ?')"><i class="fa fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="9" style="text-align: center">Aucun ticket disponible</td>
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
<script>
    function showTechnicianDropdown(ticketId) {
        document.getElementById("technicien-" + ticketId).classList.toggle("hidden");
        document.getElementById('assign-form-' + ticketId).classList.remove('hidden');
    }
</script>
<script src="/JS/DropDown.js" defer></script>
<script src="/JS/SearchBar.js" defer></script>