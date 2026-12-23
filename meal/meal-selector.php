<?php require_once __DIR__ . '/../config/init.php';
    requireLogin();

    $allowedTypes = ['petit_dejeuner', 'dejeuner', 'diner'];
    $type = $_GET['type'] ?? '';
    if ( !in_array($type, $allowedTypes, true) ) {
        header("Location: calorie.php");
        exit;
    }

    $mealsUnformatted = getMealsFromType($type);
    $meals = formatMealsInfo($mealsUnformatted);

?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<main id="mealSelector" class="meal-selector">
    <header class="mealSelectorHeader">
        <h2 class="mealSelectorTitle">Choisir mon repas</h2>
        <a href="/Be-Healthy/meal/calorie.php" class="btnCloseMealSelector">X</a>
    </header>

    <div class="mealSelectorActions">
        <button type="button" id="btnFavoriteMeals" class="mealSelectorSidebar">
            <img src="/Be-Healthy/style/icons/calorie/favorite-fill.svg" alt="Logo repas favoris" class="mealSelectorSidebarIcon">
            <span>FAVORIS</span>
        </button>
        <button type="button" id="btnHistoryMeals" class="mealSelectorSidebar">
            <img src="/Be-Healthy/style/icons/calorie/history.svg" alt="Logo repas favoris" class="mealSelectorSidebarIcon">
            <span>HISTORIQUE</span>
        </button>
    </div>


    <label class="mealSelectorSidebar mealSelectorSidebar--search" for="searchMeal">
        <img src="/Be-Healthy/style/icons/calorie/search.svg" alt="Loupe de recherche" class="mealSelectorSidebarIcon">
        <input type="search" id="searchMeal" placeholder="Rechercher un repas"/>
    </label>

    <!-- Srollable menu -->
    <section class="mealsMenu">
        <h3 class="mealsMenuTitle">Choisir mon repas</h3>

        <form method="POST" action="/Be-Healthy/meal/calorie.php">
            <input type="hidden" name="type_repas" value="<?= htmlspecialchars($type); ?>">

            <ul class="mealsScrollMenu">
                <?php foreach ($meals as $meal): ?>
                    <li class="visible">
                        <details class="mealItem">
                            <summary class="mealSummary">
                                <button type="button" class="btnFavorite" data-pressed="<?= empty($meal['favorites']) ? 'false' : 'true' ?>">
                                    <img src="/Be-Healthy/style/icons/calorie/<?= empty($meal['favorites']) ? 'favorite' : 'favorite-fill'?>.svg" alt="Logo repas favoris">
                                </button>
                                <span class="mealName"><?= htmlspecialchars($meal['nom']) ?></span>
                                <button type="submit" name="idMeal" value="<?= $meal['id'] ?>" class="btnSelectMeal">+</button>
                            </summary>
                            <ul class="mealIngredients">
                                <?php forEach($meal['ingredients'] as $ingredient) : ?>
                                    <?php if( isset($ingredient['nomIngredient']) && isset($ingredient['quantite_g']) ) : ?>
                                        <li>
                                            <span><?= htmlspecialchars( $ingredient['nomIngredient'] )?></span>
                                            <span><?= $ingredient['quantite_g'] ?>g</span>
                                        </li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </ul>
                        </details>
                    </li>
                <?php endforeach; ?>
            </ul>
        </form>

        <p id="noMealResult">Aucun repas trouvé</p>
    </section>
</main>
<script src="/Be-Healthy/scripts/meal/meal-selector.js"></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

