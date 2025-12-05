<?php
$titulo="Administración del Taller";
include_once DIRECTORIO_TEMPLATE_BACKEND . "head.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "header.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "aside.php";
$tituloSeccion="Todas las ventas";
include_once DIRECTORIO_TEMPLATE_BACKEND . "main.php";
?>

<div class="row">
    <?php
    foreach ($ventas as $venta){
    ?>
        <div class="card m-1" style="width: 18rem;">
            <img src="<?=DIRECTORIO_IMG_BACKEND?>venta.png" class="card-img-top">
            <div class="card-body">
                <h5 class="card-title">Venta ID: <?=$venta->getId()?></h5>
                <p class="card-text">Fecha: <?=$venta->getFecha()->format('Y/m/d')?></p>
                <p class="card-text"><?=$venta->getPrecioVenta()?>€</p>
                <a href="/venta/<?=$venta->getId()?>" class="btn btn-primary">Ver Más Datos</a>
            </div>
        </div>
    <?php } ?>
</div>

<?php
include_once DIRECTORIO_TEMPLATE_BACKEND . "footer.php";