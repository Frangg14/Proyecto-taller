<?php

namespace App\Model;

use App\Class\Reparacion;
use PDO;
use PDOException;
class ReparacionModel
{
    public static function loadReparacionById(string $id): Reparacion{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }

        //$sql = "SELECT * FROM reparacion WHERE id=?";
        $sql = "SELECT * FROM reparacion WHERE id=:id";

        $sentenciaPreparada=$conexion->prepare($sql);
        $sentenciaPreparada->bindValue(':id',$id);
        $sentenciaPreparada->execute();

        $resultado  = $sentenciaPreparada->fetch(PDO::FETCH_ASSOC);
        return Reparacion::createFromArray($resultado);
    }

    public static function getAllReparaciones() : ?array{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return null;
        }

        $sql = "SELECT * FROM reparacion";
        $sentenciaPreparada=$conexion->prepare($sql);
        $sentenciaPreparada->execute();
        $resultado = $sentenciaPreparada->fetchAll(PDO::FETCH_ASSOC);

        if($resultado){
            $reparaciones = [];
            foreach ($resultado as $reparacion) {
                $reparaciones[] = Reparacion::createFromArray($reparacion);
            }
            return $reparaciones;
        } else {
            return null;
        }
    }
    public static function saveReparacion(Reparacion $reparacion) : bool{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return false;
        }

        $sql = "INSERT INTO reparacion (id, fechaInicio, fechaFin, costo, descripcion, estadoReparacion) values (:id,:fechaInicio,:fechaFin, :costo, :descripcion, :estadoReparacion)";
        $sentenciaPreparada=$conexion->prepare($sql);
        $sentenciaPreparada->bindValue(':id',$reparacion->getId());
        $sentenciaPreparada->bindValue(':fechaInicio',$reparacion->getFechaInicio()->format('Y-m-d'));
        $sentenciaPreparada->bindValue(':fechaFin',$reparacion->getFechaFin()->format('Y-m-d'));
        $sentenciaPreparada->bindValue(':costo',$reparacion->getCosto());
        $sentenciaPreparada->bindValue(':descripcion',$reparacion->getDescripcion());
        $sentenciaPreparada->bindValue('estadoReparacion',$reparacion->getEstadoReparacion()->name);

        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }

    public static function updateReparacion(Reparacion $reparacion) : bool
    {
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return false;
        }

        $reparacionUpdate = ReparacionModel::loadReparacionById($reparacion->getId());
        $sql = "UPDATE reparacion SET fechaInicio = :fechaInicio, fechaFin = :fechaFin, costo = :costo, descripcion = :descripcion, estadoReparacion = :estadoReparacion WHERE id = :id";
        $sentenciaPreparada=$conexion->prepare($sql);
        $sentenciaPreparada->bindValue(':id',$reparacionUpdate->getId());
        $sentenciaPreparada->bindValue(':fechaInicio',$reparacionUpdate->getFechaInicio()->format('Y-m-d'));
        $sentenciaPreparada->bindValue(':fechaFin',$reparacionUpdate->getFechaFin()->format('Y-m-d'));
        $sentenciaPreparada->bindValue(':costo',$reparacionUpdate->getCosto());
        $sentenciaPreparada->bindValue(':descripcion',$reparacionUpdate->getDescripcion());
        $sentenciaPreparada->bindValue(':estadoReparacion',$reparacionUpdate->getEstadoReparacion()->name);

        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }

    public static function getReparacionById($id) : ?Reparacion{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return null;
        }

        $sql = "SELECT * FROM reparacion WHERE id = ?";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue(1, $id);

        $sentenciaPreparada->execute();

        $resultado = $sentenciaPreparada->fetch(PDO::FETCH_ASSOC);
        if($resultado){
            $reparacion = Reparacion::createFromArray($resultado);
            return $reparacion;
        } else {
            return null;
        }
    }

    public static function deleteReparacionById($id) : bool{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return false;
        }

        $sql = "DELETE FROM reparacion WHERE id = ?";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue(1, $id);

        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }

    public static function deleteAllReparaciones() : bool{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return false;
        }

        $sql = "Truncate reparacion";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }
}