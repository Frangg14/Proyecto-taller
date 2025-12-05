<?php
$titulo="Administración del Taller";
include_once DIRECTORIO_TEMPLATE_BACKEND . "head.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "header.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "aside.php";
$tituloSeccion="Datos de la venta " . $venta->getId();
include_once DIRECTORIO_TEMPLATE_BACKEND . "main.php";
?>

    <div class="m-3">
        <ul class="list-group">
            <li class="list-group-item active">ID Venta: <?=$venta->getId()?></li>
            <li class="list-group-item">Fecha de venta: <?=$venta->getFecha()->format('Y/m/d')?></li>
            <li class="list-group-item"><?=$venta->getPrecioVenta()?>€</li>
        </ul>
    </div>

    <div class="m-3">
        <div class="d-grid gap-2 d-md-block">
            <button class="btn btn-outline-secondary" type="button" onclick="inAModificarVenta()">Modificar Venta</button>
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
        function inAModificarVenta(){
            window.location.replace("http://localhost:8080/venta/<?=$venta->getId()?>/edit");
        }
        function inATodasLasVentas(){
            window.location.replace("http://localhost:8080/venta");
        }
        function peticionDelete(){
            const requestOptions = {
                method: "DELETE",
                redirect: "follow"
            };

            fetch("http://localhost:8080/venta/<?=$venta->getId()?>", requestOptions)
                .then((response) => response.text())
                .then((result) => inATodasLasVentas())
                .catch((error) => console.error(error));
        }
    </script>

<?php
include_once DIRECTORIO_TEMPLATE_BACKEND . "footer.php";
