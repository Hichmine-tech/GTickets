<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
  // if (!isset($_SESSION['idUtilisateur'])) {
  //   header('location: connexion.php');
  // }
}
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="/CSS/Header.css">
<div class="header">
  <div class="header-content">
    <button type="button" id="toggle-sidebar" onclick="SidebarHide()" class="toggle-btn">☰</button>
    <h1>Gestion Tickets</h1>
  </div>
  <div>
    <div class="user-info" onclick="toggleMenu()">
      <i class="fas fa-user-circle fa-3x me-2"></i>
      <?= htmlspecialchars($_SESSION['Nom']) . ' ' . htmlspecialchars($_SESSION['Prénom'])  ?> <br>
      <?= htmlspecialchars($_SESSION['Role']) ?>
    </div>
    <div class="dropdown-user-info" id="menuDropdown">
      <a href="Profil.php"><i class="fas fa-user"></i> Profil</a>
      <a href="Deconnexion.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </div>
  </div>
</div>
<script src="/JS/SidebarHide.js" defer></script>
<script src="/JS/UserMenu.js" defer></script>