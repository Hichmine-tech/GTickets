<?php
include 'config.php';
include 'IsLoggedOut.php';

if (isset($_GET['id'])) {
    $_SESSION['ticket_id'] = $_GET['id'];
}

if (!isset($_SESSION['ticket_id'])) {
    die("Erreur : Aucun ticket sélectionné.");
}

$ticketId = $_SESSION['ticket_id'];
// Si le formulaire est soumis, mettre à jour les informations du ticket
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $demandeur = $_POST['demandeur'];
    $technicien = $_POST['technicien'];
    $categorie = $_POST['categorie'];
    $sousCategorie = $_POST['sousCategorie'];
    $priorite = $_POST['priorite'];
    $etat = $_POST['etat'];
    $description = $_POST['description'];

    // Récupérer l'ancien fichier
    $queryFile = "SELECT FichierJoint FROM Ticket WHERE idTicket = :ticketId";
    $stmtFile = $pdo->prepare($queryFile);
    $stmtFile->bindParam(':ticketId', $ticketId, PDO::PARAM_INT);
    $stmtFile->execute();
    $existingFile = $stmtFile->fetchColumn();

    // Gestion du fichier joint
    $file = $_FILES['fichier'];
    $filePath = $existingFile;
    if ($file['error'] === UPLOAD_ERR_OK) {
        $filePath = 'uploads/' . basename($file['name']);
        move_uploaded_file($file['tmp_name'], $filePath);
    }

    // Mise à jour du ticket
    $query = "UPDATE Ticket SET idDemandeur = :demandeur, idTechnicien = :technicien, 
              idSousCatégorie = :sousCategorie, idEtat = :etat, 
              Description = :description, Priorité = :priorite, 
              FichierJoint = :fichier WHERE idTicket = :ticketId";

    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':demandeur', $demandeur, PDO::PARAM_INT);
    // Récupérer l'ancien technicien
    $queryTechnicien = "SELECT idTechnicien FROM Ticket WHERE idTicket = :ticketId";
    $stmtTechnicien = $pdo->prepare($queryTechnicien);
    $stmtTechnicien->bindParam(':ticketId', $ticketId, PDO::PARAM_INT);
    $stmtTechnicien->execute();
    $existingTechnicien = $stmtTechnicien->fetchColumn();

    $technicien = $technicien ?? $existingTechnicien;
    $stmt->bindParam(':technicien', $technicien, PDO::PARAM_INT);
    $stmt->bindParam(':sousCategorie', $sousCategorie, PDO::PARAM_INT);
    // Récupérer l'ancien état
    $queryEtat = "SELECT idEtat FROM Ticket WHERE idTicket = :ticketId";
    $stmtEtat = $pdo->prepare($queryEtat);
    $stmtEtat->bindParam(':ticketId', $ticketId, PDO::PARAM_INT);
    $stmtEtat->execute();
    $existingEtat = $stmtEtat->fetchColumn();

    $etat = $etat ?? $existingEtat;
    $stmt->bindParam(':etat', $etat, PDO::PARAM_INT);
    $stmt->bindParam(':description', $description, PDO::PARAM_STR);
    $stmt->bindParam(':priorite', $priorite, PDO::PARAM_STR);
    $stmt->bindParam(':fichier', $filePath, PDO::PARAM_STR);
    $stmt->bindParam(':ticketId', $ticketId, PDO::PARAM_INT);

    if ($stmt->execute()) {
        if ($user['Role'] === 'administrateur') {
            header("Location: TousEtas.php"); // Redirige vers une page d'acceuil
            exit;
        } else {
            header("Location: VosTicketsTousEtats.php"); // Redirige vers une page d'acceuil
            exit;
        }
    } else {
        echo 'Erreur lors de la mise à jour du ticket.';
    }
}

// Récupération des données du ticket
$query = "SELECT t.*, u.Nom AS demandeur, u.Prénom AS demandeur_prenom, 
                 ut.Nom AS technicien, ut.Prénom AS technicien_prenom, 
                 e.LibelléEtat AS etat, c.LibelléCatégorie AS categorie, c.idCatégorie,
                 s.LibelléSousCatégorie AS sous_categorie
          FROM Ticket t
          JOIN Utilisateur u ON t.idDemandeur = u.idUtilisateur
          LEFT JOIN Utilisateur ut ON t.idTechnicien = ut.idUtilisateur
          JOIN Etat e ON t.idEtat = e.idEtat
          JOIN SousCatégorie s ON t.idSousCatégorie = s.idSousCatégorie
          JOIN Catégorie c ON s.idCatégorie = c.idCatégorie
          WHERE t.idTicket = :id";

$stmt = $pdo->prepare($query);
$stmt->bindParam(':id', $ticketId, PDO::PARAM_INT);
$stmt->execute();
$ticket = $stmt->fetch(PDO::FETCH_ASSOC);

// Chargement des données pour les listes déroulantes
$techniciens = $pdo->query("SELECT idUtilisateur, Nom, Prénom FROM Utilisateur WHERE Role = 'technicien'")->fetchAll(PDO::FETCH_ASSOC);
$categories = $pdo->query("SELECT idCatégorie, LibelléCatégorie FROM Catégorie")->fetchAll(PDO::FETCH_ASSOC);
$etats = $pdo->query("SELECT idEtat, LibelléEtat FROM Etat")->fetchAll(PDO::FETCH_ASSOC);
$sousCategories = $pdo->query("SELECT * FROM SousCatégorie")->fetchAll(PDO::FETCH_ASSOC);
?>



<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Édition du Ticket</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="/CSS/index.css">
    <link rel="stylesheet" href="/CSS/MessageError.css">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Summernote -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-lite.min.css" rel="stylesheet">
    <style>
        .card-header {
            background-color: #e9f1f5;
            color: #007BFF;
            font-weight: bold;
        }

        .btn i {
            margin-right: 5px;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
        }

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
            <div class="card">
                <?php if (isset($_GET['success'])): ?>
                    <?php if ($_GET['success'] == 1): ?>
                        <div class="message success">Résolution ajouter avec succès.</div>
                    <?php endif ?>
                <?php endif ?>
                <div class="card-header">
                    <i class="fa fa-edit"></i> Édition du ticket n°<?= $ticket['idTicket']; ?> : <?= htmlspecialchars($ticket['Description']); ?>
                </div>
                <div class="card-body">
                    <form method="post" action="ModifierTicket.php" enctype="multipart/form-data">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label"><i class="fa fa-user"></i> Demandeur</label>
                                <select class="form-select" name="demandeur">
                                    <option value="<?= $ticket['idDemandeur']; ?>"><?= $ticket['demandeur'] . ' ' . $ticket['demandeur_prenom']; ?></option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="fa fa-folder"></i> Catégorie</label>
                                <select class="form-select" name="categorie" <?= $_SESSION['Role'] === 'demandeur' ? '' : 'disabled'; ?>>
                                    <?php foreach ($categories as $category) : ?>
                                        <option value="<?= $category['idCatégorie']; ?>" <?= $category['idCatégorie'] == $ticket['idCatégorie'] ? 'selected' : ''; ?>>
                                            <?= $category['LibelléCatégorie']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <?php if ($_SESSION['Role'] === 'administrateur'): ?>

                                <div class="col-md-6">
                                    <label class="form-label"><i class="fa fa-user-tie"></i> Technicien</label>
                                    <select class="form-select" name="technicien">
                                        <option value="">Aucun technicien assigné</option>
                                        <?php foreach ($techniciens as $technicien) : ?>
                                            <option value="<?= $technicien['idUtilisateur']; ?>" <?= $technicien['idUtilisateur'] == $ticket['idTechnicien'] ? 'selected' : ''; ?>>
                                                <?= $technicien['Nom'] . ' ' . $technicien['Prénom']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php endif; ?>
                            <div class="col-md-6">
                                <label class="form-label"><i class="fa fa-sitemap"></i> Sous-Catégorie</label>
                                <select class="form-select" name="sousCategorie" <?= $_SESSION['Role'] === 'demandeur' ? '' : 'disabled'; ?>>
                                    <?php foreach ($sousCategories as $sousCategorie) : ?>
                                        <option value="<?= $sousCategorie['idSousCatégorie']; ?>" <?= $sousCategorie['idSousCatégorie'] == $ticket['idSousCatégorie'] ? 'selected' : ''; ?>>
                                            <?= $sousCategorie['LibelléSousCatégorie']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><i class="fa fa-align-left"></i> Description de problème</label>
                            <textarea class="form-control" name="description" rows="3" <?= $_SESSION['Role'] === 'demandeur' ? '' : 'disabled'; ?>><?= htmlspecialchars($ticket['Description']); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">📎 Fichiers joints :
                                <?php if (!empty($ticket['FichierJoint'])) : ?>
                                    <a href="<?= $ticket['FichierJoint'] ?>" target="_blank">Voir le fichier</a><br>
                                <?php else : ?>
                                    Aucun fichier joint.
                                <?php endif; ?></label>
                            <input type="file" class="form-control" name="fichier" <?= $_SESSION['Role'] === 'demandeur' ? '' : 'disabled'; ?>>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><i class="fa fa-calendar"></i> Date de création</label>
                            <input type="datetime-local" class="form-control" value="<?= date('Y-m-d\TH:i:s', strtotime($ticket['dateCreation'])); ?>" disabled>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label"><i class="fa fa-clock"></i> Priorité</label>
                                <select class="form-select" name="priorite">
                                    <option value="Haute" <?= $ticket['Priorité'] == 'Haute' ? 'selected' : ''; ?>>Haute</option>
                                    <option value="Moyenne" <?= $ticket['Priorité'] == 'Moyenne' ? 'selected' : ''; ?>>Moyenne</option>
                                    <option value="Basse" <?= $ticket['Priorité'] == 'Basse' ? 'selected' : ''; ?>>Basse</option>
                                </select>
                            </div>
                            <?php if ($_SESSION['Role'] === 'technicien'): ?>
                                <div class="col-md-6">
                                    <label class="form-label"><i class="fa fa-tasks"></i> État</label>
                                    <select class="form-select" name="etat">
                                        <?php foreach ($etats as $etat) : ?>
                                            <option value="<?= $etat['idEtat']; ?>" <?= $etat['idEtat'] == $ticket['idEtat'] ? 'selected' : ''; ?>>
                                                <?= $etat['LibelléEtat']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php endif ?>
                        </div>

                        <div class="buttons">
                            <button type="submit" class="btn btn-success"><i class="fa fa-save"></i>Enregistrer</button>
                            <?php if ($_SESSION['Role'] !== 'demandeur'): ?>
                                <button type="button" class="btn" style="background-color:rgb(32, 146, 221); color: white;" id="toggleSolution"><i class="fa fa-plus"></i>Ajouter Solution</button>
                            <?php endif ?>
                            <?php if ($_SESSION['Role'] === 'administrateur'): ?>
                                <button type="button" class="btn btn-danger" onclick="window.location.href='TousEtats.php'"><i class="fa fa-times"></i> Annuler</button>
                            <?php else: ?>
                                <button type="button" class="btn btn-danger" onclick="window.location.href='VosTicketsTousEtats.php'"><i class="fa fa-times"></i> Annuler</button>
                            <?php endif ?>
                        </div>
                    </form>
                </div>
            </div><br>
            <!-- Formulaire séparé pour l'ajout de résolution (initialement masqué) -->
            <div class="card mt-3" id="solutionForm" style="display: none;">
                <div class="card-body">
                    <h2>Ajouter une Résolution</h2>
                    <form method="post" action="AjouterResolution.php" enctype="multipart/form-data">
                        <input type="hidden" name="idTicket" value="<?= $ticketId ?>">
                        <label for="editor" class="form-label">Résolution :</label>
                        <textarea id="editor" name="editor"></textarea><br>
                        <input type="file" class="form-control" name="fichierResolution"><br><br>
                        <button type="submit" class="btn btn-success">Envoyer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Summernote JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-lite.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#editor').summernote({
                height: 200, // Hauteur de l'éditeur
                placeholder: 'Écrivez votre texte ici...',
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']]
                ]
            });
        });
    </script>
    <script>
        document.getElementById('toggleSolution').addEventListener('click', function() {
            var solutionForm = document.getElementById('solutionForm');
            if (solutionForm.style.display === 'none' || solutionForm.style.display === '') {
                solutionForm.style.display = 'block';
                solutionForm.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            } else {
                solutionForm.style.display = 'none';
            }
        });
    </script>
    <script src="/JS/DropDown.js" defer></script>
</body>

</html>