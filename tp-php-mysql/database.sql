-- Base de données des Travaux Pratiques PHP & MySQL
-- À importer dans phpMyAdmin (onglet "Importer") ou : mysql -u root < database.sql

CREATE DATABASE IF NOT EXISTS tp_php_mysql CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tp_php_mysql;

-- TP 01 : CRUD
CREATE TABLE IF NOT EXISTS etudiants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    filiere VARCHAR(50) NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO etudiants (nom, prenom, email, filiere) VALUES
('Alaoui', 'Sara', 'sara.alaoui@example.com', 'Développement Web'),
('Bennani', 'Omar', 'omar.bennani@example.com', 'Réseaux'),
('Chraibi', 'Lina', 'lina.chraibi@example.com', 'Développement Web');

-- TP 03 : CHAT
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pseudo VARCHAR(30) NOT NULL,
    contenu VARCHAR(500) NOT NULL,
    date_envoi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- TP 05 : SESSION
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    identifiant VARCHAR(30) NOT NULL UNIQUE,
    nom_complet VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL, -- haché avec password_hash(), jamais en clair
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Compte de démonstration : identifiant "admin" / mot de passe "Admin@123"
INSERT IGNORE INTO utilisateurs (identifiant, nom_complet, email, mot_de_passe) VALUES
('admin', 'Administrateur', 'admin@example.com', '$2y$12$KYajqXxNSzsUJGD72zlYzeqzxH.UcvahNAj0li0Xwnmg27sgv6GMm');
