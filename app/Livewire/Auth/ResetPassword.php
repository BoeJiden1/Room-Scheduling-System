<?php

namespace App\Livewire\Auth;

use App\Rules\PasswordRules;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Masmerise\Toaster\Toaster;

#[Layout('components.layouts.guest')]
#[Title('Reset Password - RSS')]
class ResetPassword extends Component
{
    #[Locked]
    public string $token = '';
    
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function mount(string $token, ?string $email = null): void
    {
        $this->token = $token;
        $this->email = $email ?? request()->query('email', '');
    }

    protected function rules(): array
    {
        return [
            'token' => 'required',
            'email' => 'required|email',
            'password' => PasswordRules::get(required: true),
        ];
    }

    public function resetPassword(): mixed
    {
        $this->validate();

        $status = Password::reset(
            [
                'email' => $this->email,
                'password' => $this->password,
                'password_confirmation' => $this->password_confirmation,
                'token' => $this->token,
            ],
            function ($user) {
                $user->forceFill([
                    'password' => Hash::make($this->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            Toaster::success('Your password has been reset successfully!');
            return redirect()->route('login');
        }

        $this->addError('email', match ($status) {
            Password::INVALID_TOKEN => 'This password reset link has expired or is invalid.',
            Password::INVALID_USER => 'We couldn\'t find an account with that email address.',
            default => 'Unable to reset password. Please try again.',
        });

        return null;
    }

    public function render()
    {
        return view('livewire.auth.reset-password');
    }
}
