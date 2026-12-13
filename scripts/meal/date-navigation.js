
const MONTHS = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];
const nav = document.getElementById('dateNav');

// #dateNav .dateText-nav : récup le bon élément même s'il y a plusieurs 'dateText-nav'
const label = document.querySelector('#dateNav .dateText-nav');

// Récupère le jour actuel (à 00:00)
const currentDate = new Date();
currentDate.setHours(0,0,0,0);

const isToday = d => d.toDateString() === new Date().toDateString();

// renvoi la date sous le format : AAAA-MM-DD (où MM et DD = 01 et non 1)
const formatToSql = d =>
    `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;

function updateDate(date) {
    const dateToString = `${date.getDate()} ${MONTHS[date.getMonth()]} ${date.getFullYear()}`;
    label.textContent = isToday(date) ? `AUJOURD'HUI, ${dateToString}` : dateToString;
}

nav.addEventListener('click', (event) => {
    const btn = event.target.closest('button[data-day]');

    if(!btn) {
        return
    };

    currentDate.setDate(currentDate.getDate() + parseInt(btn.dataset.day));
    updateDate(currentDate);
});

updateDate(currentDate);