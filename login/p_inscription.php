<?php
require_once __DIR__ . '/../config/authentification.php';
require_once __DIR__ . '/../database/functions_database.php';

$msgErreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom           = trim($_POST['nom'] ?? '');
    $prenom        = trim($_POST['prenom'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $dateNaissance = $_POST['dateNaissance'] ?? '';
    $sexe          = $_POST['sexe'] ?? '';
    $mdp           = $_POST['mdp'] ?? '';
    $confMdp       = $_POST['conf_mdp'] ?? '';

if (!empty($nom) && !empty($prenom) && !empty($email) && !empty($dateNaissance) && !empty($sexe) && !empty($mdp) && !empty($confMdp)) {
    if ($mdp === $confMdp) {
        try {
            $dateObj = new DateTime($dateNaissance);
            $reussite = creerUser($nom, $prenom, $email, $mdp, $dateObj, $sexe);

            if ($reussite === null) {
                header('Location: ../index.php');
                exit();
            } else {
                $msgErreur = $reussite;
            }
        } catch (Exception $e) {
            $msgErreur = "Le format de date de naissance est invalide";
        }
    } else {
        $msgErreur = "Les mots de passe ne correspondent pas";
    }
} else {
    $msgErreur = "Veuillez remplir tous les champs";
}
}
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

    <div id="inscription_body">
        <a href="../login.php" class="btn-return">
            <img src="../style/icons/settings/return.svg" alt="Retour">
        </a>
        <h1>Inscription</h1>
    <form method="POST">
        <label>Nom :
            <input type="text" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required/>
        </label>

        <label> Prénom :
            <input type="text" name="prenom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>" required/>
        </label>

        <label> Adresse-mail :
            <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required/>
        </label>
        <?php if ($msgErreur): ?>
            <p class="msgError""><?= htmlspecialchars($msgErreur) ?></p>
        <?php endif; ?>

        <label> Date de Naissance :
            <input type="date" name="dateNaissance" value="<?= htmlspecialchars($_POST['dateNaissance'] ?? '') ?>" required/>
        </label>

        <label> Sexe :
            <select id="sexe" name="sexe" required>
                <option value="homme" <?= (($_POST['sexe'] ?? '') === 'homme') ? 'selected' : '' ?>>Homme</option>
                <option value="femme" <?= (($_POST['sexe'] ?? '') === 'femme') ? 'selected' : '' ?>>Femme</option>
            </select>
        </label>

        <label> Mot de Passe :
            <input type="password" name="mdp"
                   minlength="8"
                   pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}"
                   title="Au moins 8 caractères, avec une majuscule, une minuscule et un chiffre."
                   required/>
        </label>

        <label> Confirmer Mot de Passe :
            <input type="password" name="conf_mdp" required/>
        </label>

        <button type="submit">S'INSCRIRE</button>
    </form>
    </div>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>