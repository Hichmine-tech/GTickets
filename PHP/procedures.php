<?php
include './config.php';
include 'IsLoggedOut.php';
include 'ItIsUser.php';

$perPage = 8;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

try {
    // Compter le nombre total de Solution
    $sqlCount = "SELECT COUNT(*) as total FROM Solution";
    $stmtCount = $pdo->query($sqlCount);
    $totalTickets = $stmtCount->fetch(PDO::FETCH_ASSOC)['total'];
    $totalPages = ceil($totalTickets / $perPage);

    $sql = "SELECT 
                s.idSolution, t.Description, 
                sc.LibelléSousCatégorie, c.LibelléCatégorie
            FROM Solution s
            INNER JOIN Ticket t ON s.idTicket = t.idTicket
            LEFT JOIN SousCatégorie sc ON t.idSousCatégorie = sc.idSousCatégorie
            LEFT JOIN Catégorie c ON sc.idCatégorie = c.idCatégorie
            ORDER BY s.idSolution DESC
            LIMIT :perPage OFFSET :offset";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':perPage', $perPage, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $solutions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur SQL : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des procédures</title>
    <link rel="stylesheet" href="/CSS/index.css">
    <link rel="stylesheet" href="/CSS/TableauxTickets.css">
    <style>
        #back {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            padding: 20px 10px;
        }
    </style>
</head>

<body>
    <div id="header-container">
        <?php include './header.php'; ?>
    </div>
    <div class="content">
        <div id="sidebar-container show">
            <?php include './sidebar.php'; ?>
        </div>
        <div id="icon-sidebar-container">
            <?php include './iconSidebar.php'; ?>
        </div>
        <div class="container">

            <h2>
                <i class="fa fa-book icon"></i> Liste des procédures
                <!-- <span class="text-muted">» Nombre :</span> -->
            </h2>
            <div class="search-container">
                <input type="text" class="search-bar" placeholder="Rechercher..." onkeyup="searchTickets()">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <table class="table table-bordered mt-3">
                <thead>
                    <tr>
                        <th><i class="fa fa-tag icon"></i> ID Solution</th>
                        <th><i class="fa fa-folder icon"></i> Catégorie</th>
                        <th><i class="fa fa-sitemap icon"></i> Sous-catégorie</th>
                        <th><i class="fa fa-file-alt icon"></i> Description</th>
                        <th><i class="fa fa-play icon"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($solutions)) : ?>
                        <?php foreach ($solutions as $solution) : ?>
                            <tr>
                                <td><?= htmlspecialchars($solution['idSolution']) ?></td>
                                <td><?= htmlspecialchars($solution['LibelléCatégorie']) ?></td>
                                <td><?= htmlspecialchars($solution['LibelléSousCatégorie']) ?></td>
                                <td><?= htmlspecialchars($solution['Description']) ?></td>
                                <td>
                                    <button onclick="window.location.href='Resolution.php?idSolution=<?= $solution['idSolution'] ?>'">
                                        <i class="fa-solid fa-screwdriver-wrench"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="5" style="text-align: center">Aucune solution disponible</td>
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
</body>

</html>