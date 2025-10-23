<?php
// Importación de clases necesarias
use BritosGab\ProyectoLibrerias\Entity\Persona;

// Obtenemos la colección de dueños
$colPersonas = $entidadManager->getRepository(Persona::class);
$personas = $colPersonas->findAll();
?>

<form action="index.php" method="GET" id="formListarAuto">
    <!-- Dueños -->
    <div class="mb-3">
        <label for="idDuenio" class="form-label">Dueños de autos</label>
        <select name="idDuenio" id="selectDuenio" class="form-select">
            <option value="" selected>Mostrar todos los autos</option>
            <?php foreach ($personas as $duenio): ?>
                <option value="<?= $duenio->getNroDni(); ?>">
                    <?= $duenio->getNombre() . ' ' . $duenio->getApellido(); ?>
                </option>
            <?php endforeach; ?>

        </select>
    </div>

    <!-- Acción -->
    <input type="hidden" name="action" value="resultadoListarAuto">

    <!-- Botón -->
    <div class="d-flex justify-content-center">
        <button type="submit" class="btn btn-success">Listar Autos</button>
    </div>
</form>