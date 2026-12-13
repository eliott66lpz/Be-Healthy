<?php require_once __DIR__ . '/../config/init.php';
    requireLogin();

    $mealsType = [
        'petit_dejeuner' => 'Petit-Déjeuner',
        'dejeuner' => 'Déjeuner',
        'diner' => 'Dîner'
    ];

    //$mealsConsume = getMealsConsume();

?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

    <main id="mealDeleter" class="meal-deleter">
        <header class="deleteMealHeader">
            <h2 class="deleteMealTitle">Supprimer un repas</h2>
            <a href="/Be-Healthy/meal/calorie.php" class="btnCloseDeleterSelector">X</a>
        </header>

        <div class="date-navigation" id="dateNav">
            <button type="button" id="btnPrevious" data-day="-1" aria-label="Bouton jour précédent"><</button>
            <span class="dateText-nav"></span>
            <button type="button" id="btnNext" data-day="+1" aria-label="Bouton jour suivant">></button>
        </div>

        <section class="mealsMenu">
            <form method="POST" action="">
                <?php foreach ($mealsType as $key => $type ): ?>
                    <?php $meal = $mealsConsume[$key] ?? null; ?>

                    <div class="mealItem <?= $meal === null ? 'mealItem--empty' : '' ?>" >
                        <?php if ($meal === null ): ?>
                            <!-- lunch logo -->
                            <img class="mealIcon" src="/Be-Healthy/style/icons/calorie/<?=$key?>.svg" alt="Logo <?=$type?>">
                            <span class="mealType"><?= htmlspecialchars($type) ?></span>
                            <span class="mealEmptyText">Aucun repas complété.</span>
                        <?php else: ?>
                            <details class="mealDetails">
                                <summary class="mealSummary">
                                    <img class="mealIcon" src="/Be-Healthy/style/icons/calorie/<?=$key?>.svg" alt="Logo <?=$type?>">

                                    <span class="mealHeader">
                                        <span class="mealType"><?= htmlspecialchars($type) ?></span>
                                        <span class="mealKcal">Consommé : <?= (int) $meal['calories'] ?> kcal</span>
                                    </span>

                                </summary>

                                <p class="mealName"><?= htmlspecialchars($meal['nom']) ?></p>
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

                            <button type="submit" name="idMeal" value="<?= (int) $meal['id'] ?>" class="btnDeleteMeal" aria-label="Supprimer le repas">
                                <img src="/Be-Healthy/style/icons/calorie/bin.svg" alt="Logo de suppression d'un repas">
                            </button>

                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </form>
        </section>
    </main>
    <script src="/Be-Healthy/scripts/meal/date-navigation.js"></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

