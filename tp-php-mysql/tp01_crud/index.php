<?php
// TP 01 — CRUD : liste (SELECT), recherche, tri et ajout (INSERT).
session_start();
require __DIR__ . '/../config/db.php';

$filieres = ['Développement Web', 'Réseaux', 'Base de données', 'Cybersécurité'];
$erreurs = [];
$saisie = ['nom' => '', 'prenom' => '', 'email' => '', 'filiere' => ''];

// ----- AJOUT (INSERT) -----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($saisie as $champ => $v) {
        $saisie[$champ] = trim($_POST[$champ] ?? '');
    }
    if ($saisie['nom'] === '')    $erreurs[] = 'Le nom est obligatoire.';
    if ($saisie['prenom'] === '') $erreurs[] = 'Le prénom est obligatoire.';
    if (!filter_var($saisie['email'], FILTER_VALIDATE_EMAIL)) $erreurs[] = "L'adresse e-mail est invalide.";
    if (!in_array($saisie['filiere'], $filieres, true)) $erreurs[] = 'La filière est invalide.';

    if (!$erreurs) {
        try {
            // Requête préparée : les valeurs ne sont jamais concaténées dans le SQL (anti-injection).
            $stmt = $pdo->prepare('INSERT INTO etudiants (nom, prenom, email, filiere) VALUES (?, ?, ?, ?)');
            $stmt->execute([$saisie['nom'], $saisie['prenom'], $saisie['email'], $saisie['filiere']]);
            $_SESSION['message'] = "L'étudiant a bien été ajouté.";
            header('Location: index.php'); // redirection pour éviter le double envoi (PRG)
            exit;
        } catch (PDOException $e) {
            $erreurs[] = $e->getCode() === '23000' ? 'Cette adresse e-mail existe déjà.' : "Erreur lors de l'ajout.";
        }
    }
}

// Message de confirmation (affiché une seule fois).
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

// ----- LISTE (SELECT) avec recherche et tri -----
$recherche = trim($_GET['q'] ?? '');
// Le nom de colonne ne peut pas être un paramètre préparé : on utilise une liste blanche.
$colonnesAutorisees = ['id', 'nom', 'prenom', 'email', 'filiere'];
$tri   = in_array($_GET['tri'] ?? '', $colonnesAutorisees, true) ? $_GET['tri'] : 'id';
$ordre = ($_GET['ordre'] ?? '') === 'desc' ? 'DESC' : 'ASC';

$sql = "SELECT id, nom, prenom, email, filiere FROM etudiants";
$params = [];
if ($recherche !== '') {
    $sql .= ' WHERE nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR filiere LIKE ?';
    $params = array_fill(0, 4, "%$recherche%");
}
$sql .= " ORDER BY $tri $ordre";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$etudiants = $stmt->fetchAll();

// Construit le lien de tri d'une colonne (inverse l'ordre si on reclique).
function lienTri(string $colonne, string $titre, string $tri, string $ordre, string $q): string
{
    $nouvelOrdre = ($tri === $colonne && $ordre === 'ASC') ? 'desc' : 'asc';
    $fleche = $tri === $colonne ? ($ordre === 'ASC' ? ' ▲' : ' ▼') : '';
    $url = '?' . http_build_query(['q' => $q, 'tri' => $colonne, 'ordre' => $nouvelOrdre]);
    return '<a href="' . e($url) . '">' . e($titre) . $fleche . '</a>';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP 01 — CRUD</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <p><a href="../">← Accueil</a></p>
    <h1>TP 01 — Gestion des étudiants (CRUD)</h1>

    <?php if ($message): ?><div class="succes"><?= e($message) ?></div><?php endif; ?>
    <?php foreach ($erreurs as $err): ?><div class="erreur"><?= e($err) ?></div><?php endforeach; ?>

    <div class="card">
        <h2>Ajouter un étudiant</h2>
        <form method="post">
            <div class="ligne">
                <div><label for="nom">Nom</label><input type="text" id="nom" name="nom" value="<?= e($saisie['nom']) ?>" required></div>
                <div><label for="prenom">Prénom</label><input type="text" id="prenom" name="prenom" value="<?= e($saisie['prenom']) ?>" required></div>
            </div>
            <div class="ligne">
                <div><label for="email">E-mail</label><input type="email" id="email" name="email" value="<?= e($saisie['email']) ?>" required></div>
                <div>
                    <label for="filiere">Filière</label>
                    <select id="filiere" name="filiere" required>
                        <option value="">— Choisir —</option>
                        <?php foreach ($filieres as $f): ?>
                            <option value="<?= e($f) ?>" <?= $saisie['filiere'] === $f ? 'selected' : '' ?>><?= e($f) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <button type="submit">Ajouter</button>
        </form>
    </div>

    <div class="card">
        <h2>Liste des étudiants (<?= count($etudiants) ?>)</h2>
        <form method="get" class="ligne">
            <input type="search" name="q" placeholder="Rechercher un nom, un e-mail, une filière…" value="<?= e($recherche) ?>">
            <div style="flex:0"><button type="submit" style="margin-top:0">Rechercher</button></div>
        </form>
        <table>
            <thead>
            <tr>
                <th><?= lienTri('id', '#', $tri, $ordre, $recherche) ?></th>
                <th><?= lienTri('nom', 'Nom', $tri, $ordre, $recherche) ?></th>
                <th><?= lienTri('prenom', 'Prénom', $tri, $ordre, $recherche) ?></th>
                <th><?= lienTri('email', 'E-mail', $tri, $ordre, $recherche) ?></th>
                <th><?= lienTri('filiere', 'Filière', $tri, $ordre, $recherche) ?></th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (!$etudiants): ?>
                <tr><td colspan="6">Aucun étudiant trouvé.</td></tr>
            <?php endif; ?>
            <?php foreach ($etudiants as $et): ?>
                <tr>
                    <td><?= e($et['id']) ?></td>
                    <td><?= e($et['nom']) ?></td>
                    <td><?= e($et['prenom']) ?></td>
                    <td><?= e($et['email']) ?></td>
                    <td><?= e($et['filiere']) ?></td>
                    <td>
                        <a class="btn petit btn-gris" href="edit.php?id=<?= e($et['id']) ?>">Modifier</a>
                        <!-- Suppression en POST + confirmation préalable -->
                        <form method="post" action="delete.php" style="display:inline"
                              onsubmit="return confirm('Voulez-vous vraiment supprimer cet étudiant ?');">
                            <input type="hidden" name="id" value="<?= e($et['id']) ?>">
                            <button type="submit" class="petit btn-rouge">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
