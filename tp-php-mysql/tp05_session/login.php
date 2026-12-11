<?php
// TP 05 — SESSION : formulaire de connexion (identifiant + mot de passe haché).
session_start();
require __DIR__ . '/../config/db.php';

// Déjà connecté : inutile de repasser par le login.
if (!empty($_SESSION['utilisateur_id'])) {
    header('Location: profil.php');
    exit;
}

$erreur = '';
$identifiant = '';
$info = $_SESSION['info'] ?? '';
unset($_SESSION['info']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = trim($_POST['identifiant'] ?? '');
    $motDePasse  = (string) ($_POST['mot_de_passe'] ?? '');

    $stmt = $pdo->prepare('SELECT id, identifiant, nom_complet, mot_de_passe FROM utilisateurs WHERE identifiant = ?');
    $stmt->execute([$identifiant]);
    $utilisateur = $stmt->fetch();

    // password_verify() compare le mot de passe saisi avec le hachage stocké.
    if ($utilisateur && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
        session_regenerate_id(true); // nouvel identifiant de session (anti fixation de session)
        $_SESSION['utilisateur_id'] = $utilisateur['id'];
        $_SESSION['identifiant']    = $utilisateur['identifiant'];
        $_SESSION['nom_complet']    = $utilisateur['nom_complet'];
        header('Location: profil.php');
        exit;
    }
    // Message volontairement vague : on ne dit pas lequel des deux est faux.
    $erreur = 'Identifiant ou mot de passe incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP 05 — Connexion</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <p><a href="../">← Accueil</a></p>
    <h1>TP 05 — Connexion</h1>
    <?php if ($info): ?><div class="succes"><?= e($info) ?></div><?php endif; ?>
    <?php if ($erreur): ?><div class="erreur"><?= e($erreur) ?></div><?php endif; ?>
    <div class="card">
        <form method="post">
            <label for="identifiant">Identifiant</label>
            <input type="text" id="identifiant" name="identifiant" value="<?= e($identifiant) ?>" required autofocus>
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>
            <button type="submit">Se connecter</button>
        </form>
        <p>Pas encore de compte ? <a href="register.php">Créer un compte</a></p>
        <p><small>Compte de démonstration : <code>admin</code> / <code>Admin@123</code></small></p>
    </div>
</div>
</body>
</html>
