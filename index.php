<?php require_once __DIR__ . '/config/init.php';
    requireLogin();
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>
    <h1>Accueil</h1>

    <section id="cld">
        <section id="enTeteCld">
            <h1 id="cldT">JANVIER</h1>
            <section id="avantEtApres">
                <button id="avant" class="cldBtn"><</button>
                <button id="apres" class="cldBtn">></button>
            </section>
        </section>

        <section id="cldBoite">
            <div id="jours">
                <div class="jours">lun</div>
                <div class="jours">mar</div>
                <div class="jours">mer</div>
                <div class="jours">jeu</div>
                <div class="jours">ven</div>
                <div class="jours">sam</div>
                <div class="jours">dim</div>
            </div>

            <div id="semaine1" class="semaine">
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
            </div>

            <div id="semaine2" class="semaine">
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
            </div>

            <div id="semaine3" class="semaine">
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
            </div>

            <div id="semaine4" class="semaine">
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
            </div>

            <div id="semaine5" class="semaine">
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
            </div>

            <div id="semaine6" class="semaine">
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
                <div class="jours"></div>
            </div>
        </section>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>