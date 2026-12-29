<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require_once RACINE . '/app/helpers.php';

Flight::set('flight.views.path', RACINE . '/app/Views');

require RACINE . '/config/routes.php';

Flight::set('flight.debug', true);

Flight::map('notFound', function () {
    erreur(404, 'Page introuvable.');
});
Flight::start();