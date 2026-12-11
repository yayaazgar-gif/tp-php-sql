<?php
// TP 03 — CHAT : choix du pseudo, envoi en POST, affichage des derniers messages.
session_start();
require __DIR__ . '/../config/db.php';

$erreur = '';

// Changer de pseudo.
if (isset($_GET['quitter'])) {
    unset($_SESSION['pseudo']);
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ----- Choix du pseudonyme -----
    if (isset($_POST['pseudo'])) {
        $pseudo = trim($_POST['pseudo']);
        if (preg_match('/^[\p{L}0-9_-]{2,30}$/u', $pseudo)) {
            $_SESSION['pseudo'] = $pseudo;
            header('Location: index.php');
            exit;
        }
        $erreur = 'Le pseudo doit contenir 2 à 30 lettres, chiffres, tirets ou underscores.';
    }

    // ----- Envoi d'un message -----
    if (isset($_POST['contenu']) && !empty($_SESSION['pseudo'])) {
        $contenu = trim($_POST['contenu']);
        if ($contenu === '') {
            $erreur = 'Le message est vide.';
        } elseif (mb_strlen($contenu) > 500) {
            $erreur = 'Le message ne doit pas dépasser 500 caractères.';
        } else {
            // Horodatage automatique : NOW() côté MySQL.
            $stmt = $pdo->prepare('INSERT INTO messages (pseudo, contenu, date_envoi) VALUES (?, ?, NOW())');
            $stmt->execute([$_SESSION['pseudo'], $contenu]);
            header('Location: index.php'); // évite le renvoi du message en rechargeant la page
            exit;
        }
    }
}

$pseudo = $_SESSION['pseudo'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP 03 — CHAT</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <p><a href="../">← Accueil</a></p>
    <h1>TP 03 — Mini-chat</h1>
    <?php if ($erreur): ?><div class="erreur"><?= e($erreur) ?></div><?php endif; ?>

    <?php if ($pseudo === ''): ?>
        <div class="card">
            <h2>Choisissez un pseudonyme</h2>
            <form method="post">
                <label for="pseudo">Pseudo</label>
                <input type="text" id="pseudo" name="pseudo" maxlength="30" required autofocus>
                <button type="submit">Entrer dans le salon</button>
            </form>
        </div>
    <?php else: ?>
        <div class="card">
            <p>Connecté en tant que <strong><?= e($pseudo) ?></strong> — <a href="?quitter=1">changer de pseudo</a></p>
            <div class="fil" id="fil"><?php require __DIR__ . '/messages.php'; ?></div>
            <button type="button" class="btn-gris" id="actualiser">↻ Actualiser</button>

            <form method="post">
                <label for="contenu">Votre message</label>
                <input type="text" id="contenu" name="contenu" maxlength="500" required autofocus autocomplete="off">
                <button type="submit">Envoyer</button>
            </form>
        </div>
        <script>
            // Actualisation automatique (toutes les 3 secondes) et manuelle du fil.
            const fil = document.getElementById('fil');
            async function actualiser() {
                const reponse = await fetch('messages.php');
                if (!reponse.ok) return;
                const enBas = fil.scrollTop + fil.clientHeight >= fil.scrollHeight - 20;
                fil.innerHTML = await reponse.text(); // le HTML est déjà échappé côté serveur
                if (enBas) fil.scrollTop = fil.scrollHeight;
            }
            document.getElementById('actualiser').addEventListener('click', actualiser);
            setInterval(actualiser, 3000);
            fil.scrollTop = fil.scrollHeight;
        </script>
    <?php endif; ?>
</div>
</body>
</html>
