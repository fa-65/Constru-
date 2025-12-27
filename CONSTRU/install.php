<?php
// filepath: c:\xampp\htdocs\CONSTRU\install.php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'constru_db';

try {
    // Connexion MySQL sans base
    $pdo = new PDO("mysql:host=$host", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    // Création base de données
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname`");

    // Création des tables
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS utilisateurs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nom VARCHAR(100),
            email VARCHAR(100) UNIQUE,
            mot_de_passe VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
        CREATE TABLE IF NOT EXISTS services (
            id INT AUTO_INCREMENT PRIMARY KEY,
            titre VARCHAR(255),
            description TEXT,
            image VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
        CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nom VARCHAR(100),
            slug VARCHAR(100)
        );
        CREATE TABLE IF NOT EXISTS projets (
            id INT AUTO_INCREMENT PRIMARY KEY,
            titre VARCHAR(255),
            description TEXT,
            image VARCHAR(255),
            categorie_id INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
        );
        CREATE TABLE IF NOT EXISTS equipe (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nom VARCHAR(100),
            poste VARCHAR(100),
            image VARCHAR(255),
            facebook VARCHAR(255),
            twitter VARCHAR(255),
            linkedin VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
        CREATE TABLE IF NOT EXISTS temoignages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nom VARCHAR(100),
            poste VARCHAR(100),
            message TEXT,
            image VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
        CREATE TABLE IF NOT EXISTS sliders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            titre VARCHAR(255),
            description TEXT,
            image VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
        CREATE TABLE IF NOT EXISTS messages_contact (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nom VARCHAR(100),
            email VARCHAR(100),
            sujet VARCHAR(255),
            message TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
    ");

    // Création admin
    $adminEmail = 'admin@constru.sn';
    $adminPass = password_hash('Constru2025!', PASSWORD_DEFAULT);
    $adminNom = 'Administrateur';
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM utilisateurs WHERE email=?");
    $stmt->execute([$adminEmail]);
    if ($stmt->fetchColumn() == 0) {
        $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)")
            ->execute([$adminNom, $adminEmail, $adminPass]);
    }

    // Données de démonstration
    $pdo->exec("INSERT IGNORE INTO services (titre, description, image) VALUES
        ('Maçonnerie générale', 'Tous travaux de maçonnerie pour vos projets.', 'services/demo1.jpg'),
        ('Rénovation', 'Rénovation intérieure et extérieure.', 'services/demo2.jpg')
    ");
    $pdo->exec("INSERT IGNORE INTO categories (nom, slug) VALUES
        ('Bâtiment', 'batiment'),
        ('Voirie', 'voirie')
    ");
    $pdo->exec("INSERT IGNORE INTO projets (titre, description, image, categorie_id) VALUES
        ('Immeuble Dakar', 'Construction d\'un immeuble moderne.', 'projets/demo1.jpg', 1),
        ('Route Nationale', 'Travaux de voirie.', 'projets/demo2.jpg', 2)
    ");
    $pdo->exec("INSERT IGNORE INTO equipe (nom, poste, image, facebook, twitter, linkedin) VALUES
        ('FatouKiné LAMOTTE', 'Directrice', 'equipe/demo1.jpg', '#', '#', '#')
    ");
    $pdo->exec("INSERT IGNORE INTO temoignages (nom, poste, message, image) VALUES
        ('Client Satisfait', 'Entrepreneur', 'Super travail, équipe très professionnelle.', 'temoignages/demo1.jpg')
    ");
    $pdo->exec("INSERT IGNORE INTO sliders (titre, description, image) VALUES
        ('Bienvenue chez CONSTRU', 'Votre partenaire pour tous vos projets de construction.', 'sliders/demo1.jpg')
    ");

    echo "<h2>Installation terminée !</h2>
    <p>La base de données et les tables ont été créées.</p>
    <p>Compte admin : <b>admin@constru.sn</b> / <b>Constru2025!</b></p>
    <p><a href='admin/login.php'>Accéder à l'administration</a></p>
    <p style='color:red'>Supprimez le fichier <b>install.php</b> pour des raisons de sécurité.</p>";

} catch (PDOException $e) {
    echo "<h2>Erreur lors de l'installation :</h2><pre>" . $e->getMessage() . "</pre>";
}
?>