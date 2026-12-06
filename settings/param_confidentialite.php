<?php require_once __DIR__ . '/../config/init.php';
    requireLogin();
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>


    <div id="confidentiality_body">
        <a href="parametres.php" class="btn-return">
            <img src="../style/icons/settings/return.svg" alt="Retour">
        </a>
        <h1>Paramètres du compte</h1>

        <?php if (!empty($erreur)): ?>
            <p class="msg-erreur"><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <?php if (!empty($succes)): ?>
            <p class="msg-succes"><?= htmlspecialchars($succes) ?></p>
        <?php endif; ?>

        <div class="settings_card">
            <h2>Modifier mon adresse mail</h2>
            <form method="POST">
                <input type="hidden" name="action" value="modifier_email">
                <label for="nv_email">Nouvelle adresse mail :</label>
                <input type="email" id="nv_email" name="nv_email" placeholder="exemple@mail.com" required>
                <button type="submit" class="settings_submit">Valider</button>
            </form>
        </div>

        <hr>

        <div class="settings_card">
            <h2>Modifier le mot de passe</h2>
            <form method="POST">
                <input type="hidden" name="action" value="modifier_mdp">
                <label for="mdp">Mot de passe actuel :</label>
                <input type="password" id="mdp" name="mdp" placeholder="••••••••" required>

                <label for="nv_mdp">Nouveau mot de passe :</label>
                <input type="password" id="nv_mdp" name="nv_mdp" placeholder="••••••••" required>

                <button type="submit" class="settings_submit">Valider</button>
            </form>
        </div>

        <hr>

        <!-- Bloc Supprimer le compte -->
        <form method="POST" class="delete_form" onsubmit="return confirm('Voulez-vous vraiment supprimer votre compte ?');">
            <input type="hidden" name="action" value="supp_compte">
            <button type="submit" id="delete_button">Supprimer le compte</button>
        </form>
    </div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>