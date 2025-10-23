<?php if (count($listaDeAutos) === 0): ?>
    <div class="alert alert-warning" role="alert">
        Esta persona no tiene autos registrados.
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-light text-center">
                <tr>
                    <th rowspan="2" class="align-middle">Patente</th>
                    <th rowspan="2" class="align-middle">Marca</th>
                    <th rowspan="2" class="align-middle">Modelo</th>
                    <th colspan="2">Dueño</th>
                </tr>
                <tr>
                    <th>Nombre</th>
                    <th>Apellido</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listaDeAutos as $auto): ?>
                    <tr>
                        <td class="text-center"><?= $auto->getPatente() ?></td>
                        <td class="text-center"><?= $auto->getMarca() ?></td>
                        <td class="text-center"><?= $auto->getModelo() ?></td>
                        
                        <?php
                        // Comprobamos si el auto tiene un dueño asignado
                        $duenio = $auto->getDuenio();
                        if ($duenio):
                        ?>
                            <td class="text-center"><?= $duenio->getNombre() ?></td>
                            <td class="text-center"><?= $duenio->getApellido() ?></td>
                        <?php else: ?>
                            <td colspan="2" class="text-center text-muted"><em>Sin dueño</em></td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>