<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Instructor = 'instructor';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Instructor => 'Instructor',
        };
    }
}
