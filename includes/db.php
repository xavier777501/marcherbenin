<?php
/**
 * Fichier de connexion à la base de données via PDO
 */

$host = 'localhost';
$dbname = 'marchesBenin';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
    ]);
} catch (PDOException $e) {
    // Dans un environnement de production, on loggerait l'erreur au lieu de l'afficher
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
