<?php

namespace App\Class;

use App\Model\VentaModel;
use DateTime;
use Ramsey\Uuid\Nonstandard\Uuid;
use Ramsey\Uuid\UuidInterface;
use Respect\Validation\Exceptions\NestedValidationException;
use Respect\Validation\Validator as v;

class Venta{
    private UuidInterface $id;
    private UuidInterface $idVehiculo;
    private DateTime $fecha;
    private float $precioVenta;
    public function __construct(UuidInterface $id, DateTime $fecha, float $precioVenta)
    {
        $this->fecha = $fecha;
        $this->id = $id;
        $this->precioVenta = $precioVenta;
    }

    public function getFecha(): DateTime
    {
        return $this->fecha;
    }

    public function setFecha(DateTime $fecha): Venta
    {
        $this->fecha = $fecha;
        return $this;
    }

    public function getId(): UuidInterface
    {
        return $this->id;
    }

    public function setId(UuidInterface $id): Venta
    {
        $this->id = $id;
        return $this;
    }

    public function getIdVehiculo(): UuidInterface
    {
        return $this->idVehiculo;
    }

    public function setIdVehiculo(UuidInterface $idVehiculo): Venta
    {
        $this->idVehiculo = $idVehiculo;
        return $this;
    }

    public function getPrecioVenta(): float
    {
        return $this->precioVenta;
    }

    public function setPrecioVenta(float $precioVenta): Venta
    {
        $this->precioVenta = $precioVenta;
        return $this;
    }

    public function realizarVenta(User $c, Vehiculo $v) : void{

    }

    public static function createFromArray(array $ventaData): Venta{
        if(!key_exists("id", $ventaData)){
            $ventaData["id"] = Uuid::uuid4()->toString();
        }

        $fecha = new DateTime($ventaData['fecha']);
        $venta = new Venta(
            Uuid::fromString($ventaData['id']),
            $fecha,
            $ventaData['precioVenta'],
        );
        return $venta;
    }

    public static function validateVentaCreation(array $ventaData): array|Venta {
        try {
            v::key('fecha',v::date('Y-m-d'))
            ->key('precioVenta',v::floatType()->length(3,8))
                ->assert($ventaData);
        } catch (NestedValidationException $e) {
            $e->getMessages();
        }
        return Venta::createFromArray($ventaData);
    }

    public static function validateVentaUpdate(array $ventaData): array|Venta {
        try {
            v::key('fecha',v::date('Y-m-d'),false)
                ->key('precioVenta',v::floatType()->length(3,8),false)
                ->assert($ventaData);
        } catch (NestedValidationException $e) {
            $e->getMessages();
        }
        return Venta::createFromArray($ventaData);
    }

    public static function editFromArray(array $ventaData): Venta{
        $venta = VentaModel::getVentaById($ventaData['id']);
        $venta->setFecha(DateTime::createFromFormat('Y/m/d', $ventaData['fecha']));
        $venta->setPrecioVenta($ventaData['precioVenta']);

        return $venta;
    }
}