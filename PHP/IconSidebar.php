<link rel="stylesheet" href="/CSS/IconSidebar.css">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<div class="sidebaricone" id="sidebar-container">
    <a href="./AjouterTicket.php">
        <button type="button" class="new-ticket-btn">
            <span class="material-icons" id="add">add</span>
        </button>
    </a>
    
    <ul>
        <?php if (htmlspecialchars($_SESSION['Role']) != 'administrateur'): ?>
            <li class="has-dropdown">
                <a href="#">
                    <span class="material-icons">confirmation_number</span>
                </a>
            </li>
        <?php endif; ?>
        <?php if (htmlspecialchars($_SESSION['Role']) == 'administrateur'): ?>
            <li class="has-dropdown">
                <a href="#"><span class="material-icons">ballot</span></a>
            </li>
            <li class="has-dropdown">
                <a href="#"><span class="material-icons">admin_panel_settings</span></a>
            </li>
        <?php endif; ?>
        <?php if (htmlspecialchars($_SESSION['Role']) != 'demandeur'): ?>
            <li>
                <a href="#"><span class="material-icons">build</span></a>
            </li>
        <?php endif; ?>
        <?php if (htmlspecialchars($_SESSION['Role']) == 'administrateur'): ?>
            <li>
                <a href="#"><span class="material-icons">bar_chart</span></a>
            </li>
        <?php endif; ?>
    </ul>
</div>
<script src="/JS/SidebarHide.js" defer></script>