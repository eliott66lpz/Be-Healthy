<?php require_once __DIR__ . '/../config/init.php'; ?>

<?php
    require_once __DIR__ . '/../config/init.php';
    requireLogin();
    require_once __DIR__ . '/../database/functions_database.php';

    $nomAppareil = null;
    $userId = $_SESSION['user']['id'] ?? null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $userId !== null) {
        if (isset($_POST['toggle_pas'])) {
            updateCompteurPas($userId);
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit();
        }

        $nomAppareil = trim($_POST['nomAppareil'] ?? '');
        if (!empty($nomAppareil)) {
            ajouterAppareil($userId, $nomAppareil);
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit();
        }
    }

    if(isset($_GET['delete']) && $userId !== null){
        $idAppareil = (int)$_GET['delete'];
        suppAppareil($idAppareil);

        header('Location: ' . $_SERVER['PHP_SELF']);
        exit();
    }
?>

<?php require_once ('../includes/header.php'); ?>

    <div id="connectivty_body">
        <a href="parametres.php" class="btn-return">
            <img src="../style/icons/settings/return.svg" alt="Retour">
        </a>
        <h1>Connectivité</h1>
        <div>
            <h2>Appareils connectés : </h2>
            <?php $appareils = ($userId !== null) ? getAppareils($userId) : []; ?>

            <ul id="item_list">
                <?php foreach ($appareils as $appareil): ?>
                    <li>
                        <span><?= htmlspecialchars($appareil['nom']) ?></span>
                        <a href="?delete=<?= $appareil['id_appareil'] ?>">
                            <img src="../style/icons/settings/minus.svg" alt="Supprimer">
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <button type="button" id="open_pop-up">Ajouter un Appareil</button>
        </div>

        <dialog id="pop-up_add_item">
            <form method="POST">
                <h2>Ajouter un Appareil</h2>
                <div id="bluetooth">
                    <a type="button">
                        <img src="../style/icons/settings/connectivity.svg" alt="Bluetooth">
                        <label>2 appareils trouvés</label>
                        <button type="button">Voir</button>
                    </a>
                </div>
                <input type="text" id="nomAppareil" name="nomAppareil" placeholder="Nom appareil" required>
                <div>
                    <button type="button" id="close_pop-up_add_item">Annuler</button>
                    <button type="submit" id="validation">Valider</button>
                </div>
            </form>
        </dialog>

        <hr>

        <div>
            <?php $compteurPas = ($userId !== null) ? getCompteurPas($userId) : 0; ?>

            <form method="POST">
                <input type="hidden" name="toggle_pas" value="1">
                <label for="counter_step">
                    Autoriser le téléphone à compter vos pas
                    <input
                            type="checkbox"
                            id="counter_step"
                            onchange="this.form.submit()"
                            <?= $compteurPas ? 'checked' : '' ?>
                    >
                </label>
            </form>
        </div>
    </div>

    <script src="../scripts/settings/pop-up.js" defer></script>
<?php require_once ('../includes/footer.php'); ?>