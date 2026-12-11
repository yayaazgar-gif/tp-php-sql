<?php
// TP 01 — CRUD : page d'édition pré-remplie (UPDATE).
session_start();
require __DIR__ . '/../config/db.php';

$filieres = ['Développement Web', 'Réseaux', 'Base de données', 'Cybersécurité'];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

// On récupère l'enregistrement pour pré-remplir le formulaire.
$stmt = $pdo->prepare('SELECT * FROM etudiants WHERE id = ?');
$stmt->execute([$id]);
$etudiant = $stmt->fetch();
if (!$etudiant) {
    $_SESSION['message'] = 'Étudiant introuvable.';
    header('Location: index.php');
    exit;
}

$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['nom', 'prenom', 'email', 'filiere'] as $champ) {
        $etudiant[$champ] = trim($_POST[$champ] ?? '');
    }
    if ($etudiant['nom'] === '')    $erreurs[] = 'Le nom est obligatoire.';
    if ($etudiant['prenom'] === '') $erreurs[] = 'Le prénom est obligatoire.';
    if (!filter_var($etudiant['email'], FILTER_VALIDATE_EMAIL)) $erreurs[] = "L'adresse e-mail est invalide.";
    if (!in_array($etudiant['filiere'], $filieres, true)) $erreurs[] = 'La filière est invalide.';

    if (!$erreurs) {
        try {
            $stmt = $pdo->prepare('UPDATE etudiants SET nom = ?, prenom = ?, email = ?, filiere = ? WHERE id = ?');
            $stmt->execute([$etudiant['nom'], $etudiant['prenom'], $etudiant['email'], $etudiant['filiere'], $id]);
            $_SESSION['message'] = "L'étudiant a bien été modifié.";
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $erreurs[] = $e->getCode() === '23000' ? 'Cette adresse e-mail existe déjà.' : 'Erreur lors de la modification.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP 01 — Modifier un étudiant</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <p><a href="index.php">← Retour à la liste</a></p>
    <h1>Modifier l'étudiant n° <?= e($id) ?></h1>
    <?php foreach ($erreurs as $err): ?><div class="erreur"><?= e($err) ?></div><?php endforeach; ?>
    <div class="card">
        <form method="post">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="<?= e($etudiant['nom']) ?>" required>
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" value="<?= e($etudiant['prenom']) ?>" required>
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= e($etudiant['email']) ?>" required>
            <label for="filiere">Filière</label>
            <select id="filiere" name="filiere" required>
                <?php foreach ($filieres as $f): ?>
                    <option value="<?= e($f) ?>" <?= $etudiant['filiere'] === $f ? 'selected' : '' ?>><?= e($f) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Enregistrer</button>
            <a class="btn btn-gris" href="index.php">Annuler</a>
        </form>
    </div>
</div>
</body>
</html>
