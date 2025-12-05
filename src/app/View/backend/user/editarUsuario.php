<?php
$titulo="Administración del Taller";
include_once DIRECTORIO_TEMPLATE_BACKEND . "head.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "header.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "aside.php";
$tituloSeccion="Editar el usuario " . $usuario->getNombre();
include_once DIRECTORIO_TEMPLATE_BACKEND . "main.php";
?>


    <form>
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="<?=$usuario->getNombre()?>">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?=$usuario->getEmail()?>">
        </div>
        <div class="mb-3">
            <label for="passwd" class="form-label">Constraseña</label>
            <input type="password" class="form-control" id="passwd" name="passwd" value="<?=$usuario->getPasswd()?>">
        </div>
        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono</label>
            <input type="text" class="form-control" id="telefono" name="telefono" value="<?=$usuario->getTelefono()?>">
        </div>
        <div class="mb-3">
            <label for="direccion" class="form-label">Dirección</label>
            <input type="text" class="form-control" id="direccion" name="direccion" value="<?=$usuario->getDireccion()?>">
        </div>
        <input type="button" class="btn btn-primary" onclick="peticionPUT()" value="Actualizar Datos">
    </form>
    <div id="diverrores"></div>
    <script>
        function peticionPUT(){
            let nombre = document.getElementById('nombre');
            let email = document.getElementById('email');
            let passwd = document.getElementById('passwd');
            let direccion = document.getElementById('direccion');
            let telefono = document.getElementById('telefono');

            const myHeaders = new Headers();
            myHeaders.append("Content-Type", "application/json");

            const raw = JSON.stringify({
                "nombre" : nombre.value,
                "email" : email.value,
                "passwd" : passwd.value,
                "direccion" : direccion.value,
                "telefono" : telefono.value
            });

            const requestOptions = {
                method: "PUT",
                headers: myHeaders,
                body: raw,
                redirect: "follow"
            };

            fetch("http://localhost:8080/user/<?=$usuario->getId()?>", requestOptions)
                .then((response) => response.text())
                .then((result) => redireccionarAInfoUsuario(result))
                .catch((error) => console.error(error));
        }

        function redireccionarAInfoUsuario(resultado) {
            if('id' in JSON.parse(resultado)){
                window.location.replace("http://localhost:8080<?=$usuario->getId()?>");
            } else {
                const diverrores = document.getElementById("diverrores");
                let diverror = document.createElement("div");
                diverror.className="p-3 text-danger-emphasis bg-danger-subtle border border-danger-subtle rounded-3";
                diverrores.appendChild(diverror);
                let error = document.createElement('p');
                let errores = JSON.parse(resultado);
                console.log(errores);
                Object.keys(errores).forEach(clave => {
                    error.textContent = `${clave}: ${errores[clave]}`;
                    diverror.appendChild(error);
                });
            }
        }
    </script>
<?php
include_once DIRECTORIO_TEMPLATE_BACKEND . "footer.php";
