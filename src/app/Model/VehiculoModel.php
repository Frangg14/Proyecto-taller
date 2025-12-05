<?php

namespace App\Model;

use App\Class\User;
use App\Class\Vehiculo;
use App\Enum\TipoVehiculo;
use PDO;
use PDOException;
use Ramsey\Uuid\Uuid;

class VehiculoModel
{
    public static function loadVehiculoByUuid(string $id) : Vehiculo
    {
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }

        //$sql = "SELECT * FROM vehiculo WHERE id=?";
        $sql = "SELECT * FROM vehiculo WHERE id=:id";

        $sentenciaPreparada=$conexion->prepare($sql);
        $sentenciaPreparada->bindValue(':id',$id);
        $sentenciaPreparada->execute();
        $resultado=$sentenciaPreparada->fetch(PDO::FETCH_ASSOC);

        return Vehiculo::createFromArray($resultado);
    }

    public static function getAllVehiculos() : ?array{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return null;
        }

        $sql = "SELECT * FROM vehiculo";
        $sentenciaPreparada = $conexion->prepare($sql);
        $sentenciaPreparada->execute();

        $resultado = $sentenciaPreparada->fetchAll(PDO::FETCH_ASSOC);

        if($resultado){
            $vehiculos = [];
            foreach ($resultado as $vehiculo) {
                $vehiculos[] = Vehiculo::createFromArray($vehiculo);
            }
            return $vehiculos;
        } else {
            return null;
        }
    }

    public static function saveVehiculo(Vehiculo $vehiculo) : bool{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return false;
        }

        $sql = "INSERT INTO vehiculo(id, marca, modelo, precio, antiguedad, tipo) values (:id, :marca, :modelo, :precio, :antiguedad, :tipo)";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue(":id", $vehiculo->getId());
        $sentenciaPreparada->bindValue(":marca", $vehiculo->getMarca());
        $sentenciaPreparada->bindValue(":modelo", $vehiculo->getModelo());
        $sentenciaPreparada->bindValue(":precio", $vehiculo->getPrecio());
        $sentenciaPreparada->bindValue(":antiguedad", $vehiculo->getAntiguedad());
        $sentenciaPreparada->bindValue(":tipo", $vehiculo->getTipo()->name);

        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }

    public static function updateVehiculo(Vehiculo $vehiculo) : bool{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return false;
        }

        $sql = "UPDATE vehiculo SET marca = :marca, modelo = :modelo, precio = :precio, antiguedad = :antiguedad, tipo = :tipo WHERE id=:id";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue(":marca", $vehiculo->getMarca());
        $sentenciaPreparada->bindValue(":modelo", $vehiculo->getModelo());
        $sentenciaPreparada->bindValue(":precio", $vehiculo->getPrecio());
        $sentenciaPreparada->bindValue(":antiguedad", $vehiculo->getAntiguedad());
        $sentenciaPreparada->bindValue(":tipo", $vehiculo->getTipo()->name);
        $sentenciaPreparada->bindValue(":id", $vehiculo->getId());

        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }

    public static function getVehiculoById($id) : ?Vehiculo{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return null;
        }

        $sql = "SELECT * FROM vehiculo WHERE id = ?";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue(1, $id);

        $sentenciaPreparada->execute();

        $resultado = $sentenciaPreparada->fetch(PDO::FETCH_ASSOC);
        if($resultado){
            $vehiculo = Vehiculo::createFromArray($resultado);
            return $vehiculo;
        } else {
            return null;
        }
    }

    public static function getVehiculoByMarca($marca) : ?Vehiculo{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return null;
        }

        $sql = "SELECT * FROM vehiculo WHERE marca = ?";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue(1, $marca);

        $sentenciaPreparada->execute();

        $resultado = $sentenciaPreparada->fetch(PDO::FETCH_ASSOC);
        if($resultado){
            $vehiculo = Vehiculo::createFromArray($resultado);
            return $vehiculo;
        } else {
            return null;
        }
    }

    public static function deleteVehiculoById($id) : bool{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return false;
        }

        $sql = "DELETE FROM vehiculo WHERE id = ?";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue(1, $id);

        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }

    public static function deleteAllVehiculos() : bool{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return false;
        }

        $sql = "Truncate vehiculo";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }
}