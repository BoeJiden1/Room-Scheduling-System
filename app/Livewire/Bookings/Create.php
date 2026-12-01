<?php

namespace App\Livewire\Bookings;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\Building;
use App\Models\CourseSection;
use App\Models\Room;
use App\Models\User;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
// use Livewire\Attributes\Lazy;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Masmerise\Toaster\Toastable;
use Masmerise\Toaster\Toaster;

#[Layout('components.layouts.app-sidebar', ['breadcrumbs' => [['label' => 'Scheduling'], ['label' => 'My Bookings', 'href' => '/bookings'], ['label' => 'New Booking']]])]
#[Title('New Booking - RSS')]
// #[Lazy]
class Create extends Component
{
    use Toastable;
    #[Validate('required|string|max:255')]
    public string $title = '';

    // Admin can select a user to create booking on their behalf
    #[Validate('nullable|exists:users,id')]
    public ?int $user_id = null;

    #[Validate('nullable|exists:buildings,id')]
    public ?int $building_id = null;

    #[Validate('required|exists:rooms,id')]
    #[Url(as: 'room')]
    public ?int $room_id = null;

    #[Validate('nullable|exists:course_sections,id')]
    public ?int $course_section_id = null;

    #[Validate('required|date')]
    public string $date = '';

    #[Validate('required|date_format:H:i')]
    public string $start_time = '';

    #[Validate('required|date_format:H:i|after:start_time')]
    public string $end_time = '';

    #[Validate('nullable|string|max:1000')]
    public string $notes = '';

    public bool $isRecurring = false;

    #[Validate('required_if:isRecurring,true|date|after_or_equal:date')]
    public string $end_date = '';

    #[Validate('required_if:isRecurring,true|in:daily,weekly')]
    public string $frequency = 'weekly';

    public array $repeat_on = [];

    public ?string $conflictMessage = null;

    public function mount()
    {
        $this->date = now()->format('Y-m-d');
        $this->end_date = now()->addWeeks(4)->format('Y-m-d');
        $this->start_time = '09:00';
        $this->end_time = '10:00';

        // Pre-populate room if passed from Browse Rooms
        if ($this->room_id) {
            $room = Room::where('id', $this->room_id)->where('is_active', true)->first();
            if (!$room) {
                $this->room_id = null;
            } else {
                // Set building_id based on the selected room
                $this->building_id = $room->building_id;
                $this->checkAvailability();
            }
        }
    }

    public function updatedBuildingId()
    {
        // Reset room selection when building changes
        $this->room_id = null;
        $this->conflictMessage = null;
    }

    public function updatedRoomId()
    {
        $this->checkAvailability();
    }

    public function updatedDate()
    {
        $this->checkAvailability();
    }

    public function updatedStartTime()
    {
        $this->checkAvailability();
    }

    public function updatedEndTime()
    {
        $this->checkAvailability();
    }

    public function checkAvailability()
    {
        $this->conflictMessage = null;

        if (!$this->room_id || !$this->date || !$this->start_time || !$this->end_time) {
            return;
        }

        $startDateTime = Carbon::parse("{$this->date} {$this->start_time}");
        $endDateTime = Carbon::parse("{$this->date} {$this->end_time}");

        // Use the stored function via BookingService
        $bookingService = app(BookingService::class);
        
        if (!$bookingService->isRoomAvailable($this->room_id, $startDateTime, $endDateTime)) {
            // Get conflict details for user feedback
            $conflict = Booking::where('room_id', $this->room_id)
                ->where('status', '!=', BookingStatus::Cancelled)
                ->where(function ($query) use ($startDateTime, $endDateTime) {
                    $query->where('start_time', '<', $endDateTime)
                        ->where('end_time', '>', $startDateTime);
                })
                ->with('user')
                ->first();

            if ($conflict) {
                $this->conflictMessage = "Room is already booked from {$conflict->start_time->format('g:i A')} to {$conflict->end_time->format('g:i A')} by {$conflict->user->full_name}";
            } else {
                $this->conflictMessage = "Room is not available for the selected time slot.";
            }
        }
    }

    public function save()
    {
        $this->validate();

        $currentUser = Auth::user();
        
        // If admin selected a user, use that user; otherwise use current user
        $bookingUserId = ($currentUser->isAdmin() && $this->user_id) 
            ? $this->user_id 
            : $currentUser->id;
        
        $startDateTime = Carbon::parse("{$this->date} {$this->start_time}");
        $endDateTime = Carbon::parse("{$this->date} {$this->end_time}");

        // Check for conflicts one more time
        $this->checkAvailability();
        if ($this->conflictMessage) {
            return;
        }

        try {
            DB::beginTransaction();

            $bookingService = app(BookingService::class);

            if ($this->isRecurring && $this->end_date) {
                // Create recurring booking series using stored procedure
                $repeatOn = $this->frequency === 'weekly' ? $this->repeat_on : null;
                
                $bookingService->createBookingSeries(
                    userId: $bookingUserId,
                    roomId: $this->room_id,
                    title: $this->title,
                    startDate: $this->date,
                    endDate: $this->end_date,
                    startTime: $this->start_time,
                    endTime: $this->end_time,
                    frequency: $this->frequency,
                    repeatOn: $repeatOn,
                    status: 'active',
                    notes: $this->notes ?: null
                );
            } else {
                // Create single booking using stored procedure
                $bookingService->createBooking(
                    userId: $bookingUserId,
                    roomId: $this->room_id,
                    title: $this->title,
                    startTime: $startDateTime,
                    endTime: $endDateTime,
                    courseSectionId: $this->course_section_id ?: null,
                    status: $currentUser->isAdmin() ? 'confirmed' : 'pending',
                    isApproved: $currentUser->isAdmin(),
                    notes: $this->notes ?: null
                );
            }

            DB::commit();

            Toaster::success('Booking created successfully!');

            return $this->redirect(route('schedule'), navigate: true);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('Failed to create booking: '.$e->getMessage());
        }
    }

    public function render()
    {
        $user = Auth::user();
        $isAdmin = $user->isAdmin();
        
        // Get all buildings for the building selector
        $buildings = Building::orderBy('name')->get();
        $buildingOptions = $buildings->map(fn($building) => [
            'value' => $building->id,
            'label' => $building->name,
            'description' => "{$building->floors} " . ($building->floors === 1 ? 'floor' : 'floors'),
        ])->toArray();

        // Get rooms filtered by selected building
        $rooms = Room::where('is_active', true)
            ->when($this->building_id, fn($q) => $q->where('building_id', $this->building_id))
            ->with('building')
            ->orderBy('name')
            ->get();

        // Format rooms for searchable select
        $roomOptions = $rooms->map(fn($room) => [
            'value' => $room->id,
            'label' => $room->name,
            'description' => "Capacity: {$room->capacity} • Floor {$room->floor}",
        ])->toArray();

        // Get users for admin to select (only active users)
        $userOptions = [];
        if ($isAdmin) {
            $users = User::with('department')
                ->whereNull('deleted_at')
                ->where('status', 'active')
                ->orderBy('last_name')
                ->orderBy('first_name')
                ->get();
            
            $userOptions = $users->map(fn($u) => [
                'value' => $u->id,
                'label' => $u->full_name,
                'description' => $u->role->label() . ($u->department ? " • {$u->department->name}" : ''),
            ])->toArray();
        }

        // Get course sections for the user (instructors see their own, admins see all)
        $courseSections = CourseSection::with(['course', 'term'])
            ->when(!$user->isAdmin(), fn($q) => $q->where('instructor_id', $user->id))
            ->whereHas('term', fn($q) => $q->where('is_active', true))
            ->active()
            ->get();

        // Format course sections for searchable select
        $courseSectionOptions = $courseSections->map(fn($section) => [
            'value' => $section->id,
            'label' => "{$section->course->code} - {$section->section_code}",
            'description' => $section->term->name,
        ])->toArray();

        return view('livewire.bookings.create', [
            'buildings' => $buildings,
            'buildingOptions' => $buildingOptions,
            'rooms' => $rooms,
            'roomOptions' => $roomOptions,
            'courseSections' => $courseSections,
            'courseSectionOptions' => $courseSectionOptions,
            'userOptions' => $userOptions,
            'isAdmin' => $isAdmin,
        ]);
    }
}
