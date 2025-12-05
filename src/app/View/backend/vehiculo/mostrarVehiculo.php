<?php
use App\Enum\TipoVehiculo;
$titulo="Administración del Taller";
include_once DIRECTORIO_TEMPLATE_BACKEND . "head.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "header.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "aside.php";
$tituloSeccion="Datos del vehiculo: " . $vehiculo->getMarca() . " " . $vehiculo->getModelo();
include_once DIRECTORIO_TEMPLATE_BACKEND . "main.php";
?>

    <div class="m-3">
        <ul class="list-group">
            <li class="list-group-item active"><?=$vehiculo->getMarca()?> <?=$vehiculo->getModelo()?></li>
            <li class="list-group-item"><?=$vehiculo->getId()?></li>
            <li class="list-group-item">Años: <?=$vehiculo->getAntiguedad()?></li>
            <li class="list-group-item">Precio: <?=$vehiculo->getPrecio()?>€</li>
        </ul>
    </div>

    <div class="m-3">
        <div class="d-grid gap-2 d-md-block">
            <button class="btn btn-outline-secondary" type="button" onclick="inAModificarVehiculo()">Modificar Vehículo</button>
            <button class="btn btn-primary btn-danger" type="button" data-bs-toggle="modal" data-bs-target="#confirmacionBorrado">Borrar Vehículo</button>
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
        function inAModificarVehiculo(){
            window.location.replace("http://localhost:8080/vehiculo/<?=$vehiculo->getId()?>/edit");
        }
        function inATodosLosVehiculos(){
            window.location.replace("http://localhost:8080/vehiculo");
        }
        function peticionDelete(){
            const requestOptions = {
                method: "DELETE",
                redirect: "follow"
            };

            fetch("http://localhost:8080/vehiculo/<?=$vehiculo->getId()?>", requestOptions)
                .then((response) => response.text())
                .then((result) => inATodosLosVehiculos())
                .catch((error) => console.error(error));
        }
    </script>

<?php
include_once DIRECTORIO_TEMPLATE_BACKEND . "footer.php";
