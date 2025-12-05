<?php

$titulo="Administración del taller";

include_once DIRECTORIO_TEMPLATE_BACKEND."head.php";
include_once DIRECTORIO_TEMPLATE_BACKEND."header.php";
include_once DIRECTORIO_TEMPLATE_BACKEND."aside.php";
$tituloSeccion="Creación de una reparación";
include_once DIRECTORIO_TEMPLATE_BACKEND."main.php";
?>
    <form method="post" action="/reparacion">
        <div class="mb-3">
            <label for="fechaInicio" class="form-label">Introduce la fecha de inicio</label>
            <input class="form-control" type="date" name="fechaInicio" id="fechaInicio"
                <?php
                if (isset($resultado)){echo "value='" . $_POST["fechaInicio"] . "'";}
                ?>
            >
        </div>
        <div class="mb-3">
            <label for="fechaFin" class="form-label">Introduce la fecha de fin (aproximada)</label>
            <input class="form-control" type="date" name="fechaFin" id="fechaFin"
                <?php
                if (isset($resultado)){echo "value='" . $_POST["fechaFin"] . "'";}
                ?>
            >
        </div>
        <div class="m-3">
            <label for="descripcion" class="form-label">Motivo de la cita</label>
            <input type="text" class="form-control" id="descripcion" name="descripcion"
                <?php
                if (isset($resultado)){echo "value='" . $_POST["descripcion"] . "'";}
                ?>
            >
        </div>
        <div class="m-3">
            <label for="costo" class="form-label">Costo de la reparación (€)</label>
            <input type="number" class="form-control" id="costo" name="costo"
                <?php
                if (isset($resultado)){echo "value='" . $_POST["costo"] . "'";}
                ?>
            >
        </div>

        <?php
        if(isset($resultado)){?>
            <div class="mb-3">
                <div class="p-3 text-danger-emphasis bg-danger-subtle border border-danger-subtle rounded-3">
                    <?php foreach ($resultado as $error){ echo $error . "<br>"; }?>
                </div>
            </div>
        <?php } ?>
        <input type="submit" value="Crear Reparación">
    </form>

<?php
include_once DIRECTORIO_TEMPLATE_BACKEND."footer.php";