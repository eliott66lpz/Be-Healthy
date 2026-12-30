<?php require_once __DIR__ . '/../config/init.php';
    requireLogin();
    $idUser = getUser();
    $date = getSessionDate();

    $mealsType = [
        'petit_dejeuner' => 'Petit-Déjeuner',
        'dejeuner' => 'Déjeuner',
        'diner' => 'Dîner'
    ];

    $mealsConsumeUnformatted = getMealsConsume($idUser, $date);
    $mealsConsume = formatMealsInfo($mealsConsumeUnformatted, 'id_conso');

    $favoritesMeals = getFavoriteMealsIds($idUser);
    $mealsConsume = markFavoriteMeals($mealsConsume, $favoritesMeals);

    // retourne le tableau réindexé par 'type' de repas (pas par id_conso)
    $mealsByType = array_column($mealsConsume, null, 'type');
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/popupAddMeal.php'; ?>

    <main class="meal-history">
        <header class="mealPageHeader">
            <h2 class="mealPageTitle">HISTORIQUE</h2>
            <a href="/Be-Healthy/meal/calorie.php" class="btnCloseMealPage">X</a>
        </header>

        <div class="date-navigation" data-date="<?= $date ?>">
            <button type="button" id="btnPrevious" data-day="-1" aria-label="Bouton jour précédent"><</button>
            <span class="dateText-nav"></span>
            <button type="button" id="btnNext" data-day="+1" aria-label="Bouton jour suivant">></button>
        </div>

        <section class="mealsMenu">
            <form method="POST" action="" class="mealGroup">
                <?php foreach ( $mealsType as $key => $type ): ?>
                    <?php $meal = $mealsByType[$key] ?? null; ?>
                    <input type="hidden" name="type_repas" value="<?= $key ?>" class="inputMealType">

                    <div class="mealItem <?= $meal === null ? 'mealItem--empty' : '' ?>" >
                        <?php if ($meal === null ): ?>
                            <img class="mealIcon" src="/Be-Healthy/style/icons/calorie/<?=$key?>.svg" alt="Logo <?=$type?>">
                            <span class="mealType"><?= htmlspecialchars($type) ?></span>
                            <span class="mealEmptyText">Aucun repas complété.</span>
                        <?php else: ?>
                            <details>
                                <summary class="mealSummary">
                                    <img class="mealIcon" src="/Be-Healthy/style/icons/calorie/<?=$key?>.svg" alt="Logo <?=$type?>">

                                    <span class="mealHeader">
                                            <span class="mealType"><?= htmlspecialchars($type) ?></span>
                                            <span class="mealKcal">Consommé : <?= (int) $meal['total']['calories'] ?> kcal</span>
                                    </span>

                                    <button type="button" name="idMeal" value="<?= (int) $meal['id_repas'] ?>"
                                            class="btnSelectMeal" aria-label="Choisir le repas">
                                        +
                                    </button>
                                </summary>

                                <div class="mealTitleFav">
                                    <button type="button" class="btnFavorite" data-pressed="<?= empty($meal['favorite']) ? 'false' : 'true' ?>">
                                        <img src="/Be-Healthy/style/icons/calorie/<?= empty($meal['favorite']) ? 'favorite' : 'favorite-fill'?>.svg" alt="Logo repas favoris">
                                    </button>

                                    <p class="mealName"><?= htmlspecialchars($meal['nom']) ?></p>
                                </div>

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

                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </form>
        </section>
    </main>
    <script src="/Be-Healthy/scripts/meal/date-navigation.js"></script>
    <script src="/Be-Healthy/scripts/meal/favorites.js"></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

