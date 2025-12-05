<?php

$titulo="Administración del taller";

include_once DIRECTORIO_TEMPLATE_BACKEND."head.php";
include_once DIRECTORIO_TEMPLATE_BACKEND."header.php";
include_once DIRECTORIO_TEMPLATE_BACKEND."aside.php";
$tituloSeccion="Creación de un vehículo";
include_once DIRECTORIO_TEMPLATE_BACKEND."main.php";
?>

    <form method="post" action="/vehiculo">
        <div class="m-3">
            <label for="marca" class="form-label">Marca del Vehiculo</label>
            <input type="text" id="marca" name="marca" class="form-control" placeholder="Introduce la marca"
                <?php
                if (isset($resultado)){echo "value='" . $_POST["marca"] . "'";}
                ?>
            >
        </div>
        <div class="m-3">
            <label for="modelo" class="form-label">Modelo del Vehiculo</label>
            <input type="text" id="modelo" name="modelo" class="form-control" placeholder="Introduce el modelo"
                <?php
                if (isset($resultado)){echo "value='" . $_POST["modelo"] . "'";}
                ?>
            >
        </div>
        <div class="m-3">
            <label for="antiguedad" class="form-label">Años de antigüedad</label>
            <input type="number" id="antiguedad" name="antiguedad" class="form-control"
                <?php
                if (isset($resultado)){echo "value='" . $_POST["antiguedad"] . "'";}
                ?>
            >
        </div>
        <div class="m-3">
            <label for="precio" class="form-label">Precio del vehículo</label>
            <input type="number" id="precio" name="precio" class="form-control"
                <?php
                if (isset($resultado)){echo "value='" . $_POST["precio"] . "'";}
                ?>
            >
        </div>
        <div class="mb-3">
            <select class="form-select" id="tipo" name="tipo">
                <option selected>Seleccione el tipo de vehículo</option>
                <option value="coche"
                    <?php if (isset($resultado) && $_POST['tipo']=='coche'){echo "selected=";} ?>
                >Coche</option>
                <option value="furgoneta"
                    <?php if (isset($resultado) && $_POST['tipo']=='furgoneta'){echo "selected=";} ?>
                >Furgoneta</option>
                <option value="moto"
                    <?php if (isset($resultado) && $_POST['tipo']=='moto'){echo "selected=";} ?>
                >Moto</option>
            </select>
        </div>
        <input type="submit" value="Crear Vehículo">
    </form>

<?php
include_once DIRECTORIO_TEMPLATE_BACKEND."footer.php";
