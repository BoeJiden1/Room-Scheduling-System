<?php

namespace App\Livewire\Navigation;

use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class UserDropdown extends Component
{
    public ?string $fullName = null;
    public ?string $email = null;
    public ?string $initials = null;
    public ?string $avatarUrl = null;
    public ?string $role = null;
    public int $upcomingBookings = 0;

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
            $this->email = $user->email;
            $this->initials = $user->initials;
            $this->avatarUrl = $user->avatar_url;
            $this->role = $user->role->value ?? null;
            $this->upcomingBookings = Booking::where('user_id', $user->id)
                ->where('start_time', '>=', now())
                ->where('status', '!=', 'cancelled')
                ->count();
        }
    }

    public function render()
    {
        return view('livewire.navigation.user-dropdown');
    }
}
