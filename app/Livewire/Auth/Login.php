<?php

namespace App\Livewire\Auth;

use App\Services\AuthService;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Masmerise\Toaster\Toaster;

#[Layout('components.layouts.guest')]
#[Title('Sign In - RSS')]
class Login extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required|min:6',
    ];

    public function login(AuthService $authService)
    {
        $this->validate();

        try {
            $authService->login($this->email, $this->password, $this->remember);

            $user = auth()->user();
            Toaster::success("Welcome back, {$user->first_name}!");

            return redirect()->intended('/dashboard');
        } catch (ValidationException $e) {
            throw $e;
        }
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
