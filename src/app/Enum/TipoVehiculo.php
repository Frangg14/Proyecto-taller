<?php

namespace App\Enum;

enum TipoVehiculo
{
    case COCHE;
    case MOTO;
    case FURGONETA;

    public static function createFromString(string $vehiculoData): TipoVehiculo
    {
        return match (strtolower($vehiculoData)) {
            'coche' => TipoVehiculo::COCHE,
            'moto' => TipoVehiculo::MOTO,
            'furgoneta' => TipoVehiculo::FURGONETA,
        };
    }
}
