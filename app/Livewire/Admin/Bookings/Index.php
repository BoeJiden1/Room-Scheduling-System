<?php

namespace App\Livewire\Admin\Bookings;

use App\Enums\BookingStatus;
use App\Livewire\Traits\WithSoftDeletes;
use App\Models\Booking;
use App\Models\Building;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
// use Livewire\Attributes\Lazy;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Masmerise\Toaster\Toastable;

#[Layout('components.layouts.app-sidebar', ['breadcrumbs' => [['label' => 'Administration'], ['label' => 'All Bookings']]])]
#[Title('All Bookings - Admin - RSS')]
// #[Lazy]
class Index extends Component
{
    use WithPagination, Toastable, WithSoftDeletes;

    protected string $modelClass = Booking::class;

    #[Url]
    public string $search = '';

    #[Url]
    public string $status = '';

    #[Url]
    public string $dateRange = 'upcoming';

    #[Url]
    public string $buildingId = '';

    #[Url]
    public string $userId = '';

    #[Url]
    public int $perPage = 10;

    #[Url]
    public string $sortField = 'date';

    #[Url]
    public string $sortDirection = 'asc';

    #[Computed]
    public function hasActiveFilters(): bool
    {
        return $this->search !== '' 
            || $this->status !== '' 
            || $this->dateRange !== 'upcoming'
            || $this->buildingId !== '' 
            || $this->userId !== ''
            || $this->sortField !== 'date'
            || $this->sortDirection !== 'asc'
            || $this->showTrashed;
    }

    #[Computed]
    public function isSortDefault(): bool
    {
        return $this->sortField === 'date' && $this->sortDirection === 'asc';
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'status', 'buildingId', 'userId', 'showTrashed']);
        $this->dateRange = 'upcoming';
        $this->sortField = 'date';
        $this->sortDirection = 'asc';
        $this->resetPage();
    }

    public ?array $selectedBooking = null;
    public bool $showStatusModal = false;
    public ?int $bookingToUpdate = null;
    public string $newStatus = '';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedStatus()
    {
        $this->resetPage();
    }

    public function updatedDateRange()
    {
        $this->resetPage();
    }

    public function updatedBuildingId()
    {
        $this->resetPage();
    }

    public function updatedUserId()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function sort(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function viewBooking(int $bookingId)
    {
        $booking = Booking::with(['room.building', 'user', 'courseSection.course', 'creator'])->find($bookingId);
        
        if ($booking) {
            $this->selectedBooking = [
                'id' => $booking->id,
                'title' => $booking->title,
                'room' => $booking->room?->name,
                'building' => $booking->room?->building?->name,
                'user' => $booking->user?->full_name,
                'user_email' => $booking->user?->email,
                'date' => $booking->start_time?->format('l, F j, Y'),
                'start' => $booking->start_time?->format('g:i A'),
                'end' => $booking->end_time?->format('g:i A'),
                'status' => $booking->status?->value,
                'status_label' => $booking->status?->label(),
                'status_color' => $booking->status?->color(),
                'course' => $booking->courseSection?->course?->code,
                'section' => $booking->courseSection?->section_code,
                'notes' => $booking->notes,
                'is_recurring' => $booking->booking_series_id !== null,
                'created_at' => $booking->created_at?->format('M j, Y g:i A'),
                'created_by' => $booking->creator?->full_name,
                'can_modify' => $booking->status !== BookingStatus::Cancelled,
            ];
        }
    }

    public function closeModal()
    {
        $this->selectedBooking = null;
    }

    public function openStatusModal(int $bookingId, string $status)
    {
        $this->bookingToUpdate = $bookingId;
        $this->newStatus = $status;
        $this->showStatusModal = true;
    }

    public function updateStatus()
    {
        if (!$this->bookingToUpdate || !$this->newStatus) {
            return;
        }

        $booking = Booking::find($this->bookingToUpdate);

        if ($booking) {
            $booking->update([
                'status' => $this->newStatus,
            ]);
            
            $this->success('Booking status updated successfully.');
        }

        $this->closeStatusModal();
        $this->selectedBooking = null;
    }

    public function closeStatusModal()
    {
        $this->showStatusModal = false;
        $this->bookingToUpdate = null;
        $this->newStatus = '';
    }

    public function confirmBooking(int $bookingId)
    {
        $this->openStatusModal($bookingId, BookingStatus::Confirmed->value);
    }

    public function cancelBooking(int $bookingId)
    {
        $this->openStatusModal($bookingId, BookingStatus::Cancelled->value);
    }

    #[Computed]
    public function stats(): array
    {
        $today = today()->toDateString();

        // Combined query for all stats
        $stats = DB::selectOne("
            SELECT 
                COUNT(*) as total,
                COUNT(*) FILTER (WHERE status = 'pending') as pending,
                COUNT(*) FILTER (WHERE status = 'confirmed') as confirmed,
                COUNT(*) FILTER (WHERE DATE(start_time) = ? AND status != 'cancelled') as today
            FROM bookings
            WHERE deleted_at IS NULL
        ", [$today]);

        return [
            'total' => $stats->total ?? 0,
            'pending' => $stats->pending ?? 0,
            'confirmed' => $stats->confirmed ?? 0,
            'today' => $stats->today ?? 0,
        ];
    }

    #[Computed]
    public function buildings()
    {
        return Cache::remember('admin_buildings_filter', 300, function () {
            return Building::orderBy('name')->get(['id', 'name', 'code']);
        });
    }

    #[Computed]
    public function users()
    {
        return Cache::remember('admin_users_filter', 300, function () {
            return User::orderBy('first_name')
                ->orderBy('last_name')
                ->get(['id', 'first_name', 'last_name', 'email']);
        });
    }

    public function render()
    {
        $query = Booking::with(['room.building', 'user', 'courseSection.course'])
            ->when($this->search, function ($q) {
                $q->where(function ($query) {
                    $query->where('title', 'ilike', "%{$this->search}%")
                        ->orWhereHas('room', fn($r) => $r->where('name', 'ilike', "%{$this->search}%"))
                        ->orWhereHas('user', fn($u) => $u->where('first_name', 'ilike', "%{$this->search}%")
                            ->orWhere('last_name', 'ilike', "%{$this->search}%")
                            ->orWhere('email', 'ilike', "%{$this->search}%"));
                });
            })
            ->when($this->status, fn($q) => $q->where('status', $this->status))
            ->when($this->buildingId, fn($q) => $q->whereHas('room', fn($r) => $r->where('building_id', $this->buildingId)))
            ->when($this->userId, fn($q) => $q->where('user_id', $this->userId))
            ->when($this->dateRange === 'upcoming', fn($q) => $q->where('start_time', '>=', now()))
            ->when($this->dateRange === 'past', fn($q) => $q->where('start_time', '<', now()))
            ->when($this->dateRange === 'today', fn($q) => $q->whereDate('start_time', today()))
            ->when($this->dateRange === 'week', fn($q) => $q->whereBetween('start_time', [now()->startOfWeek(), now()->endOfWeek()]))
            ->when($this->sortField === 'date', fn ($q) => $q->orderBy('start_time', $this->sortDirection))
            ->when($this->sortField === 'title', fn ($q) => $q->orderBy('title', $this->sortDirection))
            ->when($this->sortField === 'user', fn ($q) => $q->orderBy(User::select('last_name')->whereColumn('users.id', 'bookings.user_id'), $this->sortDirection))
            ->when($this->sortField === 'room', fn ($q) => $q->orderBy(\App\Models\Room::select('name')->whereColumn('rooms.id', 'bookings.room_id'), $this->sortDirection))
            ->when($this->sortField === 'status', fn ($q) => $q->orderBy('status', $this->sortDirection));

        // Apply trashed filter
        $bookings = $this->applyTrashedFilter($query)->paginate($this->perPage);

        return view('livewire.admin.bookings.index', [
            'bookings' => $bookings,
            'statuses' => BookingStatus::cases(),
        ]);
    }
}
