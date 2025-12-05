<?php
$titulo="Administración del Taller";
include_once DIRECTORIO_TEMPLATE_BACKEND . "head.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "header.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "aside.php";
$tituloSeccion="Editar la reparación " . $reparacion->getId();
include_once DIRECTORIO_TEMPLATE_BACKEND . "main.php";
?>


    <form>
        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <input type="text" class="form-control" id="descripcion" name="descripcion" value="<?=$reparacion->getDescripcion()?>">
        </div>
        <div class="mb-3">
            <label for="costo" class="form-label">Descripción</label>
            <input type="number" class="form-control" id="costo" name="costo" value="<?=$reparacion->getCosto()?>">
        </div>
        <div class="mb-3">
            <label for="fechaInicio" class="form-label">Fecha Inicio</label>
            <input type="date" class="form-control" id="fechaInicio" name="fechaInicio" value="<?=$reparacion->getFechaInicio()?>">
        </div>
        <div class="mb-3">
            <label for="fechaFin" class="form-label">Fecha Fin (Prevista)</label>
            <input type="date" class="form-control" id="fechaFin" name="fechaFin" value="<?=$reparacion->getFechaFin()?>">
        </div>
        <input type="button" class="btn btn-primary" onclick="peticionPUT()" value="Actualizar Datos">
    </form>

    <script>
        function peticionPUT(){
            let descripcion = document.getElementById('descripcion');
            let costo = document.getElementById('costo');
            let fechaInicio = document.getElementById('fechaInicio');
            let fechaFin = document.getElementById('fechaFin');

            const myHeaders = new Headers();
            myHeaders.append("Content-Type", "application/json");

            const raw = JSON.stringify({
                "descripcion" : descripcion.value,
                "costo" : costo.value,
                "fechaInicio" : fechaInicio.value,
                "fechaFin" : fechaFin.value
            });

            const requestOptions = {
                method: "PUT",
                headers: myHeaders,
                body: raw,
                redirect: "follow"
            };

            fetch("http://localhost:8080/reparacion/<?=$reparacion->getId()?>", requestOptions)
                .then((response) => response.text())
                .then((result) => redireccionarAInfoReparacion())
                .catch((error) => console.error(error));
        }

        function redireccionarAInfoReparacion() {
            window.location.replace("http://localhost:8080/reparacion/<?=$reparacion->getId()?>");
        }
    </script>
<?php
include_once DIRECTORIO_TEMPLATE_BACKEND . "footer.php";
