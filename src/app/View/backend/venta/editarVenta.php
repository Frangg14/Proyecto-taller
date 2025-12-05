<?php
$titulo="Administración del Taller";
include_once DIRECTORIO_TEMPLATE_BACKEND . "head.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "header.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "aside.php";
$tituloSeccion="Editar la venta " . $venta->getId();
include_once DIRECTORIO_TEMPLATE_BACKEND . "main.php";
?>


    <form>
        <div class="mb-3">
            <label for="fecha" class="form-label">Fecha</label>
            <input type="date" class="form-control" id="fecha" name="fecha" value="<?=$venta->getFecha()->format('Y/m/d')?>">
        </div>
        <div class="mb-3">
            <label for="precioVenta" class="form-label">Precio Venta</label>
            <input type="number" class="form-control" id="precioVenta" name="precioVenta" value="<?=$venta->getPrecioVenta()?>">
        </div>
        <input type="button" class="btn btn-primary" onclick="peticionPUT()" value="Actualizar Datos">
    </form>

    <script>
        function peticionPUT(){
            let fecha = document.getElementById('fecha');
            let precioVenta = document.getElementById('precioVenta');

            const myHeaders = new Headers();
            myHeaders.append("Content-Type", "application/json");

            const raw = JSON.stringify({
                "fecha" : fecha.value,
                "precioVenta" : precioVenta.value
            });

            const requestOptions = {
                method: "PUT",
                headers: myHeaders,
                body: raw,
                redirect: "follow"
            };

            fetch("http://localhost:8080/venta/<?=$venta->getId()?>", requestOptions)
                .then((response) => response.text())
                .then((result) => redireccionarAInfoVenta())
                .catch((error) => console.error(error));
        }

        function redireccionarAInfoVenta() {
            window.location.replace("http://localhost:8080/venta/<?=$venta->getId()?>");
        }
    </script>
<?php
include_once DIRECTORIO_TEMPLATE_BACKEND . "footer.php";