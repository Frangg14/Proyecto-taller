<?php

$titulo = "Administración del taller";

include_once "template/head.admin.php";
include_once "template/header.admin.php";
include_once "template/aside.admin.php";

$tituloSeccion = "Resumen";
include_once "template/main.header.admin.php";

$vehiculos=[
    [
        "tipo" => "Coche",
        "marca" => "Fiat Marea",
        "kilometraje" => 200000,
    ],
    [
            "tipo" => "Coche",
            "marca" => "Mercedes-Benz",
            "kilometraje" => 1200,
    ],
    [
            "tipo" => "Coche",
            "marca" => "Seat León",
            "kilometraje" => 90000,
    ]
]

?>

    <table class="table">
        <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Tipo</th>
            <th scope="col">Marca</th>
            <th scope="col">Kilometraje</th>
        </tr>
        </thead>
        <tbody>
        <?php
            for($i=0;$i<count($vehiculos);$i++){
                echo "<tr><th scope='row'>". $i+1 . "</th>";
                echo "<td>" . $vehiculos[$i]["tipo"] . "</td>";
                echo "<td>" . $vehiculos[$i]["marca"] . "</td>";
                echo "<td>" . $vehiculos[$i]["kilometraje"] . "</td>";
                echo "</tr>";
            }
        ?>
        </tbody>
    </table>

<?php
include_once "template/footer.admin.php";