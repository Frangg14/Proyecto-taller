<?php
$titulo="Administración del Taller";
include_once DIRECTORIO_TEMPLATE_BACKEND . "head.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "header.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "aside.php";
$tituloSeccion="Todos los usuarios";
include_once DIRECTORIO_TEMPLATE_BACKEND . "main.php";
?>

    <div class="row">
        <?php
        if($usuarios){
            foreach ($usuarios as $usuario){
            ?>
            <div class="card m-1" style="width: 18rem;">
                <img src="<?=DIRECTORIO_IMG_BACKEND?>user_generic.png" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title"><?=$usuario->getNombre()?></h5>
                    <p class="card-text"><?=$usuario->getEmail()?></p>
                    <a href="/user/<?=$usuario->getId()?>" class="btn btn-primary">Ver Más Datos</a>
                </div>
            </div>
        <?php }
        } else {?>
            <div>
                <p>No hay usuarios disponibles en el sistema</p>
            </div>
        <?php } ?>
    </div>

<?php
include_once DIRECTORIO_TEMPLATE_BACKEND . "footer.php";
