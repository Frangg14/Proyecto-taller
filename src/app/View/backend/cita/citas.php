<?php
use App\Enum\EstadoCita;
$titulo="Administración de vehiculos";
include_once DIRECTORIO_TEMPLATE_BACKEND . "head.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "header.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "aside.php";
$tituloSeccion="Todos las citas";
include_once DIRECTORIO_TEMPLATE_BACKEND . "main.php";
?>

<div class="row">
    <?php
    foreach ($citas as $cita){
    ?>
    <div class="card m-1" style="width: 18rem;">
        <div class="card-body">
            <h5 class="card-title">Cita</h5>
            <p class="card-text"><?=$cita->getId()?></p>
            <p class="card-text"><?=$cita->getMotivo()?></p>
            <a href="/cita/<?=$cita->getId()?>" class="btn btn-primary">Ver Más Datos</a>
        </div>
    </div>
    <?php } ?>
</div>

<?php
include_once DIRECTORIO_TEMPLATE_BACKEND . "footer.php";