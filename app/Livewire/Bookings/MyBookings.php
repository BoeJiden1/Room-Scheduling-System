<?php

namespace App\Livewire\Bookings;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\BookingSeries;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
// use Livewire\Attributes\Lazy;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Masmerise\Toaster\Toastable;

#[Layout('components.layouts.app-sidebar', ['breadcrumbs' => [['label' => 'Scheduling'], ['label' => 'My Bookings']]])]
#[Title('My Bookings - RSS')]
// #[Lazy]
class MyBookings extends Component
{
    use WithPagination, Toastable;

    #[Url]
    public string $search = '';

    #[Url]
    public string $status = '';

    #[Url]
    public string $dateRange = 'upcoming';

    #[Url]
    public int $perPage = 10;

    public array $expandedSeries = [];

    public function getHasActiveFiltersProperty(): bool
    {
        return $this->search !== '' 
            || $this->status !== '' 
            || $this->dateRange !== 'upcoming';
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'status']);
        $this->dateRange = 'upcoming';
        $this->resetPage();
    }

    public ?array $selectedBooking = null;
    public bool $showCancelModal = false;
    public ?int $bookingToCancel = null;
    public bool $showCancelSeriesModal = false;
    public ?int $seriesToCancel = null;

    public function toggleSeries(int $seriesId): void
    {
        if (in_array($seriesId, $this->expandedSeries)) {
            $this->expandedSeries = array_values(array_diff($this->expandedSeries, [$seriesId]));
        } else {
            $this->expandedSeries[] = $seriesId;
        }
    }

    public function isSeriesExpanded(int $seriesId): bool
    {
        return in_array($seriesId, $this->expandedSeries);
    }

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

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function viewBooking(int $bookingId)
    {
        $booking = Booking::with(['room.building', 'user', 'courseSection.course'])->find($bookingId);
        
        if ($booking) {
            $this->selectedBooking = [
                'id' => $booking->id,
                'title' => $booking->title,
                'room' => $booking->room?->name,
                'building' => $booking->room?->building?->name,
                'user' => $booking->user?->full_name,
                'date' => $booking->start_time->format('l, F j, Y'),
                'start' => $booking->start_time->format('g:i A'),
                'end' => $booking->end_time->format('g:i A'),
                'status' => $booking->status->value,
                'course' => $booking->courseSection?->course?->code,
                'section' => $booking->courseSection?->section_code,
                'notes' => $booking->notes,
                'is_recurring' => $booking->booking_series_id !== null,
                'can_cancel' => $booking->start_time->isFuture() && $booking->status !== BookingStatus::Cancelled,
            ];
        }
    }

    public function closeModal()
    {
        $this->selectedBooking = null;
    }

    public function confirmCancel(int $bookingId)
    {
        $this->bookingToCancel = $bookingId;
        $this->showCancelModal = true;
    }

    public function cancelBooking()
    {
        if (!$this->bookingToCancel) {
            return;
        }

        $booking = Booking::find($this->bookingToCancel);
        $user = Auth::user();

        if ($booking && ($booking->user_id === $user->id || $user->isAdmin())) {
            $booking->update([
                'status' => BookingStatus::Cancelled,
            ]);
            
            $this->success('Booking cancelled successfully.');
        }

        $this->showCancelModal = false;
        $this->bookingToCancel = null;
        $this->selectedBooking = null;
    }

    public function closeCancelModal()
    {
        $this->showCancelModal = false;
        $this->bookingToCancel = null;
    }

    public function confirmCancelSeries(int $seriesId): void
    {
        $this->seriesToCancel = $seriesId;
        $this->showCancelSeriesModal = true;
    }

    public function cancelSeries(): void
    {
        if (!$this->seriesToCancel) {
            return;
        }

        $series = BookingSeries::find($this->seriesToCancel);
        $user = Auth::user();

        if ($series && ($series->user_id === $user->id || $user->isAdmin())) {
            // Cancel all future bookings in the series
            Booking::where('booking_series_id', $series->id)
                ->where('start_time', '>=', now())
                ->where('status', '!=', BookingStatus::Cancelled)
                ->update(['status' => BookingStatus::Cancelled]);

            // Update series status
            $series->update(['status' => 'cancelled']);

            $this->success('All future bookings in this series have been cancelled.');
        }

        $this->showCancelSeriesModal = false;
        $this->seriesToCancel = null;
    }

    public function closeCancelSeriesModal(): void
    {
        $this->showCancelSeriesModal = false;
        $this->seriesToCancel = null;
    }

    /**
     * Get bookings for an expanded series (lazy loaded on demand)
     */
    public function getSeriesBookings(int $seriesId): array
    {
        $applyDateFilter = $this->getDateFilterClosure();
        
        $bookings = Booking::where('booking_series_id', $seriesId)
            ->tap($applyDateFilter)
            ->when($this->status, fn($q) => $q->where('status', $this->status))
            ->orderBy('start_time', $this->dateRange === 'past' ? 'desc' : 'asc')
            ->get(['id', 'start_time', 'end_time', 'status']);

        return $bookings->map(fn($b) => [
            'id' => $b->id,
            'start_time' => $b->start_time->toISOString(),
            'end_time' => $b->end_time->toISOString(),
            'start_formatted' => $b->start_time->format('g:i A'),
            'end_formatted' => $b->end_time->format('g:i A'),
            'date_formatted' => $b->start_time->format('l, M j'),
            'month' => $b->start_time->format('M'),
            'day' => $b->start_time->format('j'),
            'status' => $b->status->value,
            'status_label' => $b->status->label(),
            'status_color' => $b->status->color(),
        ])->toArray();
    }

    /**
     * Reusable date filter closure
     */
    private function getDateFilterClosure(): \Closure
    {
        return function ($query) {
            return $query
                ->when($this->dateRange === 'upcoming', fn($q) => $q->where('start_time', '>=', now()))
                ->when($this->dateRange === 'past', fn($q) => $q->where('start_time', '<', now()))
                ->when($this->dateRange === 'today', fn($q) => $q->whereDate('start_time', today()))
                ->when($this->dateRange === 'week', fn($q) => $q->whereBetween('start_time', [now()->startOfWeek(), now()->endOfWeek()]));
        };
    }

    public function render()
    {
        $user = Auth::user();
        $applyDateFilter = $this->getDateFilterClosure();

        // Get one-time bookings (no series) - only for current page
        $oneTimeBookings = Booking::with(['room.building', 'courseSection.course'])
            ->where('user_id', $user->id)
            ->whereNull('booking_series_id')
            ->when($this->search, function ($q) {
                $q->where(function ($query) {
                    $query->where('title', 'ilike', "%{$this->search}%")
                        ->orWhereHas('room', fn($r) => $r->where('name', 'ilike', "%{$this->search}%"));
                });
            })
            ->when($this->status, fn($q) => $q->where('status', $this->status))
            ->tap($applyDateFilter)
            ->orderBy('start_time', $this->dateRange === 'past' ? 'desc' : 'asc')
            ->get();

        // Get booking series with counts only (not all bookings)
        $seriesQuery = BookingSeries::with(['room.building'])
            ->where('user_id', $user->id)
            ->when($this->search, function ($q) {
                $q->where(function ($query) {
                    $query->where('title', 'ilike', "%{$this->search}%")
                        ->orWhereHas('room', fn($r) => $r->where('name', 'ilike', "%{$this->search}%"));
                });
            })
            // Count filtered bookings (for display)
            ->withCount(['bookings as filtered_bookings_count' => function ($q) use ($applyDateFilter) {
                $q->tap($applyDateFilter)
                    ->when($this->status, fn($query) => $query->where('status', $this->status));
            }])
            // Count upcoming non-cancelled (for cancel button)
            ->withCount(['bookings as upcoming_bookings_count' => function ($q) {
                $q->where('start_time', '>=', now())
                    ->where('status', '!=', BookingStatus::Cancelled);
            }])
            // Get next booking date for sorting (subquery)
            ->addSelect(['next_booking_date' => Booking::select('start_time')
                ->whereColumn('booking_series_id', 'booking_series.id')
                ->tap($applyDateFilter)
                ->when($this->status, fn($q) => $q->where('status', $this->status))
                ->orderBy('start_time', $this->dateRange === 'past' ? 'desc' : 'asc')
                ->limit(1)
            ])
            ->get()
            ->filter(fn($series) => $series->filtered_bookings_count > 0); // Filter in PHP (PostgreSQL doesn't support HAVING on aliases)

        // Combine and sort by next occurrence
        $groupedBookings = collect();

        foreach ($oneTimeBookings as $booking) {
            $groupedBookings->push([
                'type' => 'single',
                'sort_date' => $booking->start_time,
                'booking' => $booking,
            ]);
        }

        foreach ($seriesQuery as $series) {
            if ($series->next_booking_date) {
                $groupedBookings->push([
                    'type' => 'series',
                    'sort_date' => Carbon::parse($series->next_booking_date),
                    'series' => $series,
                    'count' => $series->filtered_bookings_count,
                    'upcoming_count' => $series->upcoming_bookings_count,
                    'next_date' => Carbon::parse($series->next_booking_date)->format('M j'),
                ]);
            }
        }

        // Sort by date
        $sortedBookings = $groupedBookings->sortBy(
            fn($item) => $item['sort_date'],
            SORT_REGULAR,
            $this->dateRange === 'past'
        )->values();

        // Manual pagination
        $page = $this->getPage();
        $total = $sortedBookings->count();
        $items = $sortedBookings->slice(($page - 1) * $this->perPage, $this->perPage)->values();

        $paginatedBookings = new \Illuminate\Pagination\LengthAwarePaginator(
            $items,
            $total,
            $this->perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        // Get counts for quick stats in a single query
        $stats = Booking::where('user_id', $user->id)
            ->selectRaw("
                COUNT(CASE WHEN start_time >= NOW() AND status != 'cancelled' THEN 1 END) as upcoming,
                COUNT(CASE WHEN DATE(start_time) = CURRENT_DATE AND status != 'cancelled' THEN 1 END) as today,
                COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending
            ")
            ->first();

        $statusOptions = [
            ['value' => '', 'label' => 'All Statuses', 'description' => ''],
            ['value' => 'pending', 'label' => 'Pending', 'description' => 'Awaiting approval'],
            ['value' => 'confirmed', 'label' => 'Confirmed', 'description' => 'Approved bookings'],
            ['value' => 'cancelled', 'label' => 'Cancelled', 'description' => 'Cancelled bookings'],
        ];

        return view('livewire.bookings.my-bookings', [
            'groupedBookings' => $paginatedBookings,
            'stats' => [
                'upcoming' => $stats->upcoming ?? 0,
                'today' => $stats->today ?? 0,
                'pending' => $stats->pending ?? 0,
            ],
            'statusOptions' => $statusOptions,
        ]);
    }
}
