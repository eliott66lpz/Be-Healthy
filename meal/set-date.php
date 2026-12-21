<?php require_once __DIR__ . '/../config/init.php';

    requireLogin();
    if( $_SERVER['REQUEST_METHOD'] !== 'POST' ) {
        http_response_code(405); // 'Method Not Allowed' => pas la bonne méthode
        exit(0);
    }

    $_SESSION['date'] = getValideDate($_POST['date'] ?? null);
    http_response_code(204); // 'No Content' => réussi et pas de contenu à renvoyer (date bien insérée en session)
