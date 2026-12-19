<?php include 'IsLoggedOut.php'; ?>
<?php
include 'config.php';

// Vérifier si un ID de Ticket est passé en paramètre
if (!isset($_GET['idTicket']) || empty($_GET['idTicket'])) {
    die("ID de ticket manquant.");
}

$idTicket = $_GET['idTicket'];

// Récupérer la solution depuis la base
$stmt = $pdo->prepare("SELECT s.*, t.Description AS TicketDescription, 
                            sc.LibelléSousCatégorie AS SousCatégorie, c.LibelléCatégorie AS Catégorie
                        FROM Solution s
                        INNER JOIN Ticket t ON s.idTicket = t.idTicket
                        LEFT JOIN SousCatégorie sc ON t.idSousCatégorie = sc.idSousCatégorie
                        LEFT JOIN Catégorie c ON sc.idCatégorie = c.idCatégorie
                        WHERE s.idTicket = ?");
$stmt->execute([$idTicket]);
$solution = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$solution) {
    die("Solution non trouvée.");
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résolution</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Summernote -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-lite.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/CSS/index.css">
    <style>
        .back-btn {
            position: absolute;
            top: 10px;
            left: 15px;
            background-color: transparent;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #4a90e2;
        }

        .back-btn:hover {
            color: #0056b3;
        }
        body {
            all: unset;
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
                <button class="back-btn" onclick="window.location.href='VosTicketsResolus.php'">
                    <i class="fas fa-arrow-left"></i>
                </button><br><br>
                <div class="card-header bg-primary text-white">
                    <h5>Résolution de ticket n°<?= htmlspecialchars($solution['idTicket']) ?></h5>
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
                            <textarea id="editor" class="form-control" name="description" disabled><?= htmlspecialchars($solution['Description']) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Fichier Joint :</label><br>
                            <?php if (!empty($solution['FichierJoint'])) : ?>
                                <a href="<?= $solution['FichierJoint'] ?>" target="_blank">Voir le fichier</a><br>
                            <?php else : ?>
                                Aucun fichier joint.
                            <?php endif; ?>
                        </div>

                    </form>
                    <form method="post" action="FermerTicket.php" style="display:inline;">
                        <input type="hidden" name="close_id" value="<?= htmlspecialchars($solution['idTicket']) ?>">
                        <button type="submit" name="close" class="btn btn-danger mt-2" onclick="return confirm('Confirmer la fermeture ?')"><i class="fa-solid fa-lock"></i>Fermer Ticket</button>
                    </form>
                    <form method="post" action="ReouvrirTicket.php" style="display:inline;">
                        <input type="hidden" name="reopen_id" value="<?= htmlspecialchars($solution['idTicket']) ?>">
                        <!-- <textarea name="commentaire" class="form-control" placeholder="Expliquez pourquoi vous rouvrez ce ticket..." required></textarea> -->
                        <button type="submit" class="btn btn-warning mt-2" onclick="return confirm('Confirmer la réouverture ?')">
                            <i class="fa-solid fa-rotate-right"></i> Réouvrir le Ticket
                        </button>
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