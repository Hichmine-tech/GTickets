<?php
include 'config.php';
include 'IsLoggedOut.php';
include 'IsNotAdmin.php';

// Définir le nombre de tickets par page
$perPage = 6;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

try {
  // Compter le nombre total de tickets
  $sqlCount = "SELECT COUNT(*) as total FROM Utilisateur
                 WHERE Role = 'demandeur'";
  $stmtCount = $pdo->query($sqlCount);
  $totalTickets = $stmtCount->fetch(PDO::FETCH_ASSOC)['total'];
  $totalPages = ceil($totalTickets / $perPage);

  $sql = "SELECT idUtilisateur, Nom, Prénom, Email, Telephone, EntitéAdministrative FROM Utilisateur WHERE Role = 'demandeur' LIMIT :perPage OFFSET :offset";
  $stmt = $pdo->prepare($sql);
  $stmt->bindParam(':perPage', $perPage, PDO::PARAM_INT);
  $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
  $stmt->execute();
  $techniciens = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  error_log("Erreur SQL : " . $e->getMessage());
  header('location: Division.php?error=1');
}

// Gestion de la suppression
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
  try {
    $sql = "DELETE FROM Utilisateur WHERE idUtilisateur = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['delete_id']]);
    header("Location: Division.php?success=delete");
    exit;
  } catch (PDOException $e) {
    error_log("Erreur SQL : " . $e->getMessage());
    header("Location: Division.php?error=delete");
    exit;
  }
}

?>
<!-- <link rel="stylesheet" href="/CSS/MainTable.css" /> -->
<link rel="stylesheet" href="/CSS/index.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link rel="stylesheet" href="/CSS/TableauxTickets.css">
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
    <a href="AjouterDivision.php" class="add-user-btn"><i class="fas fa-plus"></i> Ajouter une Division</a>
    <h2><i class="fas fa-users"></i> Liste des Divisions</h2>
    <div class="search-container">
        <input type="text" class="search-bar" placeholder="Rechercher..." onkeyup="searchTickets()">
        <i class="fa-solid fa-magnifying-glass"></i>
    </div>
    <table>
      <thead>
        <tr>
          <th><i class="fas fa-id-badge"></i> Identifiant</th>
          <th><i class="fas fa-building"></i> Division</th>
          <th><i class="fas fa-user"></i> Nom</th>
          <th><i class="fas fa-user"></i> Prénom</th>
          <th><i class="fas fa-phone-alt"></i> Téléphone</th>
          <th><i class="fas fa-envelope"></i> Email</th>
          <th><i class="fas fa-cogs"></i> Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($techniciens)): ?>
          <?php foreach ($techniciens as $technicien): ?>
            <tr>
              <td><?= htmlspecialchars($technicien['idUtilisateur']) ?></td>
              <td><?= htmlspecialchars($technicien['EntitéAdministrative']) ?></td>
              <td><?= htmlspecialchars($technicien['Nom']) ?></td>
              <td><?= htmlspecialchars($technicien['Prénom']) ?></td>
              <td><?= htmlspecialchars($technicien['Telephone']) ?></td>
              <td><?= htmlspecialchars($technicien['Email']) ?></td>
              <td>
                <button class='edit' onclick="window.location.href='ModifierDemandeur.php?id=<?= htmlspecialchars(urlencode($technicien['idUtilisateur'])) ?>&nom=<?= htmlspecialchars(urlencode($technicien['Nom'])) ?>&prenom=<?= htmlspecialchars(urlencode($technicien['Prénom'])) ?>&telephone=<?= htmlspecialchars(urlencode($technicien['Telephone'])) ?>&division=<?= htmlspecialchars(urlencode($technicien['EntitéAdministrative'])) ?>'">
                  <i class='fas fa-edit'></i>
                </button>
                <form action="Division.php" method="post" style="display:inline;">
                  <input type="hidden" name="delete_id" value="<?= $technicien['idUtilisateur'] ?>">
                  <button type="submit" name="delete" class="delete" onclick="return confirm('Confirmer la suppression ?')"><i class="fa fa-trash"></i></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" style="text-align: center">Aucun technicien disponible</td>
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

<!-- <script src="/JS/HeaderCharge.js" defer></script> -->
<script src="/JS/DropDown.js" defer></script>
<script src="/JS/SearchBar.js" defer></script>