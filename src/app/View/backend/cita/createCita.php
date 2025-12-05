<?php

$titulo="Administración del taller";

include_once DIRECTORIO_TEMPLATE_BACKEND."head.php";
include_once DIRECTORIO_TEMPLATE_BACKEND."header.php";
include_once DIRECTORIO_TEMPLATE_BACKEND."aside.php";
$tituloSeccion="Creación de una cita";
include_once DIRECTORIO_TEMPLATE_BACKEND."main.php";
?>
    <form method="post" action="/cita">
        <div class="mb-3">
            <label for="hora" class="form-label">Introduce la fecha</label>
            <input class="form-control" type="date" name="fecha" id="fecha"
                <?php
                if (isset($resultado)){echo "value='" . $_POST["fecha"] . "'";}
                ?>
            >
        </div>
        <div class="m-3">
            <label for="motivo" class="form-label">Motivo de la cita</label>
            <input type="text" class="form-control" id="motivo" name="motivo" placeholder="Motivo de la cita"
                <?php
                if (isset($resultado)){echo "value='" . $_POST["motivo"] . "'";}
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
        <input type="submit" value="Crear Cita">
    </form>

<?php
include_once DIRECTORIO_TEMPLATE_BACKEND."footer.php";