<?php

namespace App\Enum;

enum UserType
{
    case ADMIN;
    case NORMAL;

    public static function createFromString(string $userData): UserType
    {
        return match (strtolower($userData)) {
            'admin' => UserType::ADMIN,
            'normal' => UserType::NORMAL
        };
    }
}


