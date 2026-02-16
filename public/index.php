<?php

session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

define('ROOT', dirname(__DIR__));

// CHARGEMENT DES FICHIERS
require_once ROOT . '/config/database.php';

require_once ROOT . '/core/Controller.php';
require_once ROOT . '/core/Database.php';
require_once ROOT . '/core/Router.php';

// Lancement
$router = new Router();
$router->run();
