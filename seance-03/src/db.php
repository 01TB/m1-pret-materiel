<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function connecter(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $connexion = new PDO('sqlite:' . DB_FILE);
        $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $connexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $connexion->exec('PRAGMA foreign_keys = ON');
        $pdo = $connexion;
    }

    return $pdo;
}