<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['Role']) && $_SESSION['Role'] !== 'administrateur') {
    header('location: VosTicketsTousEtats.php');
    exit();
}
