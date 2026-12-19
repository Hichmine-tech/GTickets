<?php include 'IsLoggedOut.php'; ?>
<?php
include 'config.php';

// Vérifier si un ID de solution est passé en paramètre
if (!isset($_GET['idSolution']) || empty($_GET['idSolution'])) {
    die("ID de solution manquant.");
}

$idSolution = $_GET['idSolution'];

// Récupérer la solution depuis la base
$stmt = $pdo->prepare("SELECT s.*, t.Description AS TicketDescription, 
                            sc.LibelléSousCatégorie AS SousCatégorie, c.LibelléCatégorie AS Catégorie
                        FROM Solution s
                        INNER JOIN Ticket t ON s.idTicket = t.idTicket
                        LEFT JOIN SousCatégorie sc ON t.idSousCatégorie = sc.idSousCatégorie
                        LEFT JOIN Catégorie c ON sc.idCatégorie = c.idCatégorie
                        WHERE s.idSolution = ?");
$stmt->execute([$idSolution]);
$solution = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$solution) {
    die("Solution non trouvée.");
}

// Gestion de la mise à jour
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $description = $_POST['description'];
    $fichierJoint = $solution['FichierJoint'];

    // Gestion du fichier joint (remplacement si un nouveau fichier est fourni)
    if (!empty($_FILES['file']['name'])) {
        $targetDir = "uploadsSolutions/";
        $fileName = basename($_FILES["file"]["name"]);
        $targetFilePath = $targetDir . $fileName;

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
            $fichierJoint = $targetFilePath;
        }
    }

    // Mise à jour dans la base de données
    $stmt = $pdo->prepare("UPDATE Solution SET Description = ?, FichierJoint = ? WHERE idSolution = ?");
    $success = $stmt->execute([$description, $fichierJoint, $idSolution]);

    if ($success) {
        $message = "<div class='alert alert-success'>Solution mise à jour avec succès !</div>";
        // Rafraîchir les données mises à jour
        $stmt = $pdo->prepare("SELECT s.*, t.Description AS TicketDescription, 
                            sc.LibelléSousCatégorie AS SousCatégorie, c.LibelléCatégorie AS Catégorie
                        FROM Solution s
                        INNER JOIN Ticket t ON s.idTicket = t.idTicket
                        LEFT JOIN SousCatégorie sc ON t.idSousCatégorie = sc.idSousCatégorie
                        LEFT JOIN Catégorie c ON sc.idCatégorie = c.idCatégorie
                        WHERE s.idSolution = ?");
        $stmt->execute([$idSolution]);
        $solution = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $message = "<div class='alert alert-danger'>Erreur lors de la mise à jour.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procédure - Écran noir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Summernote -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-lite.min.css" rel="stylesheet">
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

        <div class="container mt-4">
            <div class="card">
                <?= $message ?>
                <div class="card-header bg-primary text-white">
                    <h5>Résolution de ticket n°<?= $solution['idTicket'] ?></h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Description Ticket :</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($solution['TicketDescription'] ?? 'Non disponible') ?>" disabled>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Catégorie :</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($solution['Catégorie'] ?? 'Non défini') ?>" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">SousCatégorie :</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($solution['SousCatégorie'] ?? 'Non défini') ?>" disabled>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Résolution :</label>
                            <textarea id="editor" class="form-control" name="description" required><?= htmlspecialchars($solution['Description']) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Fichier Joint :</label><br>
                            <?php if (!empty($solution['FichierJoint'])) : ?>
                                <a href="<?= $solution['FichierJoint'] ?>" target="_blank">Voir le fichier actuel</a><br>
                            <?php else : ?>
                                Aucun fichier joint.
                            <?php endif; ?>
                            <input type="file" name="file" class="form-control mt-2">
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success">Enregistrer</button>
                            <a href="procedures.php" class="btn btn-danger">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Summernote JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-lite.min.js"></script>

        <script>
            $(document).ready(function() {
                $('#editor').summernote({
                    height: "100%",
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
        <script src="/JS/DropDown.js" defer></script>
</body>

</html>