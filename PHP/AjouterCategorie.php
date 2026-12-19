<?php
require 'config.php';
include 'IsLoggedOut.php';
include 'IsNotAdmin.php';

// Ajouter une catégorie
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $libelle = trim($_POST['libelle']);
    if ($libelle !== '') {
        $stmt = $pdo->prepare("INSERT INTO Catégorie (LibelléCatégorie) VALUES (?)");
        $stmt->execute([$libelle]);
        header("Location: AjouterCategorie.php");
        exit();
    }
}

// Modifier une catégorie
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = intval($_POST['id']);
    $libelle = trim($_POST['libelle']);
    if ($libelle !== '') {
        $stmt = $pdo->prepare("UPDATE Catégorie SET LibelléCatégorie = ? WHERE idCatégorie = ?");
        $stmt->execute([$libelle, $id]);
        header("Location: AjouterCategorie.php");
        exit();
    }
}

// Supprimer une catégorie
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = intval($_POST['id']);
    $stmt = $pdo->prepare("DELETE FROM Catégorie WHERE idCatégorie = ?");
    $stmt->execute([$id]);
    header("Location: AjouterCategorie.php");
    exit();
}

// Définir le nombre de catégories par page
$perPage = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

// Compter le nombre total de catégories
$sqlCount = "SELECT COUNT(*) as total FROM Catégorie";
$stmtCount = $pdo->query($sqlCount);
$totalTickets = $stmtCount->fetch(PDO::FETCH_ASSOC)['total'];
$totalPages = ceil($totalTickets / $perPage);

// Récupérer toutes les catégories
$stmt = $pdo->prepare("SELECT * FROM Catégorie ORDER BY idCatégorie DESC LIMIT :perPage OFFSET :offset");
$stmt->bindParam(':perPage', $perPage, PDO::PARAM_INT);
$stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
            gap: 10px;
            justify-content: end;
            margin-bottom: 20px;
        }

        .input-field {
            padding: 10px;
            width: 100%;
            max-width: 300px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        .submit-btn {
            background-color: #218838;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        .submit-btn:hover {
            background-color: #2ecc71;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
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
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }

        .edit-btn {
            background-color: #f39c12;
            color: white;
        }

        .edit-btn:hover {
            background-color: #f1c40f;
        }

        .delete-btn {
            background-color: #e74c3c;
            color: white;
        }

        .delete-btn:hover {
            background-color: #c0392b;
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

            <!-- Formulaire d'ajout -->
            <form method="POST" class="add-container">
                <input type="text" name="libelle" class="input-field" placeholder="Nouvelle catégorie" required>
                <button type="submit" name="add" class="submit-btn">Ajouter</button>
            </form>
            <h2>Liste des Catégories</h2>
            <div class="search-container">
                <input type="text" class="search-bar" placeholder="Rechercher..." onkeyup="searchTickets()">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Libellé</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><?= htmlspecialchars($category['idCatégorie']) ?></td>

                            <!-- Affichage du libellé -->
                            <td>
                                <span id="text-<?= $category['idCatégorie'] ?>"><?= htmlspecialchars($category['LibelléCatégorie']) ?></span>

                                <!-- Input caché pour la modification -->
                                <form method="POST" id="form-<?= $category['idCatégorie'] ?>" class="hidden">
                                    <input type="hidden" name="id" value="<?= $category['idCatégorie'] ?>">
                                    <input type="text" name="libelle" class="input-field" id="input-<?= $category['idCatégorie'] ?>" value="<?= htmlspecialchars($category['LibelléCatégorie']) ?>" required>
                                    <button type="submit" name="edit" class="edit-btn">✓</button>
                                </form>
                            </td>

                            <!-- Boutons d'action -->
                            <td>
                                <button class="edit-btn" onclick="toggleEdit(<?= $category['idCatégorie'] ?>)"><i class='fas fa-edit'></i></button>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="id" value="<?= $category['idCatégorie'] ?>">
                                    <button type="submit" name="delete" class="delete-btn" onclick="return confirm('Supprimer cette catégorie ?')"><i class="fa fa-trash"></i></button>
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