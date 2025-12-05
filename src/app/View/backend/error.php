<?php
$titulo="Administración del Taller";
include_once DIRECTORIO_TEMPLATE_BACKEND . "head.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "header.php";
include_once DIRECTORIO_TEMPLATE_BACKEND . "aside.php";
$tituloSeccion="Error de permisos";
include_once DIRECTORIO_TEMPLATE_BACKEND . "main.php";
?>

    <h1 class="h-100"><?=$error;?></h1>

<?php
include_once DIRECTORIO_TEMPLATE_BACKEND . "footer.php";
