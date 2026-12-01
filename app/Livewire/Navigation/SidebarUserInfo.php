<?php

namespace App\Livewire\Navigation;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class SidebarUserInfo extends Component
{
    public ?string $fullName = null;
    public ?string $role = null;
    public ?string $initials = null;
    public ?string $avatarUrl = null;

    public function mount()
    {
        $this->refreshUserData();
    }

    #[On('profile-updated')]
    public function refreshUserData()
    {
        $user = Auth::user();

        if ($user) {
            // Refresh the user model to get latest data
            $user->refresh();

            $this->fullName = $user->full_name;
            $this->role = $user->role?->value;
            $this->initials = $user->initials;
            $this->avatarUrl = $user->avatar_url;
        }
    }

    public function render()
    {
        return view('livewire.navigation.sidebar-user-info');
    }
}
