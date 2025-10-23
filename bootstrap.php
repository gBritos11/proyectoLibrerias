<?php
// BOOTSTRAP ==> se encargará únicamente de crear y devolver el EntityManager.

// Incluir el autoloader de Composer
require_once __DIR__ . '/vendor/autoload.php';

// Importación de clases necesarias
use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;

// Configuración
$paths = [__DIR__ . '/src/Entity']; // Directorio donde se encuentran los archivos de entidades
$modoDesarrollador = true;// Para pruebas

// Parametros de la base de datos
$dbParametros = [
    'driver'   => 'pdo_mysql',
    'host'     => 'localhost',
    'user'     => 'root',
    'password' => '',
    'dbname'   => 'proyectoLibrerias',
];

// Inicialización de configuración y conexión
$config = ORMSetup::createAttributeMetadataConfiguration($paths, $modoDesarrollador);
$conexion = DriverManager::getConnection($dbParametros, $config);

// Devolvemos la entidad manager para que otro archivos lo usen
return new EntityManager($conexion, $config);