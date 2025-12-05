<?php

$titulo="Administración del taller";

include_once DIRECTORIO_TEMPLATE_BACKEND."head.php";
include_once DIRECTORIO_TEMPLATE_BACKEND."header.php";
include_once DIRECTORIO_TEMPLATE_BACKEND."aside.php";
$tituloSeccion="Creación de una venta";
include_once DIRECTORIO_TEMPLATE_BACKEND."main.php";
?>
    <form method="post" action="/venta">
        <div class="mb-3">
            <label for="fecha" class="form-label">Introduce la fecha de venta</label>
            <input class="form-control" type="date" name="fecha" id="fecha"
                <?php
                if (isset($resultado)){echo "value='" . $_POST["fecha"] . "'";}
                ?>
            >
        </div>

        <div class="m-3">
            <label for="precioVenta" class="form-label">Costo de la venta (€)</label>
            <input type="number" class="form-control" id="precioVenta" name="precioVenta"
                <?php
                if (isset($resultado)){echo "value='" . $_POST["precioVenta"] . "'";}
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
        <input type="submit" value="Crear Venta">
    </form>

<?php
include_once DIRECTORIO_TEMPLATE_BACKEND."footer.php";