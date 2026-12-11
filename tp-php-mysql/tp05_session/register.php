<?php
// TP 05 — SESSION : création de compte (le mot de passe est haché avant l'enregistrement).
session_start();
require __DIR__ . '/../config/db.php';

$erreurs = [];
$v = ['identifiant' => '', 'nom_complet' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $champ => $x) {
        $v[$champ] = trim($_POST[$champ] ?? '');
    }
    $motDePasse = (string) ($_POST['mot_de_passe'] ?? '');

    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $v['identifiant'])) $erreurs[] = "L'identifiant doit contenir 3 à 30 lettres, chiffres ou underscores.";
    if ($v['nom_complet'] === '') $erreurs[] = 'Le nom complet est obligatoire.';
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $erreurs[] = "L'adresse e-mail est invalide.";
    if (strlen($motDePasse) < 8) $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';

    if (!$erreurs) {
        try {
            $hash = password_hash($motDePasse, PASSWORD_DEFAULT); // hachage sécurisé (bcrypt)
            $stmt = $pdo->prepare('INSERT INTO utilisateurs (identifiant, nom_complet, email, mot_de_passe) VALUES (?, ?, ?, ?)');
            $stmt->execute([$v['identifiant'], $v['nom_complet'], $v['email'], $hash]);
            $_SESSION['info'] = 'Compte créé. Vous pouvez vous connecter.';
            header('Location: login.php');
            exit;
        } catch (PDOException $e) {
            $erreurs[] = $e->getCode() === '23000' ? 'Cet identifiant est déjà utilisé.' : 'Erreur lors de la création du compte.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP 05 — Créer un compte</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <p><a href="login.php">← Connexion</a></p>
    <h1>TP 05 — Créer un compte</h1>
    <?php foreach ($erreurs as $err): ?><div class="erreur"><?= e($err) ?></div><?php endforeach; ?>
    <div class="card">
        <form method="post">
            <label for="identifiant">Identifiant</label>
            <input type="text" id="identifiant" name="identifiant" value="<?= e($v['identifiant']) ?>" required>
            <label for="nom_complet">Nom complet</label>
            <input type="text" id="nom_complet" name="nom_complet" value="<?= e($v['nom_complet']) ?>" required>
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= e($v['email']) ?>" required>
            <label for="mot_de_passe">Mot de passe (8 caractères minimum)</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>
            <button type="submit">Créer le compte</button>
        </form>
    </div>
</div>
</body>
</html>
