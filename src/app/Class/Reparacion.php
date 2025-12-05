<?php

namespace App\Class;

use App\Enum\EstadoReparacion;
use App\Model\ReparacionModel;
use DateTime;
use Ramsey\Uuid\Nonstandard\Uuid;
use Ramsey\Uuid\UuidInterface;
use Respect\Validation\Exceptions\NestedValidationException;
use Respect\Validation\Validator as v;

class Reparacion{
    private UuidInterface $id;
    private UuidInterface $idCita;
    private DateTime $fechaInicio;
    private DateTime $fechaFin;
    private float $costo;
    private string $descripcion;
    private EstadoReparacion $estadoReparacion;
    public function __construct(UuidInterface $id, float $costo, string $descripcion, DateTime $fechaFin, DateTime $fechaInicio)
    {
        $this->costo = $costo;
        $this->descripcion = $descripcion;
        $this->fechaFin = $fechaFin;
        $this->fechaInicio = $fechaInicio;
        $this->id = $id;
        $this->estadoReparacion = EstadoReparacion::INICIADA;
    }

    public function getCosto(): float
    {
        return $this->costo;
    }

    public function setCosto(float $costo): Reparacion
    {
        $this->costo = $costo;
        return $this;
    }

    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    public function setDescripcion(string $descripcion): Reparacion
    {
        $this->descripcion = $descripcion;
        return $this;
    }

    public function getEstadoReparacion(): EstadoReparacion
    {
        return $this->estadoReparacion;
    }

    public function setEstadoReparacion(EstadoReparacion $estadoReparacion): Reparacion
    {
        $this->estadoReparacion = $estadoReparacion;
        return $this;
    }

    public function getFechaFin(): DateTime
    {
        return $this->fechaFin;
    }

    public function setFechaFin(DateTime $fechaFin): Reparacion
    {
        $this->fechaFin = $fechaFin;
        return $this;
    }

    public function getFechaInicio(): DateTime
    {
        return $this->fechaInicio;
    }

    public function setFechaInicio(DateTime $fechaInicio): Reparacion
    {
        $this->fechaInicio = $fechaInicio;
        return $this;
    }

    public function getId(): UuidInterface
    {
        return $this->id;
    }

    public function setId(UuidInterface $id): Reparacion
    {
        $this->id = $id;
        return $this;
    }

    public function getIdCita(): UuidInterface
    {
        return $this->idCita;
    }

    public function setIdCita(UuidInterface $idCita): Reparacion
    {
        $this->idCita = $idCita;
        return $this;
    }
    public function finalizarReparacion() : void
    {
        $this->estadoReparacion = EstadoReparacion::FINALIZADA;
    }

    public static function createFromArray(array $repData): Reparacion
    {
        if (!key_exists("id", $repData)) {
            $repData["id"] = Uuid::uuid4()->toString();
        }

        $fechaInicio = new DateTime($repData['fechaInicio']);
        $fechaFin = new DateTime($repData['fechaFin']);
        $reparacion = new Reparacion(
            Uuid::fromString($repData["id"]),
            $repData['costo'],
            $repData['descripcion'],
            $fechaInicio,
            $fechaFin
        );
        $reparacion->setEstadoReparacion(EstadoReparacion::INICIADA);
        return $reparacion;
    }
    public static function validateReparacionCreation(array $repData): array|Reparacion {
        try {
            v::key('fechaInicio',v::date('Y-m-d'))
                ->key('fechaFin',v::date('Y-m-d'))
                ->key('descripcion',v::stringType()->length(8,50))
                ->key('costo', v::floatVal()->length(1,4))
                ->assert($repData);
        } catch (NestedValidationException $e) {
            $e->getMessages();
        }
        return Reparacion::createFromArray($repData);
    }

    public static function validateReparacionUpdate(array $repData): array|Reparacion {
        try {
            v::key('fechaInicio',v::dateTime('Y-m-d'),false)
                ->key('fechaFin',v::dateTime('Y-m-d'),false)
                ->key('descripcion',v::stringType()->length(8,50),false)
                ->key('costo', v::floatVal()->length(1,4),false)
                ->assert($repData);
        } catch (NestedValidationException $e) {
            $e->getMessages();
        }
        return Reparacion::createFromArray($repData);
    }


    public static function editFromArray(array $repData): Reparacion{
        //Leer de la BBDD el usuario
        $reparacion = ReparacionModel::getReparacionById($repData['id']);
        $reparacion->setDescripcion($repData['descripcion']);
        $reparacion->setCosto($repData['costo']);
        $reparacion->setFechaFin(DateTime::createFromFormat('Y/m/d', $repData['fechaFin']));
        $reparacion->setFechaInicio(DateTime::createFromFormat('Y/m/d', $repData['fechaInicio']));

        return $reparacion;
    }
}