<?php

namespace App\Livewire\Schedule;

use App\Models\Booking;
use App\Models\Room;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
// use Livewire\Attributes\Lazy;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('components.layouts.app-sidebar', ['breadcrumbs' => [['label' => 'Scheduling'], ['label' => 'Calendar']]])]
#[Title('Schedule - RSS')]
// #[Lazy]
class Calendar extends Component
{
    #[Url]
    public string $view = 'week';

    #[Url]
    public string $date = '';

    #[Url]
    public ?int $roomId = null;

    public ?array $selectedBooking = null;

    public function mount()
    {
        if (empty($this->date)) {
            $this->date = now()->format('Y-m-d');
        }
    }

    public function previousPeriod()
    {
        $date = Carbon::parse($this->date);
        $this->date = match ($this->view) {
            'day' => $date->subDay()->format('Y-m-d'),
            'week' => $date->subWeek()->format('Y-m-d'),
            'month' => $date->subMonth()->format('Y-m-d'),
        };
    }

    public function nextPeriod()
    {
        $date = Carbon::parse($this->date);
        $this->date = match ($this->view) {
            'day' => $date->addDay()->format('Y-m-d'),
            'week' => $date->addWeek()->format('Y-m-d'),
            'month' => $date->addMonth()->format('Y-m-d'),
        };
    }

    public function goToToday()
    {
        $this->date = now()->format('Y-m-d');
    }

    public function setView(string $view)
    {
        $this->view = $view;
    }

    public function selectBooking(int $bookingId)
    {
        $booking = Booking::with(['room', 'user', 'courseSection.course'])->find($bookingId);
        if ($booking) {
            $this->selectedBooking = [
                'id' => $booking->id,
                'title' => $booking->title,
                'room' => $booking->room?->name,
                'user' => $booking->user?->full_name,
                'start' => $booking->start_time->format('M d, Y g:i A'),
                'end' => $booking->end_time->format('g:i A'),
                'status' => $booking->status->value,
                'course' => $booking->courseSection?->course?->code,
                'section' => $booking->courseSection?->section_code,
                'notes' => $booking->notes,
            ];
        }
    }

    public function closeBookingModal()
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
        $user = Auth::user();
        [$startDate, $endDate] = $this->getDateRange();

        // For instructor's own schedule without room filter, use stored function
        if (!$user->isAdmin() && !$this->roomId) {
            $bookingService = app(BookingService::class);
            $schedule = $bookingService->getUserSchedule($user->id, $startDate, $endDate);

            $bookingIds = $schedule->pluck('booking_id')->toArray();

            if (empty($bookingIds)) {
                return collect();
            }

            return Booking::with(['room', 'user', 'courseSection.course'])
                ->whereIn('id', $bookingIds)
                ->orderBy('start_time')
                ->get();
        }

        // For admin or room-filtered view
        return Booking::with(['room', 'user', 'courseSection.course'])
            ->whereBetween('start_time', [$startDate, $endDate])
            ->where('status', '!=', 'cancelled')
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
        // Cache room options for 5 minutes
        return Cache::remember('calendar_room_options', 300, function () {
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
        return view('livewire.schedule.calendar', [
            'bookings' => $this->bookings,
            'bookingsByDate' => $this->bookingsByDate,
            'weekDays' => $this->weekDays,
            'hours' => $this->hours,
            'roomOptions' => $this->roomOptions,
            'currentDate' => Carbon::parse($this->date),
            'isAdmin' => Auth::user()->isAdmin(),
        ]);
    }
}
