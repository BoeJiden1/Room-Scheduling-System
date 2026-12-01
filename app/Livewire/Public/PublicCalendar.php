<?php

namespace App\Livewire\Public;

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
// use Livewire\Attributes\Lazy;
use Livewire\Attributes\Url;
use Livewire\Component;

// #[Lazy]
class PublicCalendar extends Component
{
    #[Url]
    public string $view = 'week';

    #[Url]
    public string $date = '';

    #[Url]
    public ?int $roomId = null;

    public ?array $selectedBooking = null;

    public function mount(): void
    {
        if (empty($this->date)) {
            $this->date = now()->format('Y-m-d');
        }
    }

    public function previousPeriod(): void
    {
        $date = Carbon::parse($this->date);
        $this->date = match ($this->view) {
            'day' => $date->subDay()->format('Y-m-d'),
            'week' => $date->subWeek()->format('Y-m-d'),
            'month' => $date->subMonth()->format('Y-m-d'),
        };
    }

    public function nextPeriod(): void
    {
        $date = Carbon::parse($this->date);
        $this->date = match ($this->view) {
            'day' => $date->addDay()->format('Y-m-d'),
            'week' => $date->addWeek()->format('Y-m-d'),
            'month' => $date->addMonth()->format('Y-m-d'),
        };
    }

    public function goToToday(): void
    {
        $this->date = now()->format('Y-m-d');
    }

    public function setView(string $view): void
    {
        $this->view = $view;
    }

    public function selectBooking(int $bookingId): void
    {
        $booking = Booking::with(['room.building', 'courseSection.course'])->find($bookingId);
        if ($booking) {
            $this->selectedBooking = [
                'id' => $booking->id,
                'title' => $booking->title,
                'room' => $booking->room?->name,
                'building' => $booking->room?->building?->name,
                'start' => $booking->start_time->format('M d, Y g:i A'),
                'end' => $booking->end_time->format('g:i A'),
                'status' => $booking->status->value,
                'course' => $booking->courseSection?->course?->code,
                'section' => $booking->courseSection?->section_code,
            ];
        }
    }

    public function closeBookingModal(): void
    {
        $this->selectedBooking = null;
    }

    /**
     * Get date range based on current view
     */
    private function getDateRange(): array
    {
        $date = Carbon::parse($this->date);

        return match ($this->view) {
            'day' => [$date->copy()->startOfDay(), $date->copy()->endOfDay()],
            'week' => [$date->copy()->startOfWeek(), $date->copy()->endOfWeek()],
            'month' => [
                $date->copy()->startOfMonth()->startOfWeek(Carbon::SUNDAY),
                $date->copy()->endOfMonth()->endOfWeek(Carbon::SATURDAY),
            ],
        };
    }

    #[Computed]
    public function bookings()
    {
        [$startDate, $endDate] = $this->getDateRange();

        return Booking::with(['room.building', 'courseSection.course'])
            ->whereBetween('start_time', [$startDate, $endDate])
            ->where('status', 'confirmed')
            ->when($this->roomId, fn($q) => $q->where('room_id', $this->roomId))
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Get bookings grouped by date for efficient month view rendering
     */
    #[Computed]
    public function bookingsByDate()
    {
        return $this->bookings->groupBy(fn($b) => $b->start_time->format('Y-m-d'));
    }

    #[Computed]
    public function weekDays(): array
    {
        $date = Carbon::parse($this->date);
        $startOfWeek = $date->copy()->startOfWeek();
        $days = [];

        for ($i = 0; $i < 7; $i++) {
            $days[] = $startOfWeek->copy()->addDays($i);
        }

        return $days;
    }

    #[Computed]
    public function hours(): array
    {
        return range(7, 21);
    }

    #[Computed]
    public function roomOptions(): array
    {
        // Cache room options for 5 minutes (public calendar can have more aggressive caching)
        return Cache::remember('public_calendar_room_options', 300, function () {
            $rooms = Room::where('is_active', true)
                ->with('building')
                ->orderBy('name')
                ->get();

            return collect([
                ['value' => '', 'label' => 'All Rooms', 'description' => 'Show bookings for all rooms'],
            ])->concat(
                $rooms->map(fn($room) => [
                    'value' => $room->id,
                    'label' => $room->name . ($room->building ? " ({$room->building->code})" : ''),
                    'description' => "Capacity: {$room->capacity}" . ($room->type ? " • " . \App\Enums\RoomType::labelFrom($room->type) : ''),
                ])
            )->toArray();
        });
    }

    public function render()
    {
        return view('livewire.public.public-calendar', [
            'bookings' => $this->bookings,
            'bookingsByDate' => $this->bookingsByDate,
            'weekDays' => $this->weekDays,
            'hours' => $this->hours,
            'roomOptions' => $this->roomOptions,
            'currentDate' => Carbon::parse($this->date),
        ])->layout('components.layouts.guest', ['title' => 'Room Schedule - RSS']);
    }
}
