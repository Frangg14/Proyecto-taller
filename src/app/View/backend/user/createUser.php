<?php

$titulo="Administración del taller";

include_once DIRECTORIO_TEMPLATE_BACKEND."head.php";
include_once DIRECTORIO_TEMPLATE_BACKEND."header.php";
include_once DIRECTORIO_TEMPLATE_BACKEND."aside.php";
$tituloSeccion="Creación de un usuario";
include_once DIRECTORIO_TEMPLATE_BACKEND."main.php";
?>
    <form method="post" action="/user">
        <div class="m-3">
            <label for="nombre" class="form-label">Nombre de usuario</label>
            <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Introduce tu nombre de usuario"
                <?php
                if (isset($resultado)){echo "value='" . $_POST["nombre"] . "'";}
                ?>
            >
        </div>
        <div class="m-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Intoduce tu correo"
                <?php
                if (isset($resultado)){echo "value='" . $_POST["email"] . "'";}
                ?>
            >
        </div>
        <div class="mb-3">
            <label for="passwd" class="form-label">Contraseña</label>
            <input type="password" class="form-control" id="passwd" name="passwd" placeholder="Introduce tu contraseña"
                <?php
                if (isset($resultado)){echo "value='" . $_POST["passwd"] . "'";}
                ?>
            >
        </div>
        <div class="mb-3">
            <label for="direccion" class="form-label">Introduce tu dirección</label>
            <input class="form-control" type="text" name="direccion" id="direccion"
                <?php
                if (isset($resultado)){echo "value='" . $_POST["direccion"] . "'";}
                ?>
            >
        </div>
        <div class="mb-3">
            <label for="telefono" class="form-label">Télefono</label>
            <input class="form-control" type="tel" name="telefono" id="telefono"
                <?php
                if (isset($resultado)){echo "value='" . $_POST["telefono"] . "'";}
                ?>
            >
        </div>
        <div class="mb-3">
            <select class="form-select" id="selectType" name="type">
                <option selected>Seleccione el tipo de usuario</option>
                <option value="admin"
                    <?php
                    if (isset($resultado) && $_POST['type']=='admin'){echo "selected=";}
                    ?>
                >Admin</option>
                <option value="normal"
                    <?php
                    if (isset($resultado) && $_POST['type']=='normal'){echo "selected=";}
                    ?>
                >Normal</option>
            </select>
        </div>

        <?php
        if(isset($resultado)){?>
            <div class="mb-3">
                <div class="p-3 text-danger-emphasis bg-danger-subtle border border-danger-subtle rounded-3">
                    <?php foreach ($resultado as $error){ echo $error . "<br>"; }?>
                </div>
            </div>
        <?php } ?>
        <input type="submit" value="Crear Usuario">
    </form>

<?php
include_once DIRECTORIO_TEMPLATE_BACKEND."footer.php";