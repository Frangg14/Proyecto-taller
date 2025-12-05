<?php

namespace App\Enum;

enum EstadoReparacion
{
    case INICIADA;
    case FINALIZADA;

    public static function createFromString(string $reparacionData): EstadoReparacion
    {
        return match (strtolower($citaData)){
            'iniciada' => EstadoReparacion::INICIADA,
            'finalizada' => EstadoReparacion::FINALIZADA,
        };
    }
}
