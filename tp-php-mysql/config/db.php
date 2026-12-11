<?php
// Connexion à la base de données MySQL avec PDO (utilisée par les TP 01, 03 et 05).
// Adaptez ces valeurs à votre installation (XAMPP par défaut : root / mot de passe vide).
$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_PORT = getenv('DB_PORT') ?: '3306';
$DB_NAME = getenv('DB_NAME') ?: 'tp_php_mysql';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // erreurs SQL -> exceptions
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // résultats en tableaux associatifs
            PDO::ATTR_EMULATE_PREPARES   => false,                  // vraies requêtes préparées
        ]
    );
} catch (PDOException $e) {
    // On n'affiche jamais le détail technique à l'utilisateur.
    http_response_code(500);
    exit('Connexion à la base de données impossible. Vérifiez config/db.php et importez database.sql.');
}

// Raccourci pour échapper les sorties (protection XSS).
function e($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}
