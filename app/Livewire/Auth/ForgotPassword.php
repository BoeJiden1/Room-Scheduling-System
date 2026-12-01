<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.guest')]
#[Title('Forgot Password - RSS')]
class ForgotPassword extends Component
{
    public string $email = '';
    public bool $linkSent = false;

    protected $rules = [
        'email' => 'required|email',
    ];

    public function sendResetLink(): void
    {
        $this->validate();

        $status = Password::sendResetLink(['email' => $this->email]);

        if ($status === Password::RESET_LINK_SENT) {
            $this->linkSent = true;
        } elseif ($status === Password::RESET_THROTTLED) {
            $this->addError('email', 'Please wait before requesting another reset link.');
        } else {
            $this->addError('email', 'We couldn\'t find an account with that email address.');
        }
    }

    public function render()
    {
        return view('livewire.auth.forgot-password');
    }
}
