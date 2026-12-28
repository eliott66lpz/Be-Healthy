
    <dialog id="popupAddMeal">
        <button type="button" id="btnClosePopup" class="btnCloseMealPage" aria-label="Fermer">X</button>

        <h3 class="popupMealType"></h3>
        <p class="popupMealName"></p>
        <p class="popupMealKcal"></p>
        <ul class="mealIngredients"></ul>

        <div class="date-navigation" id="dateNav" data-date="<?= $date ?>" data-reload="false">
            <button type="button" id="btnPrevious" data-day="-1" aria-label="Bouton jour précédent"><</button>
            <span class="dateText-nav"></span>
            <button type="button" id="btnNext" data-day="+1" aria-label="Bouton jour suivant">></button>
        </div>

        <form method="POST" action="/Be-Healthy/meal/calorie.php">
            <input type="hidden" name="idMeal" class="popupInputIdMeal">
            <input type="hidden" name="type_repas" class="popupInputMealType">

            <button type="submit" class="btnValidatePopup">Valider</button>
        </form>

    </dialog>
