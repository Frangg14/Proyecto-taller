<?php

namespace App\Enum;

enum EstadoCita
{
    case CONFIRMADA;
    case CANCELADA;
    case COMPLETADA;

    public static function createFromString(string $citaData): EstadoCita
    {
        return match (strtolower($citaData)) {
            'confirmada' => EstadoCita::CONFIRMADA,
            'cancelada' => EstadoCita::CANCELADA,
            'completada' => EstadoCita::COMPLETADA
        };
    }
}
