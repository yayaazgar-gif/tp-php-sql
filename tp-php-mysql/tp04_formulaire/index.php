<?php
// TP 04 — FORMULAIRE : inscription avec validation et assainissement côté serveur.

function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); // protection XSS
}

$valeurs = ['nom' => '', 'email' => '', 'telephone' => '', 'age' => ''];
$erreurs = [];
$valide = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ----- Récupération et nettoyage -----
    $valeurs['nom']       = trim((string) filter_input(INPUT_POST, 'nom', FILTER_UNSAFE_RAW));
    $valeurs['email']     = trim((string) filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $valeurs['telephone'] = trim((string) filter_input(INPUT_POST, 'telephone', FILTER_UNSAFE_RAW));
    $valeurs['age']       = trim((string) filter_input(INPUT_POST, 'age', FILTER_UNSAFE_RAW));
    $motDePasse   = (string) ($_POST['mot_de_passe'] ?? '');
    $confirmation = (string) ($_POST['confirmation'] ?? '');
    $conditions   = isset($_POST['conditions']);

    // ----- Nom : obligatoire, lettres / espaces / tirets / apostrophes -----
    if ($valeurs['nom'] === '') {
        $erreurs['nom'] = 'Le nom est obligatoire.';
    } elseif (!preg_match("/^[\p{L}][\p{L} '-]{1,49}$/u", $valeurs['nom'])) {
        $erreurs['nom'] = 'Le nom doit contenir 2 à 50 lettres (espaces, tirets et apostrophes autorisés).';
    }

    // ----- E-mail : obligatoire + format -----
    if ($valeurs['email'] === '') {
        $erreurs['email'] = "L'adresse e-mail est obligatoire.";
    } elseif (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "Le format de l'adresse e-mail est invalide.";
    }

    // ----- Téléphone : 10 chiffres commençant par 0, ou +212 suivi de 9 chiffres -----
    if ($valeurs['telephone'] === '') {
        $erreurs['telephone'] = 'Le téléphone est obligatoire.';
    } elseif (!preg_match('/^(0|\+212)[5-7][0-9]{8}$/', str_replace(' ', '', $valeurs['telephone']))) {
        $erreurs['telephone'] = 'Format attendu : 0612345678 ou +212612345678.';
    }

    // ----- Âge : entier entre 16 et 99 -----
    $age = filter_var($valeurs['age'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 16, 'max_range' => 99]]);
    if ($valeurs['age'] === '') {
        $erreurs['age'] = "L'âge est obligatoire.";
    } elseif ($age === false) {
        $erreurs['age'] = "L'âge doit être un nombre entier entre 16 et 99.";
    }

    // ----- Mot de passe : robustesse -----
    if ($motDePasse === '') {
        $erreurs['mot_de_passe'] = 'Le mot de passe est obligatoire.';
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/', $motDePasse)) {
        $erreurs['mot_de_passe'] = 'Au moins 8 caractères avec une majuscule, une minuscule, un chiffre et un caractère spécial.';
    }

    if ($confirmation !== $motDePasse) {
        $erreurs['confirmation'] = 'Les deux mots de passe ne correspondent pas.';
    }

    if (!$conditions) {
        $erreurs['conditions'] = 'Vous devez accepter les conditions.';
    }

    // Les valeurs saisies sont conservées dans $valeurs et réaffichées (échappées) dans le formulaire.
    $valide = !$erreurs;
}

// Affiche l'erreur d'un champ juste en dessous de celui-ci.
function erreurChamp(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ]) ? '<div class="erreur-champ">' . e($erreurs[$champ]) . '</div>' : '';
}
function classe(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ]) ? 'class="invalide"' : '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP 04 — FORMULAIRE</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <p><a href="../">← Accueil</a></p>
    <h1>TP 04 — Formulaire d'inscription</h1>

    <?php if ($valide): ?>
        <div class="succes">Inscription validée !</div>
        <div class="card">
            <h2>Récapitulatif</h2>
            <!-- Toutes les données affichées passent par htmlspecialchars(). Le mot de passe n'est jamais affiché. -->
            <table>
                <tr><th>Nom</th><td><?= e($valeurs['nom']) ?></td></tr>
                <tr><th>E-mail</th><td><?= e($valeurs['email']) ?></td></tr>
                <tr><th>Téléphone</th><td><?= e($valeurs['telephone']) ?></td></tr>
                <tr><th>Âge</th><td><?= e($valeurs['age']) ?> ans</td></tr>
                <tr><th>Mot de passe</th><td>•••••••• (non affiché)</td></tr>
            </table>
            <a class="btn" href="index.php">Nouvelle inscription</a>
        </div>
    <?php else: ?>
        <?php if ($erreurs): ?><div class="erreur">Le formulaire contient <?= count($erreurs) ?> erreur(s).</div><?php endif; ?>
        <div class="card">
            <!-- novalidate : on désactive la validation du navigateur pour démontrer la validation serveur -->
            <form method="post" novalidate>
                <label for="nom">Nom complet *</label>
                <input type="text" id="nom" name="nom" value="<?= e($valeurs['nom']) ?>" <?= classe($erreurs, 'nom') ?>>
                <?= erreurChamp($erreurs, 'nom') ?>

                <label for="email">E-mail *</label>
                <input type="email" id="email" name="email" value="<?= e($valeurs['email']) ?>" <?= classe($erreurs, 'email') ?>>
                <?= erreurChamp($erreurs, 'email') ?>

                <label for="telephone">Téléphone *</label>
                <input type="tel" id="telephone" name="telephone" value="<?= e($valeurs['telephone']) ?>" <?= classe($erreurs, 'telephone') ?>>
                <?= erreurChamp($erreurs, 'telephone') ?>

                <label for="age">Âge *</label>
                <input type="text" id="age" name="age" value="<?= e($valeurs['age']) ?>" <?= classe($erreurs, 'age') ?>>
                <?= erreurChamp($erreurs, 'age') ?>

                <!-- Les mots de passe ne sont jamais réaffichés, même en cas d'erreur -->
                <label for="mot_de_passe">Mot de passe *</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" <?= classe($erreurs, 'mot_de_passe') ?>>
                <?= erreurChamp($erreurs, 'mot_de_passe') ?>

                <label for="confirmation">Confirmer le mot de passe *</label>
                <input type="password" id="confirmation" name="confirmation" <?= classe($erreurs, 'confirmation') ?>>
                <?= erreurChamp($erreurs, 'confirmation') ?>

                <label style="font-weight:normal">
                    <input type="checkbox" name="conditions" <?= !empty($_POST['conditions']) ? 'checked' : '' ?>>
                    J'accepte les conditions d'utilisation *
                </label>
                <?= erreurChamp($erreurs, 'conditions') ?>

                <button type="submit">S'inscrire</button>
            </form>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
