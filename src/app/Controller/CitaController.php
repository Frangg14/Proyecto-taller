<?php

namespace App\Controller;

use App\Class\Cita;
use App\Interface\ControllerInterface;
use App\Model\CitaModel;
use Ramsey\Uuid\Uuid;

class CitaController implements ControllerInterface
{
    public function index(){
        if(isset($_SESSION['user'])){
            $citas = CitaModel::getAllCitas();
        } else {
            $error = "No tiene permisos para acceder a este recurso";
            include_once DIRECTORIO_VISTAS_BACKEND . "error.php";
        }
        //Llamar a la vista que represente a estos usuarios
        include_once DIRECTORIO_VISTAS_BACKEND."cita/citas.php";
    }
    public function create(){
        include_once DIRECTORIO_VISTAS_BACKEND."cita/createCita.php";
    }
    public function show($id){
        //Recuperar los datos del usuario con el valor de la $id desde la BBDD
        $cita = CitaModel::getCitaById($id);

        //Mostrar los datos del usuario con una vista
        include_once DIRECTORIO_VISTAS_BACKEND."cita/mostrarCita.php";
    }
    public function store(){
        //Estos son los datos que recibo en la petición POST
        //var_dump($_POST);

        //Validar los datos
        $resultado = Cita::validateCitaCreation($_POST);

        if (is_array($resultado)) {
            //Se ha producido un error en la validación del usuario
            return include_once DIRECTORIO_VISTAS_BACKEND . "cita/createCita.php";
        }
        $citas = CitaModel::saveCita($resultado);
        if($citas){
            return include_once DIRECTORIO_VISTAS_BACKEND."cita/citas.php";
        } else {
            return include_once DIRECTORIO_VISTAS_BACKEND."cita/createCita.php";
        }
    }
    public function update($id){
        var_dump($_POST);

        $resultado = Cita::validateCitaUpdate($_POST);
        if (is_array($resultado)) {
            return include_once DIRECTORIO_VISTAS_BACKEND . "cita/editarCita.php";
        }
        $citas = CitaModel::updateCita($id);
        if($citas){
            return include_once DIRECTORIO_VISTAS_BACKEND."cita/citas.php";
        } else {
            return include_once DIRECTORIO_VISTAS_BACKEND."cita/editarCita.php";
        }
    }
    public function edit($id)
    {
        //Buscar en la BBDD el vehiculo con id el valor de $id
        if (isset($_SESSION['user']) && $_SESSION['user']->isAdmin()){
            $cita = CitaModel::getCitaById($id);
        } else {
            $error = "No tiene permisos para acceder a este recurso";
            include_once DIRECTORIO_VISTAS_BACKEND . "error.php";
        }
        //Presentarioamos la vista de edición de los datos del usuario
        include_once DIRECTORIO_VISTAS_BACKEND."cita/editarCita.php";
    }
    public function destroy($id){
        CitaModel::deleteCitaById($id);
    }
    public function verify(){
        var_dump($_POST);
    }

    public function destroyAll(){
        CitaModel::deleteAllCitas();
    }
}