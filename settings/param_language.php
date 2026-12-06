<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION['user'] ??= ['id' => 5];

require_once __DIR__ . '/../database/functions_database.php';

$userId = $_SESSION['user']['id'] ?? null;

if($userId !== null){
    $langue = getLangage($userId);
}

?>

<?php require_once ('../includes/header.php'); ?>

<div id="langage_body">
    <a href="parametres.php" class="btn-return">
        <img src="../style/icons/settings/return.svg" alt="Retour">
    </a>
    <h1>Langues</h1>
    <form method="POST">
        <div id="select_langage">
            <label>Langues</label>
            <select id="pays" name="pays">
                <?php if (empty($langue)): ?>
                    <option value="">-- Sélectionnez --</option>
                <?php endif; ?>

                <option value="fr">Francais</option>
                <option value="al">Allemand</option>
                <option value="eng">Anglais</option>
                <option value="hol">Hollandais</option>
                <option value="esp">Espagnol</option>
                <option value="ch">Chinois</option>
                <option value="ru">Russe</option>
                <option value="ar">Arabe</option>
            </select>
        </div>
        <button type="submit" id="validation_langage">Valider</button>
    </form>
</div>

<?php require_once ('../includes/footer.php'); ?>