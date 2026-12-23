<?php require_once __DIR__ . '/../includes/header.php'; ?>
<link rel="stylesheet" href="page_entrainement.css">

<div class="mobile-frame">
    <span class="page-label">Page entraînements</span>

    <!-- Barre de recherche -->
    <div class="search-container">
        <input type="text" id="searchInput" placeholder="RECHERCHER UN MUSCLE OU EXERCICE">
    </div>

    <!-- Menus déroulants (Muscles, Séances, Exercices) -->
    <div class="dropdown-group">
        <select id="muscleSelect" class="pill-dropdown">
            <option value="">Muscles &#9660;</option>
            <option value="pectoraux">Pectoraux</option>
            <option value="epaules">Épaules</option>
            <option value="biceps">Biceps</option>
            <option value="triceps">Triceps</option>
            <option value="abdomen">Abdomen</option>
            <option value="dorsaux">Dorsaux</option>
            <option value="quadriceps">Quadriceps</option>
        </select>

        <select id="seanceSelect" class="pill-dropdown">
            <option value="">Séances &#9660;</option>
            <option value="pecs_triceps">Pecs & Triceps</option>
            <option value="haut_corps">Haut du Corps</option>
            <option value="core_abs">Core & Abs</option>
            <option value="leg_day">Leg Day</option>
        </select>

        <select id="exerciceSelect" class="pill-dropdown">
            <option value="">Exercices &#9660;</option>
            <option value="developpe_couche">Développé Couché</option>
            <option value="elevation_laterale">Élévation Latérale</option>
            <option value="pompes">Pompes</option>
            <option value="curl_biceps">Curl Biceps</option>
            <option value="dips">Dips</option>
            <option value="crunch">Crunch Abdominal</option>
            <option value="squat">Squat</option>
            <option value="tractions">Tractions</option>
        </select>
    </div>

    <!-- Muscle sélectionné -->
    <div class="muscle-badge">
        <span id="selectedMuscleName">ABDOMEN</span>
    </div>

    <!-- Visuel du corps humain -->
    <div class="body-wrapper">
        <img src="../pictures/corps.PNG" alt="Corps humain interactif" class="body-image">
    </div>

    <!-- Bouton VOIR SÉANCES -->
    <button id="btnVoirSeances" class="btn-primary-pill">VOIR SÉANCES</button>

    <!-- Fenêtre Pop-up -->
    <div id="popupModal" class="modal hidden">
        <div class="modal-content">
            <button id="closeModalBtn" class="close-btn">&times;</button>
            <h3 id="modalTitle">Titre</h3>
            <div id="modalBody"></div>
            <button id="btnFavori" class="btn-favori">☆ Ajouter aux favoris</button>
        </div>
    </div>

    <script src="script.js"></script>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</div>