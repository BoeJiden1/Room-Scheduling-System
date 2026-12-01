<?php

namespace App\Rules;

use Illuminate\Validation\Rules\Password;

class PasswordRules
{
    /**
     * Get the password validation rules based on configuration.
     *
     * @param bool $required Whether the password is required
     * @return array
     */
    public static function get(bool $required = true): array
    {
        $rules = $required ? ['required'] : ['nullable'];
        $rules[] = 'confirmed';
        $rules[] = static::strength();

        return $rules;
    }

    /**
     * Get the password strength rule based on configuration.
     *
     * @return Password
     */
    public static function strength(): Password
    {
        $rule = Password::min(config('auth.password.min_length', 8));

        if (config('auth.password.require_mixed_case', false)) {
            $rule->mixedCase();
        }

        if (config('auth.password.require_numbers', false)) {
            $rule->numbers();
        }

        if (config('auth.password.require_symbols', false)) {
            $rule->symbols();
        }

        if (config('auth.password.require_uncompromised', false)) {
            $rule->uncompromised(config('auth.password.uncompromised_threshold', 0));
        }

        return $rule;
    }

    /**
     * Get a human-readable description of the password requirements.
     *
     * @return string
     */
    public static function requirements(): string
    {
        $requirements = [];
        
        $minLength = config('auth.password.min_length', 8);
        $requirements[] = "at least {$minLength} characters";

        if (config('auth.password.require_mixed_case', false)) {
            $requirements[] = 'uppercase and lowercase letters';
        }

        if (config('auth.password.require_numbers', false)) {
            $requirements[] = 'at least one number';
        }

        if (config('auth.password.require_symbols', false)) {
            $requirements[] = 'at least one symbol';
        }

        if (config('auth.password.require_uncompromised', false)) {
            $requirements[] = 'not commonly used or compromised';
        }

        return 'Password must contain ' . implode(', ', $requirements) . '.';
    }

    /**
     * Get the requirements as an array for display.
     *
     * @return array
     */
    public static function requirementsList(): array
    {
        $requirements = [];
        
        $minLength = config('auth.password.min_length', 8);
        $requirements[] = [
            'label' => "At least {$minLength} characters",
            'key' => 'min_length',
        ];

        if (config('auth.password.require_mixed_case', false)) {
            $requirements[] = [
                'label' => 'Uppercase and lowercase letters',
                'key' => 'mixed_case',
            ];
        }

        if (config('auth.password.require_numbers', false)) {
            $requirements[] = [
                'label' => 'At least one number',
                'key' => 'numbers',
            ];
        }

        if (config('auth.password.require_symbols', false)) {
            $requirements[] = [
                'label' => 'At least one symbol (!@#$%^&*)',
                'key' => 'symbols',
            ];
        }

        if (config('auth.password.require_uncompromised', false)) {
            $requirements[] = [
                'label' => 'Not a commonly used password',
                'key' => 'uncompromised',
            ];
        }

        return $requirements;
    }
}
