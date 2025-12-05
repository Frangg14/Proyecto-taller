<?php

namespace App\Class;

use App\Enum\TipoVehiculo;
use App\Model\VehiculoModel;
use Ramsey\Uuid\Nonstandard\Uuid;
use Ramsey\Uuid\UuidInterface;
use Respect\Validation\Exceptions\NestedValidationException;
use Respect\Validation\Validator as v;

class Vehiculo {

    private UuidInterface $id;
    private string $marca;
    private string $modelo;
    private int $antiguedad;
    private float $precio;
    private TipoVehiculo $tipo;
    private UuidInterface $idCliente;
    public function __construct(UuidInterface $id, string $marca, string $modelo, int $antiguedad, float $precio, TipoVehiculo $tipo)
    {
        $this->id = $id;
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->antiguedad = $antiguedad;
        $this->precio = $precio;
        $this->tipo = $tipo;
    }

    public function getId(): UuidInterface
    {
        return $this->id;
    }

    public function setId(UuidInterface $id): Vehiculo
    {
        $this->id = $id;
        return $this;
    }

    public function getMarca(): string
    {
        return $this->marca;
    }

    public function setMarca(string $marca): Vehiculo
    {
        $this->marca = $marca;
        return $this;
    }

    public function getModelo(): string
    {
        return $this->modelo;
    }

    public function setModelo(string $modelo): Vehiculo
    {
        $this->modelo = $modelo;
        return $this;
    }

    public function getAntiguedad(): int
    {
        return $this->antiguedad;
    }

    public function setAntiguedad(int $antiguedad): Vehiculo
    {
        $this->antiguedad = $antiguedad;
        return $this;
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }

    public function setPrecio(float $precio): Vehiculo
    {
        $this->precio = $precio;
        return $this;
    }

    public function getTipo(): TipoVehiculo
    {
        return $this->tipo;
    }

    public function setTipo(TipoVehiculo $tipo): Vehiculo
    {
        $this->tipo = $tipo;
        return $this;
    }

    public function getIdCliente(): UuidInterface
    {
        return $this->idCliente;
    }

    public function setIdCliente(UuidInterface $idCliente): Vehiculo
    {
        $this->idCliente = $idCliente;
        return $this;
    }

    public static function createFromArray(array $vehiculoData): Vehiculo
    {
        if (!key_exists("id", $vehiculoData)) {
            $vehiculoData["id"] = Uuid::uuid4()->toString();
        }

        $vehiculo = new Vehiculo(
            Uuid::fromString($vehiculoData["id"]),
            $vehiculoData['marca'],
            $vehiculoData['modelo'],
            $vehiculoData['antiguedad'],
            $vehiculoData['precio'],
            TipoVehiculo::createFromString($vehiculoData['tipo'])
        );
        return $vehiculo;
    }

    public static function validateVehiculoCreation(array $vehiculoData): array|Vehiculo {
        try {
            v::key('marca',v::stringType()->length(3,32))
                ->key('modelo', v::stringType()->length(3,32))
                ->key('precio', v::floatVal()->length(3,8))
                ->key('antiguedad', v::number()->length(1,2))
                ->key('tipo', v::in(['coche','furgoneta','moto']))
                ->assert($vehiculoData);
        } catch (NestedValidationException $e){
            return $e->getMessages();
        }
        return Vehiculo::createFromArray($vehiculoData);
    }

    public static function editFromArray(array $vehiculoData): Vehiculo
    {
        //Leer de la BBDD el usuario
        $vehiculo = VehiculoModel::getVehiculoById($vehiculoData['id']);
        $vehiculo->setMarca($userData['marca']??$vehiculo->getMarca());
        $vehiculo->setModelo($userData['modelo'])??$vehiculo->getModelo();
        $vehiculo->setPrecio($userData['precio']??$vehiculo->getPrecio());
        $vehiculo->setAntiguedad($userData['antiguedad']??$vehiculo->getAntiguedad());
        $vehiculo->setTipo(TipoVehiculo::createFromString($vehiculoData['tipo']??$vehiculo->getTipo()));

        return $vehiculo;
    }

    public static function validateVehiculoUpdate(array $vehiculoData): array|Vehiculo {
        try {
            v::key('marca',v::stringType()->length(3,32),false)
                ->key('modelo', v::stringType()->length(3,32),false)
                ->key('precio', v::floatVal()->length(8,32),false)
                ->key('antiguedad', v::number()->length(1,2),false)
                ->key('tipo', v::in(['coche','furgoneta','moto']), false)
                ->assert($vehiculoData);
        } catch (NestedValidationException $e){
            return $e->getMessages();
        }
        return Vehiculo::editFromArray($vehiculoData);
    }
}