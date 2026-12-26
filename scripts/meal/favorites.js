const btnFavorites = document.querySelectorAll('.btnFavorite');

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