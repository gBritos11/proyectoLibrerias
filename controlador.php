<?php
// Inicia la sesión para poder guardar mensajes (éxito/error)
session_start();

// Carga el autoloader de Composer y el EntityManager de Doctrine
require_once __DIR__ . '/vendor/autoload.php';
$entidadManager = require __DIR__ . '/bootstrap.php';

// Importa las clases de Entidad que vamos a usar
use BritosGab\ProyectoLibrerias\Entity\Auto;
use BritosGab\ProyectoLibrerias\Entity\Persona;

// Solo se permite el acceso a este archivo a través de una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Si alguien intenta acceder por URL directamente, lo sacamos.
    header('Location: index.php');
    exit('Acceso no permitido.');
}

// Obtenemos la acción que se quiere realizar (enviada desde el formulario)
$accion = $_POST['accion'] ?? null;
if (!$accion) {
    exit('Acción no especificada.');
}

// Según la acción, ejecutamos
try {
    switch ($accion) {
        case 'nuevoAuto':
            // Obtenemos los datos del formulario
            $patente = $_POST['patente'];
            $marca = $_POST['marca'];
            $modelo = (int)$_POST['modelo'];
            $idDuenio = $_POST['idDuenio'];

            // Buscamos el objeto Persona (Dueño) usando el ID
            $duenio = $entidadManager->getRepository(Persona::class)->find($idDuenio);

            if (!$duenio) {
                // Si no se encuentra el dueño, es un error
                throw new Exception("El dueño con DNI {$idDuenio} no existe.");
            }

            // Creamos la nueva instancia de Auto
            $auto = new Auto();
            $auto->setPatente($patente);
            $auto->setMarca($marca);
            $auto->setModelo($modelo);

            // Esto asigna el auto a la persona y la persona al auto.
            $duenio->agregarAuto($auto);
            
            // Persistimos el nuevo auto. Doctrine también sabe que Persona ha cambiado.
            $entidadManager->persist($auto);
            $entidadManager->flush(); // Guardamos todo en la base de datos

            // Guardamos un mensaje de éxito en la sesión
            $_SESSION['mensaje'] = "¡Auto con patente {$patente} guardado con éxito!";
            break;

        case 'actualizarAuto':
            $patente = $_POST['patente'];
            $marca = $_POST['marca'];
            $modelo = $_POST['modelo'];

            $auto = $entidadManager->getRepository(Auto::class)->find($patente);

            if (!$auto) {
                throw new Exception("El auto con patente {$patente} no existe.");
            }

            $auto->setMarca($marca);
            $auto->setModelo($modelo);

            $entidadManager->flush();

            // Guardamos un mensaje de éxito en la sesión
            $_SESSION['mensaje'] = "¡Auto con patente {$patente} actualizado con éxito!";
            break;

        case 'eliminarAuto':
            $patente = $_POST['patente'];

            $auto = $entidadManager->getRepository(Auto::class)->find($patente);

            if (!$auto) {
                throw new Exception("El auto con patente {$patente} no existe.");
            }

            $entidadManager->remove($auto);

            $entidadManager->flush();

            // Guardamos un mensaje de éxito en la sesión
            $_SESSION['mensaje'] = "¡Auto con patente {$patente} eliminado con éxito!";
            break;

        default:
            throw new Exception("La acción '{$accion}' no es válida.");
            break;
    }
} catch (Exception $e) {
    // Si algo sale mal, guardamos el mensaje de error en la sesión
    $_SESSION['error'] = "Error: " . $e->getMessage();
}

// No importa si la operación fue exitosa o falló, siempre redirigimos
// al usuario de vuelta al router principal.
header('Location: index.php');
exit();