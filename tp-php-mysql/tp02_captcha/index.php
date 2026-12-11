<?php
// TP 02 — CAPTCHA : code alphanumérique aléatoire stocké en session et vérifié avant traitement.
session_start();

// Génère un nouveau code et le stocke en session.
function genererCaptcha(int $longueur = 6): void
{
    // Caractères ambigus retirés (0/O, 1/l/I) pour rester lisible.
    $caracteres = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
    $code = '';
    for ($i = 0; $i < $longueur; $i++) {
        $code .= $caracteres[random_int(0, strlen($caracteres) - 1)]; // aléatoire sécurisé
    }
    $_SESSION['captcha'] = $code;
}

function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

$erreur = '';
$succes = '';
$nom = '';
$messageSaisi = '';

// Bouton de rafraîchissement : nouveau défi.
if (isset($_GET['rafraichir'])) {
    genererCaptcha();
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $messageSaisi = trim($_POST['message'] ?? '');
    $reponse = $_POST['captcha'] ?? '';
    $attendu = $_SESSION['captcha'] ?? '';

    // 1) On vérifie D'ABORD le captcha (comparaison stricte, sensible à la casse).
    if ($attendu === '' || !hash_equals($attendu, $reponse)) {
        $erreur = 'Code de vérification incorrect. Un nouveau code a été généré.';
    } elseif ($nom === '' || $messageSaisi === '') {
        $erreur = 'Veuillez remplir tous les champs.';
    } else {
        // 2) Captcha correct : on traite le formulaire.
        $succes = 'Merci ' . $nom . ', votre message a bien été envoyé.';
        $nom = $messageSaisi = '';
    }
    // Dans tous les cas le code est à usage unique : on le renouvelle.
    genererCaptcha();
}

// Premier affichage : il faut un code.
if (empty($_SESSION['captcha'])) {
    genererCaptcha();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP 02 — CAPTCHA</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <p><a href="../">← Accueil</a></p>
    <h1>TP 02 — Formulaire protégé par CAPTCHA</h1>

    <?php if ($succes): ?><div class="succes"><?= e($succes) ?></div><?php endif; ?>
    <?php if ($erreur): ?><div class="erreur"><?= e($erreur) ?></div><?php endif; ?>

    <div class="card">
        <form method="post" autocomplete="off">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="<?= e($nom) ?>" required>

            <label for="message">Message</label>
            <textarea id="message" name="message" rows="3" required><?= e($messageSaisi) ?></textarea>

            <label for="captcha">Recopiez le code (majuscules et minuscules comptent)</label>
            <div>
                <span class="captcha"><?= e($_SESSION['captcha']) ?></span>
                <a class="btn btn-gris" href="?rafraichir=1" title="Générer un nouveau code">↻ Nouveau code</a>
            </div>
            <input type="text" id="captcha" name="captcha" required style="margin-top:10px">

            <button type="submit">Envoyer</button>
        </form>
    </div>
</div>
</body>
</html>
