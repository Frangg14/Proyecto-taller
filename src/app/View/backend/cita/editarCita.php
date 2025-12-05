<?php
$titulo="Administración del Taller";
include_once DIRECTORIO_TEMPLATE_BACKEND . "head.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "header.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "aside.php";
$tituloSeccion="Editar la cita " . $cita->getId();
include_once DIRECTORIO_TEMPLATE_BACKEND . "main.php";
?>


    <form>
        <div class="mb-3">
            <label for="fecha" class="form-label">Fecha</label>
            <input type="date" class="form-control" id="fecha" name="fecha">
        </div>
        <div class="mb-3">
            <label for="motivo" class="form-label">Motivo</label>
            <input type="text" class="form-control" id="motivo" name="motivo" value="<?=$cita->getMotivo()?>">
        </div>
        <input type="button" class="btn btn-primary" onclick="peticionPUT()" value="Actualizar Datos">
    </form>

    <script>
        function peticionPUT(){
            let fecha = document.getElementById('fecha');
            let motivo = document.getElementById('motivo');

            const myHeaders = new Headers();
            myHeaders.append("Content-Type", "application/json");

            const raw = JSON.stringify({
                "fecha" : fecha.value,
                "motivo" : motivo.value
            });

            const requestOptions = {
                method: "PUT",
                headers: myHeaders,
                body: raw,
                redirect: "follow"
            };

            fetch("http://localhost:8080/cita/<?=$cita->getId()?>", requestOptions)
                .then((response) => response.text())
                .then((result) => redireccionarAInfoCita())
                .catch((error) => console.error(error));
        }

        function redireccionarAInfoCita() {
            window.location.replace("http://localhost:8080/cita/<?=$cita->getId()?>");
        }
    </script>
<?php
include_once DIRECTORIO_TEMPLATE_BACKEND . "footer.php";

