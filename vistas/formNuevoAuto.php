<?php
// Importación de clases necesarias
use BritosGab\ProyectoLibrerias\Entity\Persona;

// Obtenemos la colección de dueños
$colPersonas = $entidadManager->getRepository(Persona::class);
$personas = $colPersonas->findAll();
?>

<form action="controlador.php" method="POST" id="formNuevoAuto">
    <!-- Patente -->
    <div class="mb-3">
        <label for="patente" class="form-label">Patente</label>
        <input type="text" class="form-control" id="patente" name="patente" pattern="^[A-Z]{3}[0-9]{3}$" title="Formato ABC123" placeholder="Formato: ABC123" required>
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

    <!-- Dueño -->
    <div class="mb-3">
        <label for="idDuenio" class="form-label">Dueño</label>
        <select name="idDuenio" id="selectDuenio" class="form-select" required>
            <option value="" disabled selected>Seleccione el dueño</option>
            <?php foreach ($personas as $duenio): ?>
                <option value="<?= $duenio->getNroDni(); ?>">
                    <?= $duenio->getNombre() . ' ' . $duenio->getApellido(); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Acción -->
    <input type="hidden" name="accion" value="nuevoAuto">

    <!-- Botón -->
    <div class="d-flex justify-content-center">
        <button type="submit" class="btn btn-success">Guardar Auto</button>
    </div>
</form>