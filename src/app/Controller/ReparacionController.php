<?php

namespace App\Controller;

use App\Class\Reparacion;
use App\Interface\ControllerInterface;
use App\Model\ReparacionModel;
use Ramsey\Uuid\Uuid;

class ReparacionController implements ControllerInterface
{
    public function index(){
        if(isset($_SESSION['user'])){
            $reparaciones = ReparacionModel::getAllReparaciones();
        } else {
            $error = "No tiene permisos para acceder a este recurso";
            include_once DIRECTORIO_VISTAS_BACKEND . "error.php";
        }
        //Llamar a la vista que represente a estos usuarios
        include_once DIRECTORIO_VISTAS_BACKEND."reparacion/reparaciones.php";
    }
    public function create()
    {
        include_once DIRECTORIO_VISTAS_BACKEND."reparacion/createReparacion.php";
    }
    public function show($id){
        //Recuperar los datos del usuario con el valor de la $id desde la BBDD
        $reparacion = ReparacionModel::getReparacionById($id);

        //Mostrar los datos del usuario con una vista
        include_once DIRECTORIO_VISTAS_BACKEND."reparacion/mostrarReparacion.php";
    }
    public function store(){
        //Estos son los datos que recibo en la petición POST
        //var_dump($_POST);

        //Validar los datos
        $resultado = Reparacion::validateReparacionCreation($_POST);

        if (is_array($resultado)) {
            //Se ha producido un error en la validación del usuario
            return include_once DIRECTORIO_VISTAS_BACKEND . "reparacion/createReparacion.php";
        }
        $reparaciones = ReparacionModel::saveReparacion($resultado);
        if($reparaciones){
            return include_once DIRECTORIO_VISTAS_BACKEND."reparacion/reparaciones.php";
        } else {
            return include_once DIRECTORIO_VISTAS_BACKEND."reparacion/createReparacion.php";
        }
    }

    public function edit($id)
    {
        var_dump($_POST);

        $resultado = Reparacion::validateReparacionUpdate($_POST);
        if(is_array($resultado)){
            return include_once DIRECTORIO_VISTAS_BACKEND."reparacion/editarReparacion.php";
        }
        $reparaciones = ReparacionModel::updateReparacion($resultado);
        if($reparaciones){
            return include_once DIRECTORIO_VISTAS_BACKEND."reparacion/reparaciones.php";
        } else {
            return include_once DIRECTORIO_VISTAS_BACKEND."reparacion/createReparacion.php";
        }
    }
    public function update($id){
        //Buscar en la BBDD la reparación con id el valor de $id
        if (isset($_SESSION['user']) && $_SESSION['user']->isAdmin()){
            $reparacion = ReparacionModel::getReparacionById($id);
        } else {
            $error = "No tiene permisos para acceder a este recurso";
            include_once DIRECTORIO_VISTAS_BACKEND . "error.php";
        }
        //Presentarioamos la vista de edición de los datos del usuario
        include_once DIRECTORIO_VISTAS_BACKEND."reparacion/editarReparacion.php";
    }
    public function destroy($id){
        ReparacionModel::deleteReparacionById($id);
    }
    public function verify() : void{
        var_dump($_POST);
    }

    public function destroyAll()
    {
        ReparacionModel::deleteAllReparaciones();
    }
}