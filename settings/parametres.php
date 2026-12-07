<?php require_once __DIR__ . '/../config/init.php';
    requireLogin();
?>
<?php require_once ('../includes/header.php'); ?>
<div id="barre_haut">
    <p></p>
</div>

<div id="settings_body">
    <a href="param_confidentialite.php" class="settings_button">
        <img src="../style/icons/settings/shield.svg" alt="image de bouvlier" class="settings_icon">
        <span>Confidentialité</span>
    </a>

    <a href="param_notifications.php" class="settings_button">
        <img src="../style/icons/settings/timer.svg" alt="image de bouvlier" class="settings_icon">
        <span>Notifications</span>
    </a>

    <a href="param_language.php" class="settings_button">
        <img src="../style/icons/settings/langage.svg" alt="image de bouvlier" class="settings_icon">
        <span>Langues</span>
    </a>

    <a href="param_connectivity.php" class="settings_button">
        <img src="../style/icons/settings/connectivity.svg" alt="image de bouvlier" class="settings_icon">
        <span>Connectivité</span>
    </a>

    <a href="param_help.php" class="settings_button">
        <img src="../style/icons/settings/help_support.svg" alt="image de bouvlier" class="settings_icon">
        <span>Aide et Support</span>
    </a>
</div>

<?php require_once ('../includes/footer.php'); ?>

