<?php

namespace App\Services;

use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /**
     * Attempt to authenticate a user.
     *
     * @param string $email
     * @param string $password
     * @param bool $remember
     * @return User
     * @throws ValidationException
     */
    public function login(string $email, string $password, bool $remember = false): User
    {
        $user = User::where('email', $email)->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['These credentials do not match our records.'],
            ]);
        }

        if (! $user->status->canLogin()) {
            throw ValidationException::withMessages([
                'email' => [$user->status->loginErrorMessage()],
            ]);
        }

        Auth::login($user, $remember);
        session()->regenerate();

        return $user;
    }

    /**
     * Log the user out.
     */
    public function logout(): void
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
    }

    /**
     * Get the currently authenticated user.
     */
    public function user(): ?User
    {
        return Auth::user();
    }

    /**
     * Check if a user is authenticated.
     */
    public function check(): bool
    {
        return Auth::check();
    }

    /**
     * Check if the current user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->check() && $this->user()->role->value === 'admin';
    }

    /**
     * Check if the current user is an instructor.
     */
    public function isInstructor(): bool
    {
        return $this->check() && $this->user()->role->value === 'instructor';
    }
}
