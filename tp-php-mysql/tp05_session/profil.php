<?php
// TP 05 — SESSION : espace membre privé avec affichage personnalisé.
require __DIR__ . '/auth.php';            // bloque l'accès si non connecté
require __DIR__ . '/../config/db.php';

$stmt = $pdo->prepare('SELECT identifiant, nom_complet, email, date_inscription FROM utilisateurs WHERE id = ?');
$stmt->execute([$_SESSION['utilisateur_id']]);
$profil = $stmt->fetch();

// Le compte a été supprimé entre-temps : on déconnecte.
if (!$profil) {
    header('Location: logout.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP 05 — Mon profil</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <p><a href="../">← Accueil</a></p>
    <h1>Bienvenue, <?= e($profil['nom_complet']) ?> 👋</h1>
    <div class="card">
        <h2>Mon profil</h2>
        <table>
            <tr><th>Identifiant</th><td><?= e($profil['identifiant']) ?></td></tr>
            <tr><th>Nom complet</th><td><?= e($profil['nom_complet']) ?></td></tr>
            <tr><th>E-mail</th><td><?= e($profil['email']) ?></td></tr>
            <tr><th>Inscrit le</th><td><?= e(date('d/m/Y à H:i', strtotime($profil['date_inscription']))) ?></td></tr>
        </table>
        <a class="btn btn-rouge" href="logout.php">Se déconnecter</a>
    </div>
</div>
</body>
</html>
