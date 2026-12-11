# Travaux Pratiques — PHP & MySQL

Les 6 ateliers du module « Développement Web Dynamique ».

**Auteurs :** _à compléter_

| TP | Dossier | Ce qu'il fait | Notions |
|----|---------|---------------|---------|
| 01 CRUD | `tp01_crud/` | Ajouter, lister (recherche + tri), modifier, supprimer des étudiants | PDO, requêtes préparées, INSERT / SELECT / UPDATE / DELETE |
| 02 CAPTCHA | `tp02_captcha/` | Formulaire protégé par un code aléatoire à recopier | `random_int()`, `$_SESSION`, comparaison stricte avant traitement |
| 03 CHAT | `tp03_chat/` | Salon de discussion avec pseudo, horodatage, 20 derniers messages, actualisation auto et manuelle | POST, MySQL, `NOW()`, `fetch()` |
| 04 FORMULAIRE | `tp04_formulaire/` | Inscription avec erreurs sous chaque champ, valeurs conservées, récapitulatif sécurisé | `preg_match`, `filter_var`, `filter_input`, `htmlspecialchars` |
| 05 SESSION | `tp05_session/` | Connexion, espace membre protégé, profil, déconnexion | `session_start`, `password_hash` / `password_verify`, `session_unset`, `session_destroy` |
| 06 UPLOAD | `tp06_upload/` | Envoi de fichiers contrôlé, galerie, téléchargement, suppression | `multipart/form-data`, `$_FILES`, `finfo`, `move_uploaded_file` |

## Installation (XAMPP / WAMP / Laragon)

1. Copier le dossier du projet dans `C:\xampp\htdocs\` (par exemple `C:\xampp\htdocs\tp-php-mysql`).
2. Démarrer **Apache** et **MySQL** dans le panneau XAMPP.
3. Ouvrir <http://localhost/phpmyadmin>, onglet **Importer**, choisir `database.sql`, cliquer **Exécuter**.
   La base `tp_php_mysql` et ses 3 tables sont créées.
4. Si votre MySQL a un mot de passe, le renseigner dans `config/db.php`.
5. Ouvrir <http://localhost/tp-php-mysql/>.

Compte de démonstration du TP 05 : `admin` / `Admin@123`.

## Sécurité appliquée partout

- **Injections SQL** : toutes les requêtes passent par `$pdo->prepare()` + `execute()`.
- **XSS** : toutes les données affichées passent par `htmlspecialchars()` (fonction `e()`).
- **Mots de passe** : hachés avec `password_hash()`, jamais stockés ni affichés en clair.
- **Upload** : extension + type MIME réel + taille vérifiés, fichier renommé, exécution de PHP bloquée dans `uploads/`.
