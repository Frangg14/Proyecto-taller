<?php

namespace App\Model;

use App\Class\User;
use App\Enum\UserType;
use PDO;
use PDOException;
use Ramsey\Uuid\Uuid;

class UserModel
{
    public static function loadUserById(string $id):User{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }

        //$sql = "SELECT * FROM user WHERE id=?";
        $sql = "SELECT * FROM user WHERE id=:id";

        $sentenciaPreparada=$conexion->prepare($sql);
        //$sentenciaPreparada->bindValue(1,$uuid);
        $sentenciaPreparada->bindValue('id',$id);

        $sentenciaPreparada->execute();
        $resultado=$sentenciaPreparada->fetch(PDO::FETCH_ASSOC);

        return User::createFromArray($resultado);
    }


    public static function getAllUsers() : ?array{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return null;
        }

        $sql = "SELECT * FROM user";
        $sentenciaPreparada = $conexion->prepare($sql);
        $sentenciaPreparada->execute();

        $resultado = $sentenciaPreparada->fetchAll(PDO::FETCH_ASSOC);

        if($resultado){
            $usuarios = [];
            foreach ($resultado as $user) {
                $usuarios[] = User::createFromArray($user);
            }
            return $usuarios;
        } else {
            return null;
        }
    }

    public static function saveUser(User $user) : bool
    {
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return false;
        }

        $sql = "INSERT INTO user values (:id, :nombre, :email, :passwd, :direccion, :telefono, :type)";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue("id", $user->getId());
        $sentenciaPreparada->bindValue("nombre", $user->getNombre());
        $sentenciaPreparada->bindValue("email", $user->getEmail());
        $sentenciaPreparada->bindValue("passwd", $user->getPasswd());
        $sentenciaPreparada->bindValue("direccion", $user->getDireccion());
        $sentenciaPreparada->bindValue("telefono", $user->getTelefono());
        $sentenciaPreparada->bindValue("type", $user->getType()->name);

        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }


    public static function getUserById($id) : ?User{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return null;
        }

        $sql = "SELECT * FROM user WHERE id = ?";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue(1, $id);

        $sentenciaPreparada->execute();

        $resultado = $sentenciaPreparada->fetch(PDO::FETCH_ASSOC);
        if($resultado){
            $usuario = User::createFromArray($resultado);
            return $usuario;
        } else {
            return null;
        }
    }

    public static function getUserByNombre(string $nombre) : ?User
    {
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return null;
        }

        $sql = "SELECT * FROM user WHERE nombre = ?";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue(1, $nombre);

        $sentenciaPreparada->execute();

        $resultado = $sentenciaPreparada->fetch(PDO::FETCH_ASSOC);
        if($resultado){
            $usuario = User::createFromArray($resultado);
            return $usuario;
        } else {
            return null;
        }
    }

    public static function getUserByEmail(string $email) : ?User
    {
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return null;
        }

        $sql = "SELECT * FROM user WHERE email = ?";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue(1, $email);

        $sentenciaPreparada->execute();

        $resultado = $sentenciaPreparada->fetch(PDO::FETCH_ASSOC);
        if($resultado){
            $usuario = User::createFromArray($resultado);
            return $usuario;
        } else {
            return null;
        }
    }

    public static function deleteUserById($id) : bool {
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return false;
        }

        $sql = "DELETE FROM user WHERE id = ?";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue(1, $id);

        $sentenciaPreparada->execute();

       if($sentenciaPreparada->rowCount() > 0){
           return true;
       } else {
           return false;
       }
    }

    public static function deleteAllUsers() : bool {
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return false;
        }

        $sql = "Truncate user";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }

    public static function updateUser(User $user) : bool {
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return false;
        }

        $sql = "UPDATE user SET nombre=:nombre, direccion=:direccion, telefono=:telefono, email=:email, passwd=:passwd WHERE id=:id";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue("id", $user->getId());
        $sentenciaPreparada->bindValue("nombre", $user->getNombre());
        $sentenciaPreparada->bindValue("email", $user->getEmail());
        $sentenciaPreparada->bindValue("passwd", $user->getPasswd());
        $sentenciaPreparada->bindValue("direccion", $user->getDireccion());
        $sentenciaPreparada->bindValue("telefono", $user->getTelefono());

        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }
}