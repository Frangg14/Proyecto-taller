<?php
$titulo="Administración del Taller";
include_once DIRECTORIO_TEMPLATE_BACKEND . "head.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "header.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "aside.php";
$tituloSeccion="Editar el vehículo: " . $vehiculo->getMarca() . " " . $vehiculo->getModelo();
include_once DIRECTORIO_TEMPLATE_BACKEND . "main.php";
?>


    <form>
        <div class="mb-3">
            <label for="marca" class="form-label">Marca</label>
            <input type="text" class="form-control" id="marca" name="marca" value="<?=$vehiculo->getMarca()?>">
        </div>
        <div class="mb-3">
            <label for="modelo" class="form-label">Modelo</label>
            <input type="text" class="form-control" id="modelo" name="modelo" value="<?=$vehiculo->getModelo()?>">
        </div>
        <div class="mb-3">
            <label for="antiguedad" class="form-label">Años de antigüedad</label>
            <input type="number" class="form-control" id="antiguedad" name="antiguedad" value="<?=$vehiculo->getAntiguedad()?>">
        </div>
        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" class="form-control" id="precio" name="precio" value="<?=$vehiculo->getPrecio()?>">
        </div>
        <input type="button" class="btn btn-primary" onclick="peticionPUT()" value="Actualizar Datos">
    </form>

    <script>
        function peticionPUT(){
            let marca = document.getElementById('marca');
            let modelo = document.getElementById('modelo');
            let antiguedad = document.getElementById('antiguedad');
            let precio = document.getElementById('precio');

            const myHeaders = new Headers();
            myHeaders.append("Content-Type", "application/json");

            const raw = JSON.stringify({
                "marca" : marca.value,
                "modelo" : modelo.value,
                "antiguedad" : antiguedad.value,
                "precio" : precio.value
            });

            const requestOptions = {
                method: "PUT",
                headers: myHeaders,
                body: raw,
                redirect: "follow"
            };

            fetch("http://localhost:8080/vehiculo/<?=$vehiculo->getId()?>", requestOptions)
                .then((response) => response.text())
                .then((result) => redireccionarAInfoVehiculo())
                .catch((error) => console.error(error));
        }

        function redireccionarAInfoVehiculo() {
            window.location.replace("http://localhost:8080/vehiculo/<?=$vehiculo->getId()?>");
        }
    </script>
<?php
include_once DIRECTORIO_TEMPLATE_BACKEND . "footer.php";
