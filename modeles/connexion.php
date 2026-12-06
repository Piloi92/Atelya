<?php
declare(strict_types=1);

// Réglages XAMPP par défaut. Mettez le nom exact de votre base Atelya.
const DB_HOST = "localhost";
const DB_NAME = "atelya";
const DB_USER = "root";
const DB_PASS = "";

// Retourne la connexion PDO (créée une seule fois par requête)
function connexion(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}
