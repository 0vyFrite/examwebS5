<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
ini_set('display_errors', '1');
error_reporting(E_ALL);
Flight::set('flight.debug', true);

use Bungalows\Controller;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::route('GET /', fn () => Controller::accueil());
Flight::route('POST /devis', fn () => Controller::devis());
Flight::route('POST /reserver', fn () => Controller::reserver());
Flight::route('POST /annuler/@id', fn ($id) => Controller::annuler((int) $id));

Flight::start();