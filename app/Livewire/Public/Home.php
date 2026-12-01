<?php

namespace App\Livewire\Public;

use App\Models\Booking;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('RSS - Room Scheduling System')]
class Home extends Component
{
    public function render()
    {
        $todaySchedule = Booking::whereDate('start_time', today())
            ->where('status', 'confirmed')
            ->with(['room', 'courseSection.course'])
            ->orderBy('start_time')
            ->limit(3)
            ->get();

        return view('livewire.public.home', [
            'todaySchedule' => $todaySchedule,
        ]);
    }
}
