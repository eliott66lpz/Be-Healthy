const btnFavorites = document.querySelectorAll('.btnFavorite');

const btnSelectMeals = document.querySelectorAll('.btnSelectMeal');
const btnClosePopup = document.querySelector('#btnClosePopup');
const popup = document.querySelector('#popupAddMeal');

const PATH_TOGGLE_FAVORITE = '/Be-Healthy/meal/toggle-favorite.php';
const PATH_IMG = '/Be-Healthy/style/icons/calorie/favorite';

btnFavorites.forEach((btn) => {
    btn.addEventListener('click', async (event) => {
        const favorite = btn.dataset.pressed !== 'true';
        const idMeal = btn.closest('details').querySelector('.btnSelectMeal').value;

        if ( !idMeal ) return;

        const formData = new FormData();
        formData.append('idMeal', idMeal);
        formData.append('favorite', favorite);

        try {
            const response = await fetch(PATH_TOGGLE_FAVORITE, {
                method: 'POST',
                body: formData
            });

            if ( !response.ok ) {
                console.log("Erreur durant la mise à jour du favoris : " + response.status);
                return;
            }
        } catch(error){
            console.log("Erreur durant la mise à jour du favoris : " + error);
            return;
        }

        // favorites.php
        if ( document.getElementById('mealFavorite') ) {
            window.location.reload();
            return;
        }

        // meal-selector.php
        btn.dataset.pressed = favorite;
        if ( favorite ) {
            btn.querySelector('img').src = PATH_IMG + '-fill' + '.svg';
        } else {
            btn.querySelector('img').src = PATH_IMG + '.svg';
        }

    });
});

if ( popup ) {
    btnSelectMeals.forEach((btn) => {
        btn.addEventListener('click', () => {
            // Infos du repas sélectionné
            const mealGroup = btn.closest('.mealGroup');
            const mealInfos = btn.closest('details');

            // Type du repas et son img
            const clonedMealType = mealGroup.querySelector('.mealType').cloneNode(true);
            const popupMealType = popup.querySelector('.popupMealType');

            // réinitialiser le contenu
            popupMealType.textContent = '';

            // List figée != dynamique => la réindexation supprime des elt de la liste initiale
            const elementsTypeList = Array.from(clonedMealType.childNodes);

            // insérer les (nouveaux) éléments
            elementsTypeList.forEach((child) => {
                popupMealType.appendChild(child);
            });

            // Nom & kcal
            const popupMealName = popup.querySelector('.popupMealName');
            const popupMealKcal = popup.querySelector('.popupMealKcal');

            popupMealName.textContent = mealInfos.querySelector('.mealName').textContent;
            popupMealKcal.textContent = mealInfos.querySelector('.mealKcal').textContent;

            // Ingrédients
            const popupMealIngredients = popup.querySelector('.mealIngredients');
            const ingredients = mealInfos.querySelector('.mealIngredients').cloneNode(true);

            // réinitialiser le contenu
            popupMealIngredients.textContent = '';

            // List figée != dynamique => la réindexation supprime des elt de la liste initiale
            const ingredientsList = Array.from(ingredients.childNodes);

            // insérer les (nouveaux) ingrédients
            ingredientsList.forEach((child) => {
                popupMealIngredients.appendChild(child);
            });

            // Valeurs transmises par le form
            popup.querySelector('.popupInputIdMeal').value = btn.value;
            popup.querySelector('.popupInputMealType').value = mealGroup.querySelector('.inputMealType').value;


            popup.showModal();
        });
    });

    btnClosePopup.addEventListener('click', () => {
        popup.close();

        if ( document.querySelector('.meal-history .date-navigation') ) {
            // date-nav history.php doit se màj avec date sélectionnée dans pop-up
            window.location.reload();
        }

    });
}