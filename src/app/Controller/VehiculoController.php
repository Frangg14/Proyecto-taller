<?php

namespace App\Controller;

use App\Class\Vehiculo;
use App\Interface\ControllerInterface;
use App\Model\VehiculoModel;

class VehiculoController implements ControllerInterface
{
    public function index(){
        if(isset($_SESSION['user'])){
            $vehiculos = VehiculoModel::getAllVehiculos();
        } else {
            $error = "No tiene permisos para acceder a este recurso";
            include_once DIRECTORIO_VISTAS_BACKEND . "error.php";
        }
        //Llamar a la vista que represente a estos usuarios
        include_once DIRECTORIO_VISTAS_BACKEND."vehiculo/vehiculos.php";
    }

    public function create(){
        include_once DIRECTORIO_VISTAS_BACKEND."vehiculo/createVehiculo.php";
    }
    public function show($id){
        //Recuperar los datos del usuario con el valor de la $id desde la BBDD
        $vehiculo = VehiculoModel::getVehiculoById($id);

        //Mostrar los datos del usuario con una vista
        include_once DIRECTORIO_VISTAS_BACKEND."vehiculo/mostrarVehiculo.php";
    }
    public function store(){
        var_dump($_POST);

        $resultado = Vehiculo::validateVehiculoCreation($_POST);

        if (is_array($resultado)) {
            // Hubo errores de validación
            return include_once DIRECTORIO_VISTAS_BACKEND . "vehiculo/createVehiculo.php";
        }

        $vehiculos = VehiculoModel::saveVehiculo($resultado);
        if ($vehiculos) {
            return include_once DIRECTORIO_VISTAS_BACKEND . "vehiculo/vehiculos.php";
        } else {
            return include_once DIRECTORIO_VISTAS_BACKEND . "vehiculo/createVehiculo.php";
        }
    }
    public function update($id){
        var_dump($_POST);

        $resultado = Vehiculo::validateVehiculoUpdate($_POST);

        if (is_array($resultado)) {
            // Hubo errores de validación
            return include_once DIRECTORIO_VISTAS_BACKEND . "vehiculo/editarVehiculo.php";
        }

        $vehiculos = VehiculoModel::updateVehiculo($resultado);
        if ($vehiculos) {
            return include_once DIRECTORIO_VISTAS_BACKEND . "vehiculo/vehiculos.php";
        } else {
            return include_once DIRECTORIO_VISTAS_BACKEND . "vehiculo/editarVehiculo.php";
        }
    }

    public function edit($id)
    {
        if(isset($_SESSION['user']) && $_SESSION['user']->isAdmin()){
            //Buscar en la BBDD el vehículo con su id el valor de $id
            $vehiculo = VehiculoModel::getVehiculoById($id);
        } else {
            $error = "No tiene permisos para acceder a este recurso";
            include_once DIRECTORIO_VISTAS_BACKEND . "error.php";
        }
        //Presentarioamos la vista de edición de los datos del usuario
        include_once DIRECTORIO_VISTAS_BACKEND."vehiculo/editarVehiculo.php";
    }
    public function destroy($id){
        VehiculoModel::deleteVehiculoById($id);
    }
    public function verify(){
        var_dump($_POST);
    }

    public function destroyAll(){
        VehiculoModel::deleteAllVehiculos();
    }
}