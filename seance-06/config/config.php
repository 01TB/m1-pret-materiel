<?php
declare(strict_types=1);

define('RACINE', dirname(__DIR__));
defined('DB_FILE') || define('DB_FILE', getenv('DB_FILE') ?: RACINE . '/data/pret.sqlite');

const NOM_APPLICATION = 'Prêt de matériel informatique';