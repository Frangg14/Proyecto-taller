<?php
use App\Enum\TipoVehiculo;
$titulo="Administración de vehiculos";
include_once DIRECTORIO_TEMPLATE_BACKEND . "head.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "header.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "aside.php";
$tituloSeccion="Todos los vehículos";
include_once DIRECTORIO_TEMPLATE_BACKEND . "main.php";
?>

    <div class="row">
        <?php
        foreach ($vehiculos as $vehiculo){
            ?>
            <div class="card m-1" style="width: 18rem;">
                <img src="<?=DIRECTORIO_IMG_BACKEND?>coche.png" alt="imágen del vehiculo" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title"><?=$vehiculo->getMarca();?> <?=$vehiculo->getModelo();?></h5>
                    <p class="card-text"><?php

                        switch ($vehiculo->getTipo()){
                            case TipoVehiculo::COCHE:
                                echo "Coche";
                                break;
                                case TipoVehiculo::MOTO:
                                    echo "Moto";
                                    break;
                            case TipoVehiculo::FURGONETA:
                                echo "Furgoneta";
                                break;
                        }
                        ?></p>
                    <p class="card-text"><?=$vehiculo->getAntiguedad();?> años de antigüedad</p>
                    <p class="card-text"><?=$vehiculo->getPrecio();?>€</p>
                    <a href="/vehiculo/<?=$vehiculo->getId()?>" class="btn btn-primary">Ver Más Datos</a>
                </div>
            </div>
        <?php } ?>
    </div>

<?php
include_once DIRECTORIO_TEMPLATE_BACKEND . "footer.php";
