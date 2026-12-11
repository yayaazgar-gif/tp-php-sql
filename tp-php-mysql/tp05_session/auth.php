<?php
// TP 05 — SESSION : à inclure en haut de chaque page privée.
// Redirige automatiquement les visiteurs non connectés vers la page de login.
session_start();

if (empty($_SESSION['utilisateur_id'])) {
    header('Location: login.php');
    exit;
}
