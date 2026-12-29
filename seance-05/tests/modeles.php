<?php
define('DB_FILE', tempnam(sys_get_temp_dir(), 'pret_'));   // base temporaire

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;
    echo ($condition ? 'OK    ' : 'ÉCHEC ') . $message . "\n";
    if (!$condition) {
        $echecs++;
    }
}