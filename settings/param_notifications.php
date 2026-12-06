<?php require_once __DIR__ . '/../config/init.php'; ?>
<?php
requireLogin();
require_once __DIR__ . '/../database/functions_database.php';

$userId = $_SESSION['user']['id'] ?? null;

// Traitement du formulaire au clic sur "Enregistrer"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $userId !== null) {
    $hydratation = isset($_POST['notifHydratation']) ? 1 : 0;
    $seance      = isset($_POST['notifSeance']) ? 1 : 0;
    $repas       = isset($_POST['notifRepas']) ? 1 : 0;

    updateNotifications($userId, $hydratation, $seance, $repas);

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}

// Récupération de l'état actuel des cases pour pré-cocher le formulaire
$notifs = ($userId !== null) ? getNotifications($userId) : [
    'notifHydratation' => 0,
    'notifSeance'      => 0,
    'notifRepas'       => 0
];
?>

<?php require_once('../includes/header.php'); ?>

    <div id="notification_body">
        <a href="parametres.php" class="btn-return">
            <img src="../style/icons/settings/return.svg" alt="Retour">
        </a>

        <h1>Notifications</h1>

        <form method="POST">
            <div>
                <label for="notifHydratation">Hydratation</label>
                <input
                        type="checkbox"
                        id="notifHydratation"
                        name="notifHydratation"
                    <?= $notifs['notifHydratation'] ? 'checked' : '' ?>
                >
            </div>

            <div>
                <label for="notifSeance">Séances</label>
                <input
                        type="checkbox"
                        id="notifSeance"
                        name="notifSeance"
                    <?= $notifs['notifSeance'] ? 'checked' : '' ?>
                >
            </div>

            <div>
                <label for="notifRepas">Repas</label>
                <input
                        type="checkbox"
                        id="notifRepas"
                        name="notifRepas"
                    <?= $notifs['notifRepas'] ? 'checked' : '' ?>
                >
            </div>

            <button type="submit">Enregistrer</button>
        </form>
    </div>

<?php require_once('../includes/footer.php'); ?>