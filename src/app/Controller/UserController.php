<?php

namespace App\Controller;

use App\Class\User;
use App\Enum\UserType;
use App\Interface\ControllerInterface;
use App\Model\UserModel;
use Ramsey\Uuid\Uuid;

class UserController implements ControllerInterface
{
    public function index(){
        if(isset($_SESSION['user']) && $_SESSION['user']->isAdmin()){
            $usuarios = UserModel::getAllUsers();
        } else {
            $error = "No tiene permisos para acceder a este recurso";
            include_once DIRECTORIO_VISTAS_BACKEND . "error.php";
        }

        //Llamar a la vista que represente a estos usuarios
        include_once DIRECTORIO_VISTAS_BACKEND."user/usuarios.php";
    }
    public function create(){
        include_once DIRECTORIO_VISTAS_BACKEND."user/createUser.php";
    }
    public function show($id){
        //Recuperar los datos del usuario con el valor de la $id desde la BBDD
        $usuario = UserModel::getUserById($id);

        //Mostrar los datos del usuario con una vista
        include_once DIRECTORIO_VISTAS_BACKEND."user/mostrarUsuario.php";
    }
    public function store(){
        //Estos son los datos que recibo en la petición POST
        //var_dump($_POST);

        //Validar los datos
        $errores = User::validateUserCreation($_POST);

        if (is_array($errores)) {
            //Se ha producido un error en la validación del usuario
            return include_once DIRECTORIO_VISTAS_BACKEND . "user/createUser.php";
        } else {
            //No se ha producido un error y hay que almacenar el usuario
            $usuario = User::createFromArray($_POST);
            //Guardamos en la BBDD
            return UserModel::saveUser($usuario);

           header("Location: /user");
           exit();
        }

    }

    public function edit($id)
    {
        //Buscar en la BBDD el usuario con id el valor de $id
        $usuario = UserModel::getUserById($id);
        //Presentariamos la vista de edición de los datos del usuario
        include_once DIRECTORIO_VISTAS_BACKEND."user/editarUsuario.php";
    }
    public function update($id){
        //Tomar los datos de una petición PUT

        $put=json_decode(file_get_contents("php://input"),true);

        $put['id'] = $id;

        $resultado = User::validateUserUpdate($put);

        if(is_array($resultado)){
            http_response_code(400);
            return json_encode([
                "error" => true,
                "mensaje" => "Ha habido un error en la verificación",
                "data" => $resultado,
                "code" => 400
            ]);
        } else {
            $oldUser = UserModel::getUserById($id);
            $newUser = User::editFromArray($oldUser, $put);
            UserModel::updateUser($newUser);
            http_response_code(201);
            return json_encode([
                "error" => false,
                "mensaje" => "Datos actualizados correctamente",
                "data" => $newUser,
                "code" => 201
            ]);
        }
    }
    public function destroy($id){
        UserModel::deleteUserById($id);
    }

    public function destroyAll(){
        UserModel::deleteAllUsers();
    }
    public function verify() : void{
        $usuario = UserModel::getUserByNombre($_POST["nombre"]);
        if($usuario != null){
            $error = "Nombre de usuario no encontrado";
        }
        if(password_verify($_POST['passwd'],$usuario->getPasswd())){
            $_SESSION['user'] = $usuario;
            if($usuario->getType()===UserType::ADMIN){
                header("Location: /user");
            } else {
                header("Location: /vehiculos");
            }
        } else {
            $error = "No se ha podido iniciar sesión. Nombre de usuario o contraseña incorrectos";
            include_once DIRECTORIO_VISTAS_FRONTEND . "login.php";
        }
        //include_once DIRECTORIO_VISTAS_BACKEND . "vehiculo/vehiculos.php";
    }
    public function logout(){
        session_destroy();
        header("Location: /");
    }
}