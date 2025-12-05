<?php

namespace App\Model;

use App\Class\Coche;
use App\Class\Furgoneta;
use App\Class\Reparacion;
use App\Class\User;
use App\Class\Venta;
use App\Enum\TipoVehiculo;
use PDO;
use PDOException;
use Ramsey\Uuid\Uuid;

class VentaModel
{
    public static function loadVentaById(string $id){
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }

        //$sql = "SELECT * FROM venta WHERE id=?";
        $sql = "SELECT * FROM venta WHERE id=:id";

        $sentenciaPreparada=$conexion->prepare($sql);
        $sentenciaPreparada->bindValue(':id',$id);
        $sentenciaPreparada->execute();

        $resultado = $sentenciaPreparada->fetch(PDO::FETCH_ASSOC);
        return Reparacion::createFromArray($resultado);
    }

    public static function getAllVentas() : ?array
    {
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return null;
        }

        $sql = "SELECT * FROM venta";
        $sentenciaPreparada=$conexion->prepare($sql);
        $sentenciaPreparada->execute();
        $resultado = $sentenciaPreparada->fetchAll(PDO::FETCH_ASSOC);

        if($resultado){
            $ventas = [];
            foreach ($resultado as $venta) {
                $ventas[] = Venta::createFromArray($venta);
            }
            return $ventas;
        } else {
            return null;
        }
    }

    public static function saveVenta(Venta $venta) : bool{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return false;
        }

        $sql = "INSERT INTO venta (id, fecha, precioVenta) VALUES (:id, :fecha, :precioVenta)";
        $sentenciaPreparada=$conexion->prepare($sql);
        $sentenciaPreparada->bindValue(':id',$venta->getId());
        $sentenciaPreparada->bindValue(':fecha',$venta->getFecha()->format('Y/m/d'));
        $sentenciaPreparada->bindValue(':precioVenta',$venta->getPrecioVenta());

        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }

    public static function updateVenta(Venta $venta) : bool{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return false;
        }

        $ventaUpdate = VentaModel::loadVentaById($venta->getId());
        $sql = "UPDATE venta SET fecha = :fecha, precioVenta = :precioVenta WHERE id = :id";
        $sentenciaPreparada=$conexion->prepare($sql);
        $sentenciaPreparada->bindValue(':id',$venta->getId());
        $sentenciaPreparada->bindValue(':fecha',$venta->getFecha()->format('Y/m/d'));
        $sentenciaPreparada->bindValue(':precio',$venta->getPrecioVenta());

        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }

    public static function getVentaById($id) : ?Venta{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return null;
        }

        $sql = "SELECT * FROM venta WHERE id = ?";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue(1, $id);

        $sentenciaPreparada->execute();

        $resultado = $sentenciaPreparada->fetch(PDO::FETCH_ASSOC);
        if($resultado){
            $venta = Venta::createFromArray($resultado);
            return $venta;
        } else {
            return null;
        }
    }

    public static function deleteVentaById($id) : bool{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return false;
        }

        $sql = "DELETE FROM venta WHERE id = ?";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue(1, $id);

        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }

    public static function deleteAllVentas() : bool{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return false;
        }

        $sql = "Truncate ventas";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }
}