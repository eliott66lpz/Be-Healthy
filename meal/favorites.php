<?php require_once __DIR__ . '/../config/init.php';
    requireLogin();
    $idUser = getUser();
    $date = getSessionDate();

    $mealsType = [
        'petit_dejeuner' => 'Petit-Déjeuner',
        'dejeuner' => 'Déjeuner',
        'diner' => 'Dîner'
    ];

    $mealsByType = [];
    if ( !empty($idUser) ) {
        $favoritesMealsUnformatted = getFavoritesMealsFromUser($idUser);
        $mealsFavorites = formatMealsInfo($favoritesMealsUnformatted, 'id_repas');

        foreach ( $mealsFavorites as $meal ) {
            $mealsByType[$meal['type']][] = $meal;
        }
    }
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/popupAddMeal.php'; ?>

    <main id="mealFavorite" class="meal-favorite">
        <header class="mealPageHeader">
            <h2 class="mealPageTitle">FAVORIS</h2>
            <a href="/Be-Healthy/meal/calorie.php" class="btnCloseMealPage">X</a>
        </header>

        <?php if ( isset($confirmUnsetFavorite) ):?>
            <p id="confirmationMsg"><?=$confirmUnsetFavorite?></p>
        <?php endif; ?>

        <section class="mealsMenu">
            <?php foreach ( $mealsType as $key => $type ): ?>
                <form method="POST" action="" class="mealGroup">
                    <input type="hidden" name="type_repas" value="<?= $key ?>" class="inputMealType">

                    <h3 class="mealType">
                        <img class="mealIcon" src="/Be-Healthy/style/icons/calorie/<?=$key?>.svg" alt="Logo <?=$type?>">
                        <?= htmlspecialchars($type) ?>
                    </h3>

                    <?php if ( empty($mealsByType[$key]) ): ?>
                        <span class="mealEmptyText">Aucun repas en favoris.</span>
                    <?php else: ?>
                        <span class="nbMealFav">Nombre de repas favoris : <?= count($mealsByType[$key]) ?></span>

                        <?php foreach ( $mealsByType[$key] as $meal ): ?>
                            <details>
                                <summary class="mealSummary">
                                    <button type="button" class="btnFavorite" data-pressed="true">
                                        <img src="/Be-Healthy/style/icons/calorie/favorite-fill.svg" alt="Logo repas favoris">
                                    </button>

                                    <span class="mealHeader">
                                        <span class="mealName"><?= htmlspecialchars($meal['nom']) ?></span>

                                        <span class="mealKcal">Consommé : <?= (int) $meal['total']['calories'] ?> kcal</span>
                                    </span>
                                    <button type="button" name="idMeal" value="<?= (int) $meal['id'] ?>"
                                            class="btnSelectMeal" aria-label="Choisir le repas">
                                        +
                                    </button>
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

                        <?php endforeach; ?>

                    <?php endif; ?>

                </form>
            <?php endforeach; ?>
        </section>
    </main>
    <script src="/Be-Healthy/scripts/meal/favorites.js"></script>
    <script src="/Be-Healthy/scripts/meal/date-navigation.js"></script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
