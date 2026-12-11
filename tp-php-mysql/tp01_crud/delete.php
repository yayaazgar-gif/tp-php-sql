<?php
// TP 01 — CRUD : suppression (DELETE). Uniquement en POST, après confirmation côté navigateur.
session_start();
require __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $pdo->prepare('DELETE FROM etudiants WHERE id = ?');
        $stmt->execute([$id]);
        $_SESSION['message'] = $stmt->rowCount() ? "L'étudiant a bien été supprimé." : 'Étudiant introuvable.';
    }
}
header('Location: index.php');
exit;
