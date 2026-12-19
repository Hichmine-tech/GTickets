<?php
require 'config.php';
include 'IsLoggedOut.php';
include 'IsNotAdmin.php';

// Ajout d'une sous-catégorie
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add"])) {
    $categorie = $_POST["categorie"] ?? null;
    $sousCategorie = $_POST["sousCategorie"] ?? null;

    if ($categorie && $sousCategorie) {
        $stmt = $pdo->prepare("INSERT INTO SousCatégorie (LibelléSousCatégorie, idCatégorie) VALUES (?, ?)");
        $stmt->execute([$sousCategorie, $categorie]);
        header("Location: AjouterSousCategorie.php?message=Sous-catégorie ajoutée avec succès");
        exit();
    }
}

// Modification d'une sous-catégorie
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["edit"])) {
    $idSousCategorie = $_POST["idSousCategorie"] ?? null;
    $nouveauNom = $_POST["libelle"] ?? null;

    if ($idSousCategorie && $nouveauNom) {
        $stmt = $pdo->prepare("UPDATE SousCatégorie SET LibelléSousCatégorie = ? WHERE idSousCatégorie = ?");
        $stmt->execute([$nouveauNom, $idSousCategorie]);
        header("Location: AjouterSousCategorie.php?message=Sous-catégorie mise à jour");
        exit();
    }
}

// Suppression d'une sous-catégorie
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete"])) {
    $idSousCategorie = $_POST["idSousCategorie"] ?? null;

    if ($idSousCategorie) {
        $stmt = $pdo->prepare("DELETE FROM SousCatégorie WHERE idSousCatégorie = ?");
        $stmt->execute([$idSousCategorie]);
        header("Location: AjouterSousCategorie.php?message=Sous-catégorie supprimée");
        exit();
    }
}
// Définir le nombre de sous-catégories par page
$perPage = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

// Compter le nombre total de sous-catégories
$sqlCount = "SELECT COUNT(*) as total FROM SousCatégorie";
$stmtCount = $pdo->query($sqlCount);
$totalTickets = $stmtCount->fetch(PDO::FETCH_ASSOC)['total'];
$totalPages = ceil($totalTickets / $perPage);

// Récupération des catégories et sous-catégories
$categories = $pdo->query("SELECT * FROM Catégorie")->fetchAll(PDO::FETCH_ASSOC);
$stmt = $pdo->prepare("SELECT s.idSousCatégorie, s.LibelléSousCatégorie, c.LibelléCatégorie 
                                FROM SousCatégorie s 
                                INNER JOIN Catégorie c ON s.idCatégorie = c.idCatégorie
                                ORDER BY idSousCatégorie DESC
                                LIMIT :perPage OFFSET :offset");
$stmt->bindParam(':perPage', $perPage, PDO::PARAM_INT);
$stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$sousCategories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Catégories</title>
    <style>
        .add-container {
            display: flex;
            justify-content: end;
            gap: 15px;
            margin-bottom: 20px;
        }

        .input-field,
        select {
            padding: 10px;
            width: 100%;
            max-width: 230px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        .submit-btn {
            background-color: #218838;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        .submit-btn:hover {
            background-color: #2ecc71;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #ecf0f1;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .edit-btn,
        .delete-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .edit-btn {
            background-color: #f39c12;
            color: white;
            margin-right: 5px;
            transition: background-color 0.3s ease;
        }

        .edit-btn:hover {
            background-color: #f1c40f;
        }

        .delete-btn {
            background-color: #e74c3c;
            color: white;
            transition: background-color 0.3s ease;
        }

        .delete-btn:hover {
            background-color: #c0392b;
        }

        .no-data {
            text-align: center;
            color: #999;
            font-size: 18px;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/CSS/index.css">
</head>

<body>
    <!-- Conteneur du header -->
    <div id="header-container">
        <?php include './header.php'; ?>
    </div>
    <div class="content">
        <!-- Conteneur de la barre latérale -->
        <div id="sidebar-container show">
            <?php include './sidebar.php'; ?>
        </div>
        <div id="icon-sidebar-container">
            <?php include './iconSidebar.php'; ?>
        </div>

        <div class="container">
            <!-- <h2>sous-catégories</h2> -->
            <form method="post" class="add-container">
                <!-- <label for="categorie">Catégorie :</label> -->
                <select name="categorie" class="input-field" required>
                    <option value="">Sélectionnez une catégorie</option>
                    <?php foreach ($categories as $categorie): ?>
                        <option value="<?= $categorie['idCatégorie'] ?>"><?= htmlspecialchars($categorie['LibelléCatégorie']) ?></option>
                    <?php endforeach; ?>
                </select>

                <!-- <label for="sousCategorie">Sous-catégorie :</label> -->
                <input type="text" name="sousCategorie" class="input-field" placeholder="Entrez une sous-catégorie" required>

                <button type="submit" name="add" class="submit-btn">Ajouter</button>
            </form>

            <h2>Liste des sous-catégories</h2>
            <div class="search-container">
                <input type="text" class="search-bar" placeholder="Rechercher..." onkeyup="searchTickets()">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Identifiant</th>
                        <th>Sous-catégorie</th>
                        <th>Catégorie</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="categorie-table">
                    <?php foreach ($sousCategories as $sousCategorie): ?>
                        <tr>
                            <td><?= $sousCategorie['idSousCatégorie'] ?></td>
                            <!-- Affichage du libellé -->
                            <td>
                                <span id="text-<?= $sousCategorie['idSousCatégorie'] ?>"><?= htmlspecialchars($sousCategorie['LibelléSousCatégorie']) ?></span>

                                <!-- Input caché pour la modification -->
                                <form method="POST" id="form-<?= $sousCategorie['idSousCatégorie'] ?>" class="hidden">
                                    <input type="hidden" name="idSousCategorie" value="<?= $sousCategorie['idSousCatégorie'] ?>">
                                    <input type="text" name="libelle" class="input-field" id="input-<?= $sousCategorie['idSousCatégorie'] ?>" value="<?= htmlspecialchars($sousCategorie['LibelléSousCatégorie']) ?>" required>
                                    <button type="submit" name="edit" class="edit-btn">✓</button>
                                </form>
                            </td>
                            <td><?= htmlspecialchars($sousCategorie['LibelléCatégorie']) ?></td>
                            <td>
                                <button class="edit-btn" onclick="toggleEdit(<?= $sousCategorie['idSousCatégorie'] ?>)"><i class='fas fa-edit'></i></button>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="idSousCategorie" value="<?= $sousCategorie['idSousCatégorie'] ?>">
                                    <button type="submit" name="delete" class="delete-btn" onclick="return confirm('Confirmer la suppression ?')"><i class="fa fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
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
    <style>
        .pagination {
            text-align: center;
            margin-top: 20px;
        }

        .pagination a {
            padding: 7px 5px;
            margin: 5px;
            border: 1px solid #ddd;
            text-decoration: none;
            color: #333;
            border-radius: 5px;
        }

        .pagination a:hover {
            background-color: rgb(227, 227, 227);
        }

        .pagination span {
            padding: 10px;
            font-weight: bold;
        }
    </style>
    <script>
        function toggleEdit(id) {
            document.getElementById("text-" + id).classList.toggle("hidden");
            document.getElementById("form-" + id).classList.toggle("hidden");
        }
    </script>
    <script src="/JS/DropDown.js" defer></script>
    <script src="/JS/SearchBar.js" defer></script>
</body>

</html>