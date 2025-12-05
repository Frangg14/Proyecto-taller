<?php

use App\Enum\EstadoReparacion;

$titulo="Administración del Taller";
include_once DIRECTORIO_TEMPLATE_BACKEND . "head.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "header.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "aside.php";
$tituloSeccion="Datos de la reparación " . $reparacion->getId();
include_once DIRECTORIO_TEMPLATE_BACKEND . "main.php";
?>

    <div class="m-3">
        <ul class="list-group">
            <li class="list-group-item active"><?=$reparacion->getDescripcion()?></li>
            <li class="list-group-item"><?=$reparacion->getId()?></li>
            <li class="list-group-item"><?=$reparacion->getCosto()?>€</li>
            <li class="list-group-item">Inicio: <?=$reparacion->getFechaInicio()->format('Y/m/d')?></li>
            <li class="list-group-item">Final (previsto): <?=$reparacion->getFechaFin()->format('Y/m/d')?></li>
            <li class="list-group-item">
                <?php
                    switch ($reparacion->getEstadoReparacion()) {
                        case EstadoReparacion::INICIADA:
                            echo "Iniciada";
                            break;
                            case EstadoReparacion::FINALIZADA:
                                echo "Finalizada";
                                break;
                    }
                ?>
            </li>
        </ul>
    </div>

    <div class="m-3">
        <div class="d-grid gap-2 d-md-block">
            <button class="btn btn-outline-secondary" type="button" onclick="inAModificarReparacion()">Modificar Reparación</button>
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
        function inAModificarReparacion(){
            window.location.replace("http://localhost:8080/reparacion/<?=$reparacion->getId()?>/edit");
        }
        function inATodasLasReparaciones(){
            window.location.replace("http://localhost:8080/reparacion");
        }
        function peticionDelete(){
            const requestOptions = {
                method: "DELETE",
                redirect: "follow"
            };

            fetch("http://localhost:8080/reparacion/<?=$reparacion->getId()?>", requestOptions)
                .then((response) => response.text())
                .then((result) => inATodasLasReparaciones())
                .catch((error) => console.error(error));
        }
    </script>

<?php
include_once DIRECTORIO_TEMPLATE_BACKEND . "footer.php";