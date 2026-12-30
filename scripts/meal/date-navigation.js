const MONTHS = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];
const PATH_SET_DATE = '/Be-Healthy/meal/set-date.php';

function initDateNav(nav) {
    const label = nav.querySelector('.dateText-nav');

    // Récupère le jour actuel (à 00:00)
    let currentDate;
    if (nav.dataset.date) {
        currentDate = new Date(nav.dataset.date);
    } else {
        currentDate = new Date();
    }
    currentDate.setHours(0, 0, 0, 0);

    function isToday(d) {
        return (d.toDateString() === new Date().toDateString());
    }

    // renvoi la date sous le format : AAAA-MM-DD (où MM et DD = 01 et non 1)
    function formatToSql(d) {
        return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
    }

    function updateDate(date) {
        const dateToString = `${date.getDate()} ${MONTHS[date.getMonth()]} ${date.getFullYear()}`;
        label.textContent = isToday(date) ? `AUJOURD'HUI, ${dateToString}` : dateToString;
    }

    nav.addEventListener('click', async (event) => {
        const btn = event.target.closest('button[data-day]');

        if (!btn) return;

        const newDate = new Date(currentDate);
        newDate.setDate(currentDate.getDate() + parseInt(btn.dataset.day));

        const formData = new FormData();
        formData.append('date', formatToSql(newDate));

        try {
            const response = await fetch(PATH_SET_DATE, {
                method: 'POST',
                body: formData
            });

            if (!response.ok) {
                console.log("Erreur durant l'envoi de la nouvelle date : " + response.status);
                return;
            }
        } catch (error) {
            console.log("Erreur durant l'envoi de la nouvelle date : " + error);
            return;
        }

        currentDate = newDate;
        updateDate(currentDate);
        if (nav.dataset.reload !== 'false') {
            window.location.reload();
        }
    });

    updateDate(currentDate);
}
document.querySelectorAll('.date-navigation').forEach((nav) => {
    initDateNav(nav);
});
