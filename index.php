<?php
require_once __DIR__ . '/config/init.php';
requireLogin();
require_once __DIR__ . '/includes/header.php';
?>
    <div id="index_body">
        <div class="calendar">
            <header>
                <h3></h3>
                <nav>
                    <button id="prev"></button>
                    <button id="next"></button>
                </nav>
            </header>
            <section>
                <ul class="days">
                    <li>Dim</li>
                    <li>Lun</li>
                    <li>Mar</li>
                    <li>Mer</li>
                    <li>Jeu</li>
                    <li>Ven</li>
                    <li>Sam</li>
                </ul>
                <ul class="dates"></ul>
            </section>
        </div>
    </div>

    <div id="infosCorps">
        <div id="marcheInfos">
            <div class="titleInfos">
                <img src="style/icons/index/runningMan.svg" alt="Marche">
                <h2>Marche</h2>
            </div>
            <div class="progress-bar">
                <div class="progress-fill marche" style="width: 19%;"></div>
            </div>
            <div class="gridChiffres">
                <p class="dayTotal">1872</p>
                <p class="percent">19%</p>
                <p class="dayGoal">/ 10 000 pas</p>
            </div>
        </div>

        <div id="caloriesInfos">
            <div class="titleInfos">
                <img src="style/icons/index/apple.svg" alt="Calories">
                <h2>Calories</h2>
            </div>
            <div class="progress-bar">
                <div class="progress-fill calories" style="width: 62%;"></div>
            </div>
            <div class="gridChiffres">
                <p class="dayTotal">1872</p>
                <p class="percent">62%</p>
                <p class="dayGoal">/ 3000 kcal</p>
            </div>
        </div>

        <div id="batterieCorporelleInfos">
            <div class="titleInfos">
                <img src="style/icons/index/batteryHeart.svg" alt="Batterie corporelle">
                <h2>Batterie Corporelle</h2>
            </div>
            <div class="progress-bar">
                <div class="progress-fill batterie" style="width: 64%;"></div>
            </div>
            <p id="bcChiffre">64 / 100</p>
        </div>

        <p id="expJ"><strong>EXP</strong> JOURNALIERE</p>

        <div id="expJournaliereInfos">
            <div class="xp-bar">
                <div class="xp-fill" style="width: 33%;"></div>
                <span class="xp-text">33% | 500 XP</span>
            </div>
        </div>
    </div>

    <script src="scripts/settings/calendar.js" defer></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>