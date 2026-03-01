<?php
/**
 * Script d'initialisation de la base de données 'marchesBenin'
 * Ce script crée la base de données, les tables et insère les données de test.
 */

// Configuration de la connexion
$host = 'localhost';
$user = 'root';
$pass = '';

try {
    // 1. Connexion au serveur MySQL sans sélectionner de base
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
    ]);

    // 2. Création de la base de données
    $dbname = 'marchesBenin';
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname` ");

    echo "Base de données `$dbname` initialisée.<br>";

    // 3. Création des tables
    
    // Table Ville
    $pdo->exec("CREATE TABLE IF NOT EXISTS villes (
        idVille INT AUTO_INCREMENT PRIMARY KEY,
        nomVille VARCHAR(100) NOT NULL
    ) ENGINE=InnoDB");

    // Table TypeEmplacement
    $pdo->exec("CREATE TABLE IF NOT EXISTS type_emplacements (
        idType INT AUTO_INCREMENT PRIMARY KEY,
        libelle VARCHAR(100) NOT NULL
    ) ENGINE=InnoDB");

    // Table Marche
    $pdo->exec("CREATE TABLE IF NOT EXISTS marches (
        idMarche INT AUTO_INCREMENT PRIMARY KEY,
        nomMarche VARCHAR(150) NOT NULL,
        description TEXT,
        capacite INT DEFAULT 0,
        adresse VARCHAR(255),
        telephone VARCHAR(50),
        image VARCHAR(255),
        idVille INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_marche_ville FOREIGN KEY (idVille) REFERENCES villes(idVille) ON DELETE CASCADE
    ) ENGINE=InnoDB");

    // Table Emplacement
    $pdo->exec("CREATE TABLE IF NOT EXISTS emplacements (
        idEmplacement INT AUTO_INCREMENT PRIMARY KEY,
        numero VARCHAR(50) NOT NULL,
        idMarche INT NOT NULL,
        idType INT NOT NULL,
        CONSTRAINT fk_emplacement_marche FOREIGN KEY (idMarche) REFERENCES marches(idMarche) ON DELETE CASCADE,
        CONSTRAINT fk_emplacement_type FOREIGN KEY (idType) REFERENCES type_emplacements(idType) ON DELETE CASCADE
    ) ENGINE=InnoDB");

    echo "Tables créées avec succès.<br>";

    // 4. Insertion des données de test

    // Villes
    $villes = ['Cotonou', 'Porto-Novo'];
    $stmtVille = $pdo->prepare("INSERT IGNORE INTO villes (nomVille) VALUES (?)");
    foreach ($villes as $ville) {
        $stmtVille->execute([$ville]);
    }

    // Types d'emplacement (selon l'énoncé : Halles et Hangars)
    $types = ['Halles', 'Hangars améliorés'];
    $stmtType = $pdo->prepare("INSERT IGNORE INTO type_emplacements (libelle) VALUES (?)");
    foreach ($types as $type) {
        $stmtType->execute([$type]);
    }

    // Récupération de l'ID de Cotonou pour les marchés de test
    $stmtIdCotonou = $pdo->query("SELECT idVille FROM villes WHERE nomVille = 'Cotonou'");
    $idCotonou = $stmtIdCotonou->fetchColumn();

    // Marchés (Gbégamey, Ménontin, Wologuèdè)
    $marches = [
        ['Gbégamey', 'Marché urbain moderne de Gbégamey', 1000, 'Rue 12, Gbégamey', '+229 21 00 01', 'assets/images/gbegamey.jpg', $idCotonou],
        ['Ménontin', 'Marché régional de Ménontin', 2000, 'Avenue Ménontin', '+229 21 00 02', 'assets/images/menontin.jpg', $idCotonou],
        ['Wologuèdè', 'Marché de Wologuèdè spécialisé', 800, 'Carrefour Wologuèdè', '+229 21 00 03', 'assets/images/wologuede.jpg', $idCotonou]
    ];

    $stmtMarche = $pdo->prepare("INSERT IGNORE INTO marches (nomMarche, description, capacite, adresse, telephone, image, idVille) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($marches as $m) {
        $stmtMarche->execute($m);
    }

    echo "Données de test insérées.<br>";
    echo "<hr><strong>Installation terminée !</strong> <a href='index.php'>Accéder à l'accueil</a>";

} catch (PDOException $e) {
    die("Erreur lors de l'initialisation : " . $e->getMessage());
}
