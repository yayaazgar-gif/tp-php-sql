<?php
// TP 05 — SESSION : déconnexion complète.
session_start();

session_unset(); // 1) vide toutes les variables de session

// 2) supprime le cookie de session côté navigateur
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}

session_destroy(); // 3) détruit la session côté serveur

header('Location: login.php');
exit;
