<?php
// TP 06 — UPLOAD : téléversement, contrôle, galerie et suppression de fichiers.
session_start();

const DOSSIER = __DIR__ . '/uploads/';
const TAILLE_MAX = 2 * 1024 * 1024; // 2 Mo

// Extensions autorisées et type MIME réel attendu pour chacune.
const TYPES_AUTORISES = [
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
    'gif'  => 'image/gif',
    'pdf'  => 'application/pdf',
    'txt'  => 'text/plain',
];

function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

// Traduit les codes d'erreur de $_FILES['...']['error'] en messages clairs.
function messageErreurUpload(int $code): string
{
    switch ($code) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:  return 'Le fichier dépasse la taille maximale autorisée.';
        case UPLOAD_ERR_PARTIAL:    return "Le fichier n'a été que partiellement envoyé.";
        case UPLOAD_ERR_NO_FILE:    return "Aucun fichier n'a été sélectionné.";
        case UPLOAD_ERR_NO_TMP_DIR: return 'Dossier temporaire manquant sur le serveur.';
        case UPLOAD_ERR_CANT_WRITE: return "Impossible d'écrire le fichier sur le disque.";
        case UPLOAD_ERR_EXTENSION:  return "Une extension PHP a bloqué l'envoi.";
        default:                    return "Erreur inconnue lors de l'envoi.";
    }
}

if (!is_dir(DOSSIER)) {
    mkdir(DOSSIER, 0755, true);
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ----- SUPPRESSION -----
    if (isset($_POST['supprimer'])) {
        // basename() empêche de sortir du dossier uploads (ex. ../../config/db.php).
        $nom = basename((string) $_POST['supprimer']);
        $chemin = DOSSIER . $nom;
        if ($nom !== '' && $nom[0] !== '.' && is_file($chemin) && unlink($chemin)) {
            $_SESSION['message'] = 'Fichier supprimé.';
        } else {
            $_SESSION['erreur'] = 'Fichier introuvable.';
        }
        header('Location: index.php');
        exit;
    }

    // ----- TÉLÉVERSEMENT -----
    $fichier = $_FILES['fichier'] ?? null;
    if (!$fichier || is_array($fichier['error'])) {
        // $_FILES vide alors qu'on a posté : le fichier dépasse post_max_size.
        $erreur = 'Aucun fichier reçu (ou fichier beaucoup trop volumineux).';
    } elseif ($fichier['error'] !== UPLOAD_ERR_OK) {
        $erreur = messageErreurUpload($fichier['error']);       // 1) code d'erreur d'envoi
    } elseif ($fichier['size'] > TAILLE_MAX) {
        $erreur = 'Le fichier dépasse 2 Mo.';                    // 2) taille
    } else {
        $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
        // 3) type MIME réel, lu dans le contenu du fichier (et non celui annoncé par le navigateur).
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);

        if (!isset(TYPES_AUTORISES[$extension])) {
            $erreur = 'Extension non autorisée. Formats acceptés : ' . implode(', ', array_keys(TYPES_AUTORISES)) . '.';
        } elseif ($mime !== TYPES_AUTORISES[$extension]) {
            $erreur = "Le contenu du fichier ne correspond pas à son extension.";
        } else {
            // 4) Renommage unique : aucun risque d'écraser un fichier existant.
            $nouveauNom = date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
            if (move_uploaded_file($fichier['tmp_name'], DOSSIER . $nouveauNom)) {
                $_SESSION['message'] = 'Fichier « ' . $fichier['name'] . ' » importé avec succès.';
                header('Location: index.php');
                exit;
            }
            $erreur = "Impossible d'enregistrer le fichier (vérifiez les droits du dossier uploads).";
        }
    }
}

$message = $_SESSION['message'] ?? '';
$erreur = $erreur ?: ($_SESSION['erreur'] ?? '');
unset($_SESSION['message'], $_SESSION['erreur']);

// ----- LISTE DES FICHIERS (les plus récents d'abord) -----
$fichiers = [];
foreach (scandir(DOSSIER, SCANDIR_SORT_DESCENDING) as $nom) {
    $ext = strtolower(pathinfo($nom, PATHINFO_EXTENSION));
    if ($nom[0] !== '.' && is_file(DOSSIER . $nom) && isset(TYPES_AUTORISES[$ext])) {
        $fichiers[] = [
            'nom'    => $nom,
            'taille' => round(filesize(DOSSIER . $nom) / 1024, 1),
            'image'  => in_array($ext, ['jpg', 'jpeg', 'png', 'gif'], true),
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP 06 — UPLOAD</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <p><a href="../">← Accueil</a></p>
    <h1>TP 06 — Téléversement de fichiers</h1>

    <?php if ($message): ?><div class="succes"><?= e($message) ?></div><?php endif; ?>
    <?php if ($erreur): ?><div class="erreur"><?= e($erreur) ?></div><?php endif; ?>

    <div class="card">
        <h2>Importer un fichier</h2>
        <!-- enctype="multipart/form-data" est obligatoire pour envoyer un fichier -->
        <form method="post" enctype="multipart/form-data">
            <label for="fichier">Fichier (jpg, png, gif, pdf, txt — 2 Mo maximum)</label>
            <input type="file" id="fichier" name="fichier" accept=".jpg,.jpeg,.png,.gif,.pdf,.txt" required>
            <br>
            <button type="submit">Envoyer</button>
        </form>
    </div>

    <div class="card">
        <h2>Fichiers importés (<?= count($fichiers) ?>)</h2>
        <?php if (!$fichiers): ?><p>Aucun fichier pour le moment.</p><?php endif; ?>
        <div class="galerie">
            <?php foreach ($fichiers as $f): ?>
                <div class="fichier">
                    <?php if ($f['image']): ?>
                        <img src="uploads/<?= e(rawurlencode($f['nom'])) ?>" alt="Aperçu">
                    <?php else: ?>
                        <div class="icone">📄</div>
                    <?php endif; ?>
                    <div><?= e($f['nom']) ?></div>
                    <div><?= e($f['taille']) ?> Ko</div>
                    <a class="btn petit" href="uploads/<?= e(rawurlencode($f['nom'])) ?>" download>Télécharger</a>
                    <form method="post" style="display:inline" onsubmit="return confirm('Supprimer ce fichier ?');">
                        <input type="hidden" name="supprimer" value="<?= e($f['nom']) ?>">
                        <button type="submit" class="petit btn-rouge">Supprimer</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
</body>
</html>
