<?php
// Incluir el autoloader de Composer
require_once __DIR__ . '/vendor/autoload.php';

// Iniciamos sesión
session_start();

// Importación de clases necesarias
use BritosGab\ProyectoLibrerias\Entity\Persona;
use BritosGab\ProyectoLibrerias\Entity\Auto;

// Obtenemos el EntityManager desde el bootstrap
$entidadManager = require __DIR__ . '/bootstrap.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto Librerias</title>
    <link rel="icon" href="/TP4_PWD/Vista/svg/icono.svg" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>doctrineORM</h1>
        
        <p>Doctrine actúa como un traductor bilingüe entre tu código orientado a objetos y tu base de datos relacional.</p>
        <p>Nos permite interactuar con tu base de datos como si fuera una colección de objetos PHP, sin escribir una sola línea de SQL.</p>

        <h2>¿Qué problema nos soluciona doctrineORM?</h2>

        <ol>
            <li>Abstracción total del SQL</li>
            <li>Mantenimiento del código orientado a objetos</li>
            <li>Independencia de la base de datos</li>
            <li>Facilidad para el mantenimiento</li>
        </ol>
        <p>En definitiva, Doctrine te libera de las tareas repetitivas y tediosas de la gestión de la base de datos, permitiéndote enfocarte en construir la lógica y las características de tu aplicación.</p>

        <hr>

        <h2>doctrineORM en uso</h2>

        <?php
            // Revisa si hay un parámetro "action" en la URL. Si no, muestra el 'menu'.
            $accion = $_GET['action'] ?? 'menu';

            // Muestro el mensaje de exito si existe
            if (isset($_SESSION['mensaje'])) {
                echo '<div class="alert alert-success mt-3" role="alert">' . $_SESSION['mensaje'] . '</div>';
                // Una vez mostrado, elimina el mensaje para que no aparezca de nuevo si se recarga la página
                unset($_SESSION['mensaje']);
            }

            // Muestro mensaje de error si existe
            if (isset($_SESSION['error'])) {
                echo '<div class="alert alert-danger mt-3" role="alert">' . $_SESSION['error'] . '</div>';
                // Una vez mostrado, elimina el mensaje para que no aparezca de nuevo si se recarga la página
                unset($_SESSION['error']);
            }

            // Dependiendo de la acción, incluye un archivo u otro.
            switch ($accion) {
                case 'nuevoAuto':
                    echo "<h3>Nuevo Auto</h3>";
                    include 'vistas/formNuevoAuto.php';
                    break;

                case 'listarAuto':
                    echo "<h3>Leer/Buscar Auto</h3>";
                    include 'vistas/formListarAuto.php';
                    break;

                case 'resultadoListarAuto':
                    $idDuenio = $_GET['idDuenio'] ?? null;

                    // Decidimos qué buscar: todos los autos o solo los de un dueño.
                    if (!empty($idDuenio)) {
                        $duenio = $entidadManager->getRepository(Persona::class)->find($idDuenio);
                        if ($duenio) {
                            $listaDeAutos = $duenio->getAutos();
                        }
                    } else {
                        // Si no se especificó un dueño, se buscan todos los autos.
                        $listaDeAutos = $entidadManager->getRepository(Auto::class)->findAll();
                    }
                    
                    // Ahora, incluimos la vista de resultados.
                    // Esta vista tendrá acceso directo a la variable $listaDeAutos que acabamos de crear.
                    echo "<h3>Resultado de la Búsqueda</h3>";
                    include 'vistas/listarAuto.php';
                    break;

                case 'actualizarAuto':
                    echo "<h3>Actualizar Auto</h3>";
                    include 'vistas/formActualizarAuto.php';
                    break;
                    
                case 'eliminarAuto':
                    echo "<h3>Eliminar Auto</h3>";
                    include 'vistas/formEliminarAuto.php';
                    break;
                default:
                    // Si la acción es 'menu' o cualquier otra, muestra los botones.
                    include 'vistas/menu.php';
                    break;
            }
        ?>
    </div>
</body>
</html>