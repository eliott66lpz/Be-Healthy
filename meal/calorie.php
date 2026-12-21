<?php require_once __DIR__ . '/../config/init.php'; ?>
<?php
    requireLogin();
    $date = getSessionDate();

    if ( $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idMeal']) ) {
        $allowedTypes = ['petit_dejeuner', 'dejeuner', 'diner'];
        $type = $_POST['type_repas'] ?? null;
        $idUser = $_SESSION['user']['id'] ?? null;
        $mealId = (int) $_POST['idMeal'];

        if ( isConnected() && isset($date) && $mealId > 0 && in_array($type, $allowedTypes, true) ){
            if( saveMeal($idUser, $type, $date, $mealId) ) {
                $_SESSION['confirmSaveMeal'] = "Repas enregistré avec succès.";
            } else {
                $_SESSION['confirmSaveMeal'] = "Erreur durant l'enregistrement du repas.";
            }
            header("Location: calorie.php");
            exit;
        }
    }

    $confirmSaveMeal = $_SESSION['confirmSaveMeal'] ?? null;
    unset($_SESSION['confirmSaveMeal']);
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>
    <main>
        <h2>Calories de ce jour</h2>

        <div class="kcal-progression">
            <!-- Kcal progression logo -->
            <img src="/Be-Healthy/style/icons/calorie/bar-kcal.svg" alt="Barre des calories">

            <div class="text-kcal">
                <span class="calories">2200</span>
                <span class="unit">Kcal</span>
            </div>
        </div>

        <?php if ( isset($confirmSaveMeal) ):?>
            <p id="confirmSaveMeal"><?=$confirmSaveMeal?></p>
        <?php endif; ?>

        <div class="date-navigation" id="dateNav" data-date="<?= $date ?>">
            <button type="button" id="btnPrevious" data-day="-1" aria-label="Bouton jour précédent"><</button>
            <span class="dateText-nav"></span>
            <button type="button" id="btnNext" data-day="+1" aria-label="Bouton jour suivant">></button>
        </div>

        <div class="meal">
            <div>
                <fieldset class="mealTypeSection">
                    <!-- breakfast logo -->
                    <img src="/Be-Healthy/style/icons/calorie/petit_dejeuner.svg" alt="Logo petit déjeuner">
                    <label>Petit-Déjeuner</label>
                    <a href="/Be-Healthy/meal/meal-selector.php?type=petit_dejeuner" class="btnAddMeal">+</a>
                </fieldset>
            </div>

            <div>
                <fieldset class="mealTypeSection">
                    <!-- lunch logo -->
                    <img src="/Be-Healthy/style/icons/calorie/dejeuner.svg" alt="Logo déjeuner">
                    <label>Déjeuner</label>
                    <a href="/Be-Healthy/meal/meal-selector.php?type=dejeuner" class="btnAddMeal">+</a>
                </fieldset>
            </div>

            <div>
                <fieldset class="mealTypeSection">
                    <!-- dinner logo -->
                    <img src="/Be-Healthy/style/icons/calorie/diner.svg" alt="Logo dîner">
                    <label>Dîner</label>
                    <a href="/Be-Healthy/meal/meal-selector.php?type=diner" class="btnAddMeal">+</a>
                </fieldset>
            </div>

            <div id="deleteMealField">
                <fieldset class="mealTypeSection">
                    <!-- bin logo -->
                    <img src="/Be-Healthy/style/icons/calorie/bin-pink.svg" alt="Logo supprimer">
                    <label>Supprimer repas</label>
                    <a href="/Be-Healthy/meal/meal-delete.php" class="btnSuppMeal">+</a>
                </fieldset>
            </div>
        </div>
    </main>
    <script src="/Be-Healthy/scripts/meal/date-navigation.js"></script>
<?php require_once __DIR__ . '/../includes/footer.php';?>