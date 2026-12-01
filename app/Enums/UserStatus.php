<?php

namespace App\Enums;

enum UserStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Suspended = 'suspended';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Inactive => 'Inactive',
            self::Suspended => 'Suspended',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Active => 'success',
            self::Inactive => 'secondary',
            self::Suspended => 'danger',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Active => 'User can log in and use the system',
            self::Inactive => 'User account is disabled',
            self::Suspended => 'User is temporarily suspended',
        };
    }

    public function canLogin(): bool
    {
        return $this === self::Active;
    }

    public function loginErrorMessage(): string
    {
        return match ($this) {
            self::Active => '',
            self::Inactive => 'Your account has been deactivated. Please contact an administrator.',
            self::Suspended => 'Your account has been suspended. Please contact an administrator.',
        };
    }
}
