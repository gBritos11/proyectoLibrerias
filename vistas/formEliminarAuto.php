<?php
// Importación de clases necesarias
use BritosGab\ProyectoLibrerias\Entity\Auto;

// Obtenemos la colección de dueños
$colAutos = $entidadManager->getRepository(Auto::class);
$autos = $colAutos->findAll();
?>

<form action="controlador.php" method="POST" id="formEliminarAuto">
    <!-- Autos -->
    <div class="mb-3">
        <label for="patente" class="form-label">Autos</label>
        <select name="patente" id="patente" class="form-select">
            <option value="" disabled selected>Seleccionar auto para eliminar</option>
            <?php foreach ($autos as $auto): ?>
                <option value="<?= $auto->getPatente(); ?>">
                    <?= $auto->getMarca() . ' ' . $auto->getModelo() . ' - ' . $auto->getPatente(); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Acción -->
    <input type="hidden" name="accion" value="eliminarAuto">

    <!-- Botón -->
    <div class="d-flex justify-content-center">
        <button type="submit" class="btn btn-success">Eliminar Auto</button>
    </div>
</form>