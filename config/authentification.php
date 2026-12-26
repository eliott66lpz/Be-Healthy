<?php
    if ( session_status() === PHP_SESSION_NONE ) session_start();

    function isConnected(): bool {
        return isset($_SESSION['user']['id']);
    }

    function isAdmin(): bool {
        return isConnected() && $_SESSION["isAdmin"] === true;
    }

    function requireLogin(): void {
        if( !isConnected() ){
            header("Location: /Be-Healthy/login.php");
            exit(0);
        }
    }

    function requireAdmin(): void {
        if( !isAdmin() ) {
            header("Location: /Be-Healthy/login.php");
            exit(0);
        }
    }

    function getUser() : int {
        return $_SESSION['user']['id'] ?? null;
    }
?>