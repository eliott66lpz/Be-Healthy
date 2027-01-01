<?php require_once __DIR__ . '/../config/init.php'; ?>
<?php
    requireLogin();

    if ( $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idMeal']) ) {
        $allowedTypes = ['petit_dejeuner', 'dejeuner', 'diner'];
        $type = $_POST['type_repas'] ?? null;
        $idUser = $_SESSION['user']['id'] ?? null;
        $date = date(FORMAT_DB);
        $mealId = (int) $_POST['idMeal'];

        if ( isConnected() && isset($date) && isset($mealId) && in_array($type, $allowedTypes, true) ){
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
        <div class="meal">
            <div>
                <fieldset>
                    <!-- breakfast logo -->
                    <img src="/Be-Healthy/style/icons/calorie/breakfast.svg" alt="Logo petit déjeuner">
                    <label>Petit-Déjeuner</label>
                    <a href="/Be-Healthy/meal/meal-selector.php?type=petit_dejeuner" class="btnAddMeal">+</a>
                </fieldset>
            </div>

            <div>
                <fieldset>
                    <!-- lunch logo -->
                    <img src="/Be-Healthy/style/icons/calorie/lunch.svg" alt="Logo déjeuner">
                    <label>Déjeuner</label>
                    <a href="/Be-Healthy/meal/meal-selector.php?type=dejeuner" class="btnAddMeal">+</a>
                </fieldset>
            </div>

            <div>
                <fieldset>
                    <!-- dinner logo -->
                    <img src="/Be-Healthy/style/icons/calorie/dinner.svg" alt="Logo dîner">
                    <label>Dîner</label>
                    <a href="/Be-Healthy/meal/meal-selector.php?type=diner" class="btnAddMeal">+</a>
                </fieldset>
            </div>
        </div>



    </main>

<?php require_once __DIR__ . '/../includes/footer.php';?>