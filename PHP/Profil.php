<?php
require 'config.php';
include 'IsLoggedOut.php';

if (!isset($_SESSION['idUtilisateur'])) {
    die("Utilisateur non connecté.");
}

$stmt = $pdo->prepare("SELECT * FROM Utilisateur WHERE idUtilisateur = :id");
$stmt->execute(['id' => $_SESSION['idUtilisateur']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Utilisateur introuvable.");
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des utilisateurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="/CSS/index.css">
    <style>
        body {
            all: unset;
        }

        #sidebar-container {
            position: fixed;
            top: 60px;
            height: calc(100% - 60px);

        }

        #icon-sidebar-container {
            position: fixed;
            top: 60px;
            height: calc(100% - 60px);

        }
    </style>
</head>

<body>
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
        <div class="container ">

            <div class="card">
                <div class="card-header"><?= htmlspecialchars($user['Prénom']) ?> <?= htmlspecialchars($user['Nom']) ?></div>
                <div class="card-body">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab">Informations</button>
                        </li>
                    </ul>
                    <div class="tab-content mt-3" id="myTabContent">
                        <div class="tab-pane fade show active" id="info" role="tabpanel">
                            <form action="update_user.php" method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Prénom</label>
                                    <input type="text" class="form-control" name="prenom" value="<?= htmlspecialchars($user['Prénom']) ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nom</label>
                                    <input type="text" class="form-control" name="nom" value="<?= htmlspecialchars($user['Nom']) ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Rôle</label>
                                    <input type="text" class="form-control" name="role" value="<?= htmlspecialchars($user['Role']) ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Mot de passe (laisser vide si inchangé)</label>
                                    <input type="password" class="form-control" name="password">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Adresse mail</label>
                                    <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user['Email']) ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Téléphone</label>
                                    <input type="tel" class="form-control" name="telephone" value="<?= htmlspecialchars($user['Telephone']) ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Entité Administrative</label>
                                    <input type="text" class="form-control" name="entite" value="<?= htmlspecialchars($user['EntitéAdministrative']) ?>">
                                </div>
                                <button type="submit" class="btn btn-success">Modifier</button>
                                <button type="button" class="btn btn-danger" onclick="window.history.back();">Retour</button>
                            </form>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="/JS/DropDown.js" defer></script>
</body>

</html>