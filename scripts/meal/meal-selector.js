
const searchInput = document.getElementById('searchMeal');
const mealItems = document.querySelectorAll('.mealsScrollMenu > li');
const noResultText = document.getElementById('noMealResult');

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