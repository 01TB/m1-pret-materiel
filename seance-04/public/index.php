<?php
require __DIR__ . '/../config/config.php';
require_once RACINE . '/app/autoload.php';
require_once RACINE . '/app/helpers.php';

use App\Core\Request;
use App\Core\Router;

$routeur = new Router(require RACINE . '/config/routes.php');
$routeur->repartir(new Request());