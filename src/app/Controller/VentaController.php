<?php

namespace App\Controller;

use App\Class\Venta;
use App\Interface\ControllerInterface;
use App\Model\VentaModel;
use Ramsey\Uuid\Uuid;

class VentaController implements ControllerInterface
{

    public function index()
    {
        $ventas = VentaModel::getAllVentas();
        //Llamar a la vista que represente a estos usuarios
        include_once DIRECTORIO_VISTAS_BACKEND."venta/ventas.php";
    }

    public function create(){
        include_once DIRECTORIO_VISTAS_BACKEND."venta/createVenta.php";
    }

    public function show($id)
    {
        //Recuperar los datos de la venta con el valor de la $id desde la BBDD
        $venta = VentaModel::getVentaById($id);

        //Mostrar los datos de la venta con una vista
        include_once DIRECTORIO_VISTAS_BACKEND."venta/mostrarVenta.php";
    }

    public function store()
    {
        //Estos son los datos que recibo en la petición POST
        var_dump($_POST);

        //Validar los datos
        $resultado = Venta::validateVentaCreation($_POST);

        if (is_array($resultado)) {
            //Se ha producido un error en la validación del usuario
            return include_once DIRECTORIO_VISTAS_BACKEND . "venta/createVenta.php";
        }
        $ventas = VentaModel::saveVenta($resultado);
        if($ventas){
            return include_once DIRECTORIO_VISTAS_BACKEND."venta/ventas.php";
        } else {
            return include_once DIRECTORIO_VISTAS_BACKEND . "venta/createVenta.php";
        }
    }

    public function edit($id){
        if(isset($_SESSION['user']) && $_SESSION['user']->isAdmin()){
            //Buscar en la BBDD la venta con su id el valor de $id
            $venta = VentaModel::getVentaById($id);
        } else {
            $error = "No tiene permisos para acceder a este recurso";
            include_once DIRECTORIO_VISTAS_BACKEND . "error.php";
        }
        //Presentarioamos la vista de edición de los datos del usuario
        include_once DIRECTORIO_VISTAS_BACKEND."venta/editarVenta.php";
    }

    public function update($id)
    {
        var_dump($_POST);

        $resultado = Venta::validateVentaUpdate($_POST);

        if (is_array($resultado)) {
            // Hubo errores de validación
            return include_once DIRECTORIO_VISTAS_BACKEND . "venta/editarVenta.php";
        }

        $ventas = VentaModel::updateVenta($resultado);
        if ($ventas) {
            return include_once DIRECTORIO_VISTAS_BACKEND . "venta/ventas.php";
        } else {
            return include_once DIRECTORIO_VISTAS_BACKEND . "venta/editarVentas.php";
        }
    }

    public function destroy($id)
    {
        VentaModel::deleteVentaById($id);
    }

    public function verify(){
        var_dump($_POST);
    }

    public function destroyAll(){
        VentaModel::deleteAllVentas();
    }
}