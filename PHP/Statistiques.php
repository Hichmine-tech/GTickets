<?php
include './config.php';
include 'IsLoggedOut.php';
include 'IsNotAdmin.php';

// États des tickets
try {
    // "En attente"
    $sql_aTraiter = "SELECT COUNT(*) AS total FROM Ticket WHERE idEtat = (SELECT idEtat FROM Etat WHERE LibelléEtat = 'En attente')";
    $result_aTraiter = $pdo->query($sql_aTraiter);
    $aTraiter = $result_aTraiter ? $result_aTraiter->fetch(PDO::FETCH_ASSOC)['total'] : 0;

    // "En cours"
    $sql_charge = "SELECT COUNT(*) AS total FROM Ticket WHERE idEtat = (SELECT idEtat FROM Etat WHERE LibelléEtat = 'En cours')";
    $result_charge = $pdo->query($sql_charge);
    $charge = $result_charge ? $result_charge->fetch(PDO::FETCH_ASSOC)['total'] : 0;

    // "Résolu"
    $sql_resolus = "SELECT COUNT(*) AS total FROM Ticket WHERE idEtat = (SELECT idEtat FROM Etat WHERE LibelléEtat = 'Résolu')";
    $result_resolus = $pdo->query($sql_resolus);
    $resolus = $result_resolus ? $result_resolus->fetch(PDO::FETCH_ASSOC)['total'] : 0;
} catch (Exception $e) {
    $aTraiter = $charge = $resolus = 0;
    error_log($e->getMessage());
}

// Catégories des tickets
try {
    // "Matériel"
    $sql_materiel = "SELECT COUNT(*) AS total FROM Ticket WHERE idSousCatégorie IN (SELECT idSousCatégorie FROM SousCatégorie WHERE idCatégorie = (SELECT idCatégorie FROM Catégorie WHERE LibelléCatégorie = 'Matériel'))";
    $result_materiel = $pdo->query($sql_materiel);
    $materiel = $result_materiel ? $result_materiel->fetch(PDO::FETCH_ASSOC)['total'] : 0;

    // "Logiciel"
    $sql_logiciel = "SELECT COUNT(*) AS total FROM Ticket WHERE idSousCatégorie IN (SELECT idSousCatégorie FROM SousCatégorie WHERE idCatégorie = (SELECT idCatégorie FROM Catégorie WHERE LibelléCatégorie = 'Logiciel'))";
    $result_logiciel = $pdo->query($sql_logiciel);
    $logiciel = $result_logiciel ? $result_logiciel->fetch(PDO::FETCH_ASSOC)['total'] : 0;

    // "Prestations"
    $sql_prestations = "SELECT COUNT(*) AS total FROM Ticket WHERE idSousCatégorie IN (SELECT idSousCatégorie FROM SousCatégorie WHERE idCatégorie = (SELECT idCatégorie FROM Catégorie WHERE LibelléCatégorie = 'Prestations'))";
    $result_prestations = $pdo->query($sql_prestations);
    $prestations = $result_prestations ? $result_prestations->fetch(PDO::FETCH_ASSOC)['total'] : 0;
} catch (Exception $e) {
    $materiel = $logiciel = $prestations = 0;
    error_log($e->getMessage());
}

// Tickets par technicien
try {
    $sql_techniciens = "SELECT Utilisateur.Nom, COUNT(Ticket.idTicket) AS total 
                        FROM Ticket 
                        JOIN Utilisateur ON Ticket.idTechnicien = Utilisateur.idUtilisateur 
                        WHERE Utilisateur.Role = 'technicien'
                        GROUP BY Utilisateur.Nom";
    $result_techniciens = $pdo->query($sql_techniciens);
    $techniciens = $result_techniciens ? $result_techniciens->fetchAll(PDO::FETCH_KEY_PAIR) : [];
} catch (Exception $e) {
    $techniciens = [];
    error_log($e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques des Tickets</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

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

        .stat-box {
            background: white;
            color: black;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            font-size: 25px;
            font-weight: bolder;
            margin: 10px 0;
            min-height: 120px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<link rel="stylesheet" href="/CSS/index.css">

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

        <div class="container text-center p-4">
            <h2 class="text-center">Tickets par Etats </h2>
            <hr>
            <div class="row">
                <div class="col-md-4">
                    <div class="stat-box" style="border:  #3498db  solid; color: #3498db">
                        <p>En attentes</p>
                        <h3><?php echo $aTraiter; ?></h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-box" style="border: #e67e22 solid ; color:#e67e22">
                        <p>En cours</p>
                        <h3><?php echo $charge; ?></h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-box" style="border: #2ecc71 solid; color:#2ecc71">
                        <p>Résolus</p>
                        <h3><?php echo $resolus; ?></h3>
                    </div>
                </div>
            </div>

            <br><br>
            <h2 class="text-center">Tickets par Categories </h2>
            <hr>
            <div class="row">
                <div class="col-md-4">
                    <div class="stat-box" style="border:  #3498db  solid; color: #3498db">
                        <p>materiel</p>
                        <h3><?php echo $materiel; ?></h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-box" style="border: #e67e22 solid ; color:#e67e22">
                        <p>logiciel</p>
                        <h3><?php echo $logiciel; ?></h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-box" style="border: #2ecc71 solid; color:#2ecc71">
                        <p>prestations</p>
                        <h3><?php echo $prestations; ?></h3>
                    </div>
                </div>
            </div>

            <br><br>
            <h2 class="text-center">Tickets par Techniciens</h2>
            <hr>
            <div class="row">
                <?php foreach ($techniciens as $technicien => $total) : ?>
                    <div class="col-md-4">
                        <div class="stat-box" style="border: #2ecc71 solid; color: #2ecc71">
                            <p><?= htmlspecialchars($technicien) ?></p>
                            <h3><?= $total ?: 0 ?></h3>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
    <script src="/JS/DropDown.js" defer></script>
</body>

</html>