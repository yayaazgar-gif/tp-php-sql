<?php
// TP 03 — CHAT : renvoie le fil de discussion (les N messages les plus récents, ordre chronologique).
// Ce fichier est inclus par index.php ET appelé seul par JavaScript (fetch) pour l'actualisation.
require_once __DIR__ . '/../config/db.php';

const NB_MESSAGES = 20; // limitation aux N plus récents

// Sous-requête : on prend les 20 derniers, puis on les remet dans l'ordre chronologique.
$stmt = $pdo->prepare(
    'SELECT * FROM (
        SELECT id, pseudo, contenu, date_envoi FROM messages ORDER BY id DESC LIMIT ?
     ) AS derniers ORDER BY id ASC'
);
$stmt->bindValue(1, NB_MESSAGES, PDO::PARAM_INT);
$stmt->execute();
$messages = $stmt->fetchAll();

if (!$messages) {
    echo '<p>Aucun message pour le moment. Lancez la discussion !</p>';
}
foreach ($messages as $m) {
    $heure = date('d/m/Y H:i:s', strtotime($m['date_envoi']));
    // Tout ce qui vient des utilisateurs est échappé (anti-XSS).
    echo '<div class="msg"><span class="heure">[' . e($heure) . ']</span> <strong>'
        . e($m['pseudo']) . ' :</strong> ' . nl2br(e($m['contenu'])) . '</div>';
}
