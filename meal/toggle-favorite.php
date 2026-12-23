<?php require_once __DIR__ . '/../config/init.php';
    requireLogin();

    if ( $_SERVER['REQUEST_METHOD'] !== 'POST' ){
        http_response_code(405);
        exit(0);
    }

    $idMeal = (int) ($_POST['idMeal'] ?? 0);
    $favorite = $_POST['favorite'] ?? '';
    if ( empty($idMeal)  || !in_array($favorite, ['true', 'false']) ) {
        http_response_code(400);
        exit(0);
    }

    $idUser = $_SESSION['user']['id'] ?? null;
    if ( $favorite === 'true' ) {
        setFavoriteMeal($idUser, $idMeal);
    } else {
        unsetFavoriteMeal($idUser, $idMeal);
    }
    http_response_code(204);



