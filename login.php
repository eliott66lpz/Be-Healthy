<?php
declare(strict_types=1);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();

require_once ('database/functions_database.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $mdp = $_POST['mdp'];

    if (!empty($email) && !empty($mdp)) {
        authentifierUser($email, $mdp);
            } else {
                $erreur = "Veuillez remplir les champs";
            }
        }

?>
<?php require_once ('includes/header.php'); ?>

<div id="login_body">

    <img src="style/icons/Be-Healthy_logo.svg" id="login_logo">

    <h1>BE HEALTHY</h1>

        <form method="POST">
            <div>
                <input type="text" name="email" placeholder="ADRESSE-MAIL" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"/>
            </div>

            <div>
                <input type="password" name="mdp" placeholder="MOT DE PASSE" value="<?= htmlspecialchars($_POST['mdp'] ?? '') ?>"/>
            </div>

            <a href="login/motDePasseOublie.php" id="forgotten_button">MOT DE PASSE OUBLIÉ</a>

            <button type="submit" id="login_button">CONNEXION</button>

        </form>


        <a href="login/p_inscription.php" id="inscription_button">S'INSCRIRE</a>

        <hr>

        <script src="https://accounts.google.com/gsi/client" async defer></script>

        <div id="g_id_onload"
             data-client_id="315466710562-hji77ere2gg2ntbpopangpo4utgkpnvk.apps.googleusercontent.com"
             data-login_uri="http://localhost/sae/Code/be_health/filesPHP/google_callback.php"
             data-auto_prompt="false">
        </div>

        <div class="g_id_signin"
             data-type="standard"
             data-size="large"
             data-theme="outline"
             data-text="sign_in_with"
             data-shape="pill"
             data-width ="350"
             data-logo_alignment="left">
        </div>
</div>
</body>
</html>