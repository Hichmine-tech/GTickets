<?php include 'IsLoggedOut.php' ?>
<?php
// include 'Header-sidebar.php';

require 'config.php';

// Charger les données pour les listes déroulantes
$demandeurs = $pdo->query("SELECT idUtilisateur, Nom, Prénom FROM Utilisateur WHERE Role = 'demandeur'")->fetchAll(PDO::FETCH_ASSOC);
$techniciens = $pdo->query("SELECT idUtilisateur, Nom, Prénom FROM Utilisateur WHERE Role = 'technicien'")->fetchAll(PDO::FETCH_ASSOC);
$categories = $pdo->query("SELECT idCatégorie, LibelléCatégorie FROM Catégorie")->fetchAll(PDO::FETCH_ASSOC);
$sous_categories = $pdo->query("SELECT idSousCatégorie, LibelléSousCatégorie FROM SousCatégorie")->fetchAll(PDO::FETCH_ASSOC);
$etats = $pdo->query("SELECT idEtat, LibelléEtat FROM Etat")->fetchAll(PDO::FETCH_ASSOC);
$enAttente = $pdo->query("SELECT idEtat FROM Etat WHERE LibelléEtat = 'En attente'")->fetchAll(PDO::FETCH_ASSOC);

$message = '';
// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Récupérer les données du formulaire
        $demandeur = $_POST['demandeur'] ?? null;
        $technicien = $_POST['technicien'] ?? null;
        $sousCategorie = $_POST['sous-categorie'] ?? null;
        $description = $_POST['description'] ?? '';
        $dateCreation = $_POST['dateCreation'];
        $priorite = $_POST['priorite'] ?? '';
        $etat = $_POST['etat'] ?? null;

        // Gestion du fichier joint
        $fichier = null;
        if (!empty($_FILES['fichier']['name'])) {
            // Liste des extensions autorisées
            $extensionsAutorisees = ['jpg', 'jpeg', 'png', 'pdf', 'docx'];
            // $tailleMax = 5 * 1024 * 1024; // 5 Mo

            // Récupérer l'extension du fichier
            $extension = strtolower(pathinfo($_FILES['fichier']['name'], PATHINFO_EXTENSION));

            // Vérifier si l'extension est autorisée
            if (!in_array($extension, $extensionsAutorisees)) {
                $message = "<p style='color: red;'>Extension non autorisée ! Seuls JPG, PNG, PDF et DOCX sont acceptés.</p>";
            }

            // Vérifier la taille du fichier
            // if ($_FILES['fichier']['size'] > $tailleMax) {
            //     die("<p style='color: red;'>Fichier trop volumineux ! La taille maximale autorisée est de 5 Mo.</p>");
            // }

            // // Nettoyer le nom du fichier pour éviter les failles XSS
            // $nomNettoye = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['fichier']['name']));

            // Générer un nom unique pour le fichier
            $nomFichier = basename($_FILES['fichier']['name']);
            $chemin = 'uploads/' . $nomFichier;

            // Créer le dossier "uploads" s'il n'existe pas
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }

            // Déplacer le fichier téléchargé vers le répertoire
            if (move_uploaded_file($_FILES['fichier']['tmp_name'], $chemin)) {
                $fichier = $chemin; // Stocker le chemin dans la base de données

            } else {
                $message = "<div class='message error'>Erreur lors du téléchargement du fichier.</div>";
            }
        }
        // Insertion dans la base de données
        $stmt = $pdo->prepare("INSERT INTO Ticket (idDemandeur, idTechnicien, idSousCatégorie, Description, DateCreation, Priorité, idEtat, FichierJoint) 
                                            VALUES (:demandeur, :technicien, :sousCategorie, :description, :dateCreation, :priorite, :etat, :fichier)");
        $stmt->execute([
            ':demandeur' => $demandeur,
            ':technicien' => $technicien ?: null,
            ':sousCategorie' => $sousCategorie,
            ':description' => $description,
            ':dateCreation' => $dateCreation,
            ':priorite' => $priorite ?: 'Basse',
            ':etat' => $etat ?: $enAttente[0]['idEtat'],
            ':fichier' => $fichier // Insérer le chemin du fichier ici
        ]);
        if ($user['Role'] === 'administrateur') {
            header("Location: TousEtas.php"); // Redirige vers une page d'acceuil
            exit;
        } else {
            header("Location: VosTicketsTousEtats.php"); // Redirige vers une page d'acceuil
            exit;
        }
        // $message = "<div class='message success'>Le ticket a été enregistré avec succès.</div>";
    } catch (Exception $e) {
        $message = "<div class='message error'>Erreur lors de l'enregistrement : " . $e->getMessage() . "</div>";
    }
}
?>
<title>Formulaire de Ticket</title>
<style>
    .header-bar {
        background: rgb(50, 128, 191);
        color: white;
        padding: 10px 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border-radius: 5px;
        margin-bottom: 20px;
    }

    .header-bar .icon {
        font-size: 24px;
    }

    .container h1 {
        text-align: center;
        color: #333;
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #555;
    }

    input[type="text"],
    input[type="datetime-local"],
    select,
    textarea {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
        background-color: #fafafa;
        transition: all 0.3s ease;
    }

    input[type="text"]:focus,
    input[type="datetime-local"]:focus,
    select:focus,
    textarea:focus {
        border-color: #007BFF;
        background-color: #fff;
        outline: none;
    }

    textarea {
        height: 120px;
        resize: vertical;
    }

    .file-upload {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px;
        border: 2px solid #ccc;
        border-radius: 5px;
        background-color: #f9f9f9;
        margin-bottom: 15px;
    }

    .file-upload input[type="file"] {
        flex: 1;
        border: none;
        background-color: transparent;
        cursor: pointer;
    }

    .file-upload .icon {
        font-size: 24px;
        cursor: pointer;
    }

    .file-name {
        font-size: 14px;
        color: #007BFF;
        font-weight: bold;
    }

    .buttons {
        display: flex;
        justify-content: space-between;
        gap: 10px;
    }

    button {
        padding: 15px 30px;
        border: none;
        border-radius: 50px;
        cursor: pointer;
        font-weight: bold;
        transition: all 0.3s ease;
        font-size: 12px;
    }

    button.save {
        background-color: #218838;
        color: white;
    }

    button.save:hover {
        background-color: #4e865b;
    }

    /* 
    button.email {
        background-color: #007bff;
        color: white;
    } */

    button.email:hover {
        background-color: #0056b3;
    }

    button.cancel {
        background-color: #dc3545;
        color: white;
    }

    button.cancel:hover {
        background-color: #c82333;
    }

    button:hover {
        opacity: 0.9;
        transform: scale(1.05);
    }

    @media (max-width: 600px) {
        .buttons {
            flex-direction: column;
        }
    }
</style>
</head>
<link rel="stylesheet" href="/CSS/index.css">
<link rel="stylesheet" href="/CSS/MessageError.css">

<body>

    <!-- Conteneur du header -->
    <div id="header-container">
        <?php include 'Header.php'; ?>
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
            <?= $message ?>
            <div class="header-bar">
                <span class="icon">📑</span>
                <span id="ticketTitle">Ouverture d'un nouveau ticket</span>
            </div>

            <form id="ticketForm" method="POST" action="AjouterTicket.php" enctype="multipart/form-data">

                <label for="demandeur">Demandeur :</label>
                <select id="demandeur" name="demandeur">
                    <?php if ($_SESSION['Role'] === 'demandeur'): ?>
                        <option value="<?= $_SESSION['idUtilisateur'] ?>"> <?= htmlspecialchars($_SESSION['Nom']) . " " . htmlspecialchars($_SESSION['Prénom']) ?></option>
                    <?php else : ?>
                        <option value="">Sélectionner</option>
                        <?php foreach ($demandeurs as $demandeur): ?>
                            <option value="<?= $demandeur['idUtilisateur'] ?>"><?= htmlspecialchars($demandeur['Nom']) . " " . htmlspecialchars($demandeur['Prénom']) ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>

                <?php if ($_SESSION['Role'] !== 'demandeur'): ?>
                    <label for="technicien">Technicien :</label>
                    <select id="technicien" name="technicien">
                        <option value="">Sélectionner</option>
                        <?php foreach ($techniciens as $technicien): ?>
                            <option value="<?= $technicien['idUtilisateur'] ?>"><?= htmlspecialchars($technicien['Nom']) . " " . htmlspecialchars($technicien['Prénom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
                <div style="display: flex; gap: 10px;">
                    <div style="flex: 1;">
                        <label for="categorie">Catégorie :</label>
                        <select id="categorie" name="categorie">
                            <option value="">Sélectionner</option>
                            <?php foreach ($categories as $categorie): ?>
                                <option value="<?= $categorie['idCatégorie'] ?>"><?= htmlspecialchars($categorie['LibelléCatégorie']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div style="flex: 1;">
                        <label for="sous-categorie">Sous-Catégorie :</label>
                        <select id="sous-categorie" name="sous-categorie">
                            <option value="">Sélectionner</option>
                            <?php foreach ($sous_categories as $sous_categorie): ?>
                                <option value="<?= $sous_categorie['idSousCatégorie'] ?>"><?= htmlspecialchars($sous_categorie['LibelléSousCatégorie']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <label for="description">Description de problème :</label>
                <textarea id="description" name="description"></textarea>

                <label for="fichier">Fichiers joints :</label>
                <div class="file-upload">
                    <span class="icon">📎</span>
                    <input type="file" id="fichier" name="fichier">
                </div>

                <label for="dateCreation">Date de création :</label>
                <input type="datetime-local" id="dateCreation" name="dateCreation" value="<?php echo date('Y-m-d\TH:i'); ?>">

                <label for="priorite">Priorité :</label>
                <select id="priorite" name="priorite">
                    <option value="">Sélectionner</option>
                    <option value="haute">Haute</option>
                    <option value="moyenne">Moyenne</option>
                    <option value="basse">Basse</option>
                </select>
                <div class="buttons">
                    <button type="submit" class="save">Enregistrer</button>
                    <?php
                    if ($_SESSION['Role'] === 'administrateur') {
                        echo '<button type="button" class="cancel" onclick="window.location.href=\'TousEtats.php\'">Annuler</button>';
                    } else {
                        echo '<button type="button" class="cancel" onclick="window.location.href=\'VosTicketsTousEtats.php\'">Annuler</button>';
                    }
                    ?>
                </div>
            </form>
        </div>
    </div>
    <script src="/JS/DropDown.js" defer></script>
</body>