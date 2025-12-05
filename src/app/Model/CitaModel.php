<?php

namespace App\Model;

use App\Class\Cita;
use PDO;
use PDOException;
use Ramsey\Uuid\Uuid;

class CitaModel
{
    public static function loadCitaById(string $id): Cita {
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }

        //$sql = "SELECT * FROM cita WHERE id=?";
        $sql = "SELECT * FROM cita WHERE id=:id";

        $sentenciaPreparada=$conexion->prepare($sql);
        $sentenciaPreparada->bindValue(':id',$id);
        $sentenciaPreparada->execute();
        $resultado = $sentenciaPreparada->fetch(PDO::FETCH_ASSOC);

        return Cita::createFromArray($resultado);
    }

    public static function getAllCitas() : ?array{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return null;
        }

        $sql = "SELECT * FROM cita";
        $sentenciaPreparada=$conexion->prepare($sql);
        $sentenciaPreparada->execute();
        $resultado = $sentenciaPreparada->fetchAll(PDO::FETCH_ASSOC);

        if($resultado){
            $citas = [];
            foreach ($resultado as $cita) {
                $citas[] = Cita::createFromArray($cita);
            }
            return $citas;
        } else {
            return null;
        }
    }

    public static function saveCita(Cita $cita): bool
    {
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return false;
        }

        $sql = "INSERT INTO cita(id, fecha, motivo, estado) values (:id, :fecha, :motivo, :estado)";
        $sentenciaPreparada=$conexion->prepare($sql);
        $sentenciaPreparada->bindValue(':id',$cita->getId());
        $sentenciaPreparada->bindValue(':fecha',$cita->getFecha()->format('Y-m-d'));
        $sentenciaPreparada->bindValue(':motivo',$cita->getMotivo());
        $sentenciaPreparada->bindValue(':estado',$cita->getEstado()->name);
        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }

    public static function updateCita(Cita $cita): bool {
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return false;
        }

        $citaUpdate = CitaModel::loadCitaById($cita->getId());

        $sql = "UPDATE cita SET motivo=:motivo, fecha=:fecha WHERE id=:id";
        $sentenciaPreparada=$conexion->prepare($sql);
        $sentenciaPreparada->bindValue(':motivo',$citaUpdate->getMotivo());
        $sentenciaPreparada->bindValue(':fecha',$citaUpdate->getFecha()->format('Y-m-d'));
        $sentenciaPreparada->bindValue(':id',$citaUpdate->getId());
        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }
    public static function getCitaById($id) : ?Cita{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return null;
        }

        $sql = "SELECT * FROM cita WHERE id = ?";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue(1, $id);

        $sentenciaPreparada->execute();

        $resultado = $sentenciaPreparada->fetch(PDO::FETCH_ASSOC);
        if($resultado){
            $cita = Cita::createFromArray($resultado);
            return $cita;
        } else {
            return null;
        }
    }

    public static function deleteCitaById($id) : bool{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return false;
        }

        $sql = "DELETE FROM cita WHERE id = ?";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue(1, $id);

        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }

    public static function deleteAllCitas() : bool{
        try {
            $conexion = new PDO(DNS, DATABASE_USERNAME, DATABASE_PASSWORD);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            return false;
        }

        $sql = "Truncate cita";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }
}