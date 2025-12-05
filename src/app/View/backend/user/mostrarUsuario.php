<?php
$titulo="Administración del Taller";
include_once DIRECTORIO_TEMPLATE_BACKEND . "head.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "header.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "aside.php";
$tituloSeccion="Datos del usuario " . $usuario->getNombre();
include_once DIRECTORIO_TEMPLATE_BACKEND . "main.php";
?>

    <div class="m-3">
        <ul class="list-group">
            <li class="list-group-item active"><?=$usuario->getNombre()?></li>
            <li class="list-group-item"><?=$usuario->getId()?></li>
            <li class="list-group-item"><?=$usuario->getEmail()?></li>
            <li class="list-group-item"><?=$usuario->getDireccion()?></li>
            <li class="list-group-item"><?=$usuario->getTelefono()?></li>
        </ul>
    </div>

    <div class="m-3">
        <div class="d-grid gap-2 d-md-block">
            <button class="btn btn-outline-secondary" type="button" onclick="inAModificarUsuario()">Modificar Usuario</button>
            <button class="btn btn-primary btn-danger" type="button" data-bs-toggle="modal" data-bs-target="#confirmacionBorrado">Borrar Usuario</button>
        </div>
    </div>

    <div class="modal fade" id="confirmacionBorrado" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Confirme que desea borrar</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary btn-danger" onclick="peticionDelete()">Borrar usuario</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function inAModificarUsuario(){
            window.location.replace("http://localhost:8080/user/<?=$usuario->getId()?>/edit");
        }
        function inATodosLosUsuarios(){
            window.location.replace("http://localhost:8080/user");
        }
        function peticionDelete(){
            const requestOptions = {
                method: "DELETE",
                redirect: "follow"
            };

            fetch("http://localhost:8080/user/<?=$usuario->getId()?>", requestOptions)
                .then((response) => response.text())
                .then((result) => inATodosLosUsuarios())
                .catch((error) => console.error(error));
        }
    </script>

<?php
include_once DIRECTORIO_TEMPLATE_BACKEND . "footer.php";
