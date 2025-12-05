<?php

namespace App\Class;

use App\Enum\EstadoCita;
use App\Model\CitaModel;
use Ramsey\Uuid\Nonstandard\Uuid;
use Ramsey\Uuid\UuidInterface;
use Respect\Validation\Exceptions\NestedValidationException;
use Respect\Validation\Validator as v;
use DateTime;

class Cita{
    private UuidInterface $id;
    private UuidInterface $clienteId;
    private UuidInterface $vehiculoId;
    private DateTime $fecha;
    private string $motivo;
    private EstadoCita $estado;
    public function __construct(UuidInterface $id, DateTime $fecha, string $motivo)
    {
        $this->fecha = $fecha;
        $this->id = $id;
        $this->motivo = $motivo;
        $this->estado = EstadoCita::CONFIRMADA;
    }

    public function getClienteId(): UuidInterface
    {
        return $this->clienteId;
    }

    public function setClienteId(UuidInterface $clienteId): Cita
    {
        $this->clienteId = $clienteId;
        return $this;
    }

    public function getEstado(): EstadoCita
    {
        return $this->estado;
    }

    public function setEstado(EstadoCita $estado): Cita
    {
        $this->estado = $estado;
        return $this;
    }

    public function getFecha(): DateTime
    {
        return $this->fecha;
    }

    public function setFecha(DateTime $fecha): Cita
    {
        $this->fecha = $fecha;
        return $this;
    }

    public function getId(): UuidInterface
    {
        return $this->id;
    }

    public function setId(UuidInterface $id): Cita
    {
        $this->id = $id;
        return $this;
    }

    public function getMotivo(): string
    {
        return $this->motivo;
    }

    public function setMotivo(string $motivo): Cita
    {
        $this->motivo = $motivo;
        return $this;
    }

    public function getVehiculoId(): UuidInterface
    {
        return $this->vehiculoId;
    }

    public function setVehiculoId(UuidInterface $vehiculoId): Cita
    {
        $this->vehiculoId = $vehiculoId;
        return $this;
    }

    public function cancelar() : void{
        $this->estado = EstadoCita::CANCELADA;
    }
    public function completar() : void{
        $this->estado = EstadoCita::COMPLETADA;
    }

    public static function createFromArray(array $citaData): Cita
    {
        if (!key_exists("id", $citaData)) {
            $citaData["id"] = Uuid::uuid4()->toString();
        }

        $fecha = new DateTime($citaData['fecha']);
        $cita = new Cita(
            Uuid::fromString($citaData["id"]),
            $fecha,
            $citaData['motivo']
        );
        $cita->setEstado(EstadoCita::CONFIRMADA);
        return $cita;
    }
    public static function validateCitaCreation(array $citaData): array|Cita {
        try {
            v::key('fecha',v::date('Y-m-d'))
                ->key('motivo',v::stringType()->length(8,50))
                ->assert($citaData);
        } catch (NestedValidationException $e) {
            $e->getMessages();
        }
        return Cita::createFromArray($citaData);
    }

    public static function validateCitaUpdate(array $citaData): array|Cita {
        try {
            v::key('fecha',v::date('Y-m-d'),false)
                ->key('motivo',v::stringType()->length(8,50),false)
                ->assert($citaData);
        } catch (NestedValidationException $e) {
            $e->getMessages();
        }
        return Cita::createFromArray($citaData);
    }

    public static function editFromArray(array $citaData): Cita{
        //Leer de la BBDD el usuario
        $cita = CitaModel::getCitaById($citaData['id']);
        $cita->setFecha(DateTime::createFromFormat('Y-m-d', $citaData['fecha'])??$cita->getFecha()->format("Y-m-d"));
        $cita->setMotivo($citaData['motivo']??$cita->getMotivo());
        $cita->setEstado(EstadoCita::createFromString($citaData['estado']??$cita->getEstado()));

        return $cita;
    }
}