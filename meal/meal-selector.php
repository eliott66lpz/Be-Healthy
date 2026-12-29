<?php require_once __DIR__ . '/../config/init.php';
    requireLogin();

    // modif allowedTypes (changer en mealsType)
    $allowedTypes = ['petit_dejeuner', 'dejeuner', 'diner'];
    $date = getSessionDate();

    $mealsType = [
        'petit_dejeuner' => 'Petit-Déjeuner',
        'dejeuner' => 'Déjeuner',
        'diner' => 'Dîner'
    ];

    $type = $_GET['type'] ?? '';
    if ( !in_array($type, $allowedTypes, true) ) {
        header("Location: calorie.php");
        exit(0);
    }
    $idUser = getUser();
    $favoritesMeals = getFavoritesMealsFromUser($idUser);
    $favoritesMealsId = array_column($favoritesMeals, 'id_repas', null);

    $mealsUnformatted = getMealsFromType($type);
    $meals = formatMealsInfo($mealsUnformatted);

    foreach ( $meals as &$meal ) {
        $meal['favorites'] = (string) in_array($meal['id'], $favoritesMealsId);
    }
    unset($meal); // référence reste active sur dernier élément du tableau
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/popupAddMeal.php'; ?>

    <main id="mealSelector" class="meal-selector">
        <header class="mealPageHeader">
            <h2 class="mealPageTitle">Choisir mon repas</h2>
            <a href="/Be-Healthy/meal/calorie.php" class="btnCloseMealPage">X</a>
        </header>

        <div class="mealSelectorActions">
            <a href="/Be-Healthy/meal/favorites.php" id="btnFavoriteMeals" class="mealSelectorSidebar">
                <img src="/Be-Healthy/style/icons/calorie/favorite-fill.svg" alt="Logo repas favoris" class="mealSelectorSidebarIcon">
                <span>FAVORIS</span>
            </a>
            <a href="/Be-Healthy/meal/history.php" type="button" id="btnHistoryMeals" class="mealSelectorSidebar">
                <img src="/Be-Healthy/style/icons/calorie/history.svg" alt="Logo repas favoris" class="mealSelectorSidebarIcon">
                <span>HISTORIQUE</span>
            </a>
        </div>

        <label class="mealSelectorSidebar mealSelectorSidebar--search" for="searchMeal">
            <img src="/Be-Healthy/style/icons/calorie/search.svg" alt="Loupe de recherche" class="mealSelectorSidebarIcon">
            <input type="search" id="searchMeal" placeholder="Rechercher un repas"/>
        </label>

        <div class="mealGroup">

            <h3 class="mealType">
                <img class="mealIcon" src="/Be-Healthy/style/icons/calorie/<?=$type?>.svg" alt="Logo <?=$type?>">
                <p><?= $mealsType[$type] ?></p>
            </h3>

            <!-- Srollable menu -->
            <section class="mealsMenu">
                <h3 class="mealsMenuTitle">Choisir mon repas</h3>

                <form method="POST" action="/Be-Healthy/meal/calorie.php">
                    <input type="hidden" name="type_repas" value="<?= htmlspecialchars($type); ?>" class="inputMealType">

                    <ul class="mealsScrollMenu">
                        <?php foreach ($meals as $meal): ?>
                            <li class="visible">
                                <details class="mealItem">
                                    <summary class="mealSummary">
                                        <button type="button" class="btnFavorite" data-pressed="<?= empty($meal['favorites']) ? 'false' : 'true' ?>">
                                            <img src="/Be-Healthy/style/icons/calorie/<?= empty($meal['favorites']) ? 'favorite' : 'favorite-fill'?>.svg" alt="Logo repas favoris">
                                        </button>

                                        <span class="mealName"><?= htmlspecialchars($meal['nom']) ?></span>

                                        <button type="button" name="idMeal" value="<?= (int) $meal['id'] ?>" class="btnSelectMeal">+</button>
                                    </summary>

                                    <span class="mealKcal">Consommé : <?= (int) $meal['total']['calories'] ?> kcal</span>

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
        </div>
    </main>
    <script src="/Be-Healthy/scripts/meal/meal-selector.js"></script>
    <script src="/Be-Healthy/scripts/meal/favorites.js"></script>
    <script src="/Be-Healthy/scripts/meal/date-navigation.js"></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

