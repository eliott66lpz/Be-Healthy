
const searchInput = document.getElementById('searchMeal');
const mealItems = document.querySelectorAll('.mealsScrollMenu > li');
const noResultText = document.getElementById('noMealResult');
const btnFavorites = document.querySelectorAll('.btnFavorite');

const PATH_TOGGLE_FAVORITE = '/Be-Healthy/meal/toggle-favorite.php';
const PATH_IMG = '/Be-Healthy/style/icons/calorie/favorite';

// Supprimer les accents
function format(text) {
    return text.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
}

searchInput.addEventListener('input', () => {
    const inputMeal = format(searchInput.value);
    let countElements = 0;

    mealItems.forEach((item) => {
        const mealName = format(item.querySelector('.mealName').textContent);
        const match = mealName.includes(inputMeal);

        item.classList.toggle('visible', match);
        if (match) countElements++;

    });
    noResultText.classList.toggle('visible', countElements === 0);
});

btnFavorites.forEach((btn) => {
    btn.addEventListener('click', async (event) => {
        const favorite = btn.dataset.pressed !== 'true';
        const idMeal = btn.closest('.mealItem').querySelector('.btnSelectMeal').value;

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

        btn.dataset.pressed = favorite;
        if ( favorite ){
            btn.querySelector('img').src = PATH_IMG + '-fill' + '.svg';
        } else {
            btn.querySelector('img').src = PATH_IMG + '.svg';
        }

    });
});