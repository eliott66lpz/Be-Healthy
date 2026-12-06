<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION['user'] ??= ['id' => 5];

require_once __DIR__ . '/../database/functions_database.php';

$faqs = [
        [
                'question' => 'Comment fonctionnent les couleurs du calendrier ?',
                'reponse'  => 'Chaque couleur indique votre régularité : Vert pour une séance effectuée, Orange pour une séance non terminée, Rouge pour une séance prévue mais non commencée, et Gris pour un jour de repos.'
        ],
        [
                'question' => 'Comment trouver un exercice pour un muscle précis ?',
                'reponse'  => 'Rendez-vous sur la page Entraînement : vous pouvez cliquer directement sur un muscle du corps humain interactif, utiliser la barre de recherche ou le menu déroulant pour afficher les séances et exercices associés.'
        ],
        [
                'question' => 'Puis-je créer mes propres séances ou repas ?',
                'reponse'  => 'Oui. Sur la page Entraînement, cliquez sur le bouton "+" d\'un exercice pour l\'ajouter à une séance existante ou en créer une nouvelle. Sur la page Calories, vous pouvez choisir un repas pré-enregistré ou créer le vôtre en ajoutant vos ingrédients.'
        ],
        [
                'question' => 'Comment gagner de l\'XP et monter de ligue ?',
                'reponse'  => 'Vous gagnez des points d\'expérience (XP) en validant vos objectifs quotidiens : séances de sport terminées, respect de l\'objectif calorique et hydratation.'
        ],
        [
                'question' => 'Comment connecter ma montre ou activer le compteur de pas ?',
                'reponse'  => 'Allez dans Paramètres > Connectivité pour ajouter un appareil (montre, balance...) ou activer l\'autorisation de comptage des pas via votre téléphone.'
        ],
        [
                'question' => 'Comment modifier mon mot de passe ou supprimer mon compte ?',
                'reponse'  => 'Ces deux options sont accessibles directement depuis Paramètres > Confidentialité.'
        ]
];

$recherche = trim($_GET['q'] ?? '');
if ($recherche !== '') {
    $faqs = array_filter($faqs, function ($item) use ($recherche) {
        return stripos($item['question'], $recherche) !== false
                || stripos($item['reponse'], $recherche) !== false;
    });
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $userId = $_SESSION['user']['id'] ?? null;
    $categorie = $_POST['categorie'];
    $question = $_POST['question'];

    if(!empty($categorie) && !empty($question) && !empty($userId)){
        addQuestion($userId, $categorie, $question);

        header('Location: ' . $_SERVER['PHP_SELF']);
        exit();
    }
}

?>

<?php require_once('../includes/header.php'); ?>

    <div id="faq_body">
        <a href="parametres.php" class="btn-return">
            <img src="../style/icons/settings/return.svg" alt="Retour">
        </a>

        <h1>Aide & FAQ</h1>

        <form method="GET" class="faq-search">
            <input type="text" name="q" placeholder="Rechercher une question..." value="<?= htmlspecialchars($recherche) ?>">
            <button type="submit">Chercher</button>
        </form>

        <div class="faq-list">
            <?php if (empty($faqs)): ?>
                <p class="faq-empty">Aucune question ne correspond à votre recherche.</p>
            <?php else: ?>
                <?php foreach ($faqs as $faq): ?>
                    <details class="faq-item">
                        <summary><?= htmlspecialchars($faq['question']) ?></summary>
                        <p><?= htmlspecialchars($faq['reponse']) ?></p>
                    </details>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div id="faq_question">
            <h2>Poser une Question</h2>

            <form method="POST">
                <select name="categorie">
                    <option value="connexion">Question</option>
                    <option value="recommandation">Recommandations</option>
                    <option value="autre">Autre</option>
                </select>
                <textarea name="question" id="question" rows="3" placeholder="Écrivez votre message ici..."></textarea>
                <button type="submit">Envoyer</button>
            </form>
        </div>
    </div>

<?php require_once('../includes/footer.php'); ?>