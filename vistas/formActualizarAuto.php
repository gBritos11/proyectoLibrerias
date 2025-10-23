<?php
// Importación de clases necesarias
use BritosGab\ProyectoLibrerias\Entity\Auto;

// Obtenemos la colección de dueños
$colAutos = $entidadManager->getRepository(Auto::class);
$autos = $colAutos->findAll();
?>

<form action="controlador.php" method="POST" id="formActualizarAuto">
    <!-- Autos -->
    <div class="mb-3">
        <label for="patente" class="form-label">Autos</label>
        <select name="patente" id="patente" class="form-select">
            <option value="" disabled selected>Seleccionar auto para actualizar</option>
            <?php foreach ($autos as $auto): ?>
                <option value="<?= $auto->getPatente(); ?>">
                    <?= $auto->getMarca() . ' ' . $auto->getModelo() . ' - ' . $auto->getPatente(); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Marca -->
    <div class="mb-3">
        <label for="marca" class="form-label">Marca</label>
        <input type="text" class="form-control" id="marca" name="marca"
            pattern="^[A-Za-zÁÉÍÓÚáéíóúÑñ][A-Za-zÁÉÍÓÚáéíóúÑñ0-9 ]{1,29}$"
            title="Entre 2 y 30 caracteres. Solo letras, números y espacios. Sin símbolos especiales."
            placeholder="Entre 2 y 30 caracteres. Sin símbolos especiales" required
        >
    </div>

    <!-- Modelo -->
    <div class="mb-3">
        <label for="modelo" class="form-label">Modelo</label>
        <input type="number" class="form-control" id="modelo" name="modelo" min="1970" max="<?= date('Y') ?>" placeholder="Min.: 1970 - Max.: 2025" title="Año minimo 1970. Año maximo 2025" required>
    </div>

    <!-- Acción -->
    <input type="hidden" name="accion" value="actualizarAuto">

    <!-- Botón -->
    <div class="d-flex justify-content-center">
        <button type="submit" class="btn btn-success">Actualizar Auto</button>
    </div>
</form>