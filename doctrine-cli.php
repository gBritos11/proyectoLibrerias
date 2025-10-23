<?php
// DOCTRINE-CLI ==> se encargará únicamente de ejecutar la consola.

// Incluir el autoloader de Composer
require_once __DIR__ . '/vendor/autoload.php';

// Importación de clases necesarias
use Doctrine\ORM\Tools\Console\EntityManagerProvider\SingleManagerProvider;
use Doctrine\ORM\Tools\Console\ConsoleRunner;

// Obtenemos el EntityManager desde nuestro nuevo archivo central
$entidadManager = require __DIR__ . '/bootstrap.php';

// Ejecutamos la consola
ConsoleRunner::run(
    new SingleManagerProvider($entidadManager)
);