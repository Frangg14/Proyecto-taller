<?php
$titulo="Administración del Taller";
include_once DIRECTORIO_TEMPLATE_BACKEND . "head.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "header.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "aside.php";
$tituloSeccion="Todas las reparaciones";
include_once DIRECTORIO_TEMPLATE_BACKEND . "main.php";
?>

<div class="row">
    <?php
        foreach ($reparaciones as $reparacion) { ?>
            <div class="card m-1" style="width: 18rem;">
                <img src="<?=DIRECTORIO_IMG_BACKEND?>reparacion.png" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title"><?=$reparacion->getDescripcion()?></h5>
                    <p class="card-text"><?=$reparacion->getId()?></p>
                    <p class="card-text"><?=$reparacion->getCosto()?>€</p>
                    <p class="card-text">Fecha inicio: <?=$reparacion->getFechaInicio()->format('Y/m/d')?></p>
                    <p class="card-text">Fecha final (prevista): <?=$reparacion->getFechaFin()->format('Y/m/d')?></p>
                    <a href="/reparacion/<?=$reparacion->getId()?>" class="btn btn-primary">Ver Más Datos</a>
                </div>
            </div>
        <?php } ?>
</div>

<?php
include_once DIRECTORIO_TEMPLATE_BACKEND . "footer.php";
