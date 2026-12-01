<?php

namespace App\Livewire\Rooms;

use App\Models\Building;
use App\Models\Room;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
// use Livewire\Attributes\Lazy;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app-sidebar', ['breadcrumbs' => [['label' => 'Resources'], ['label' => 'Rooms']]])]
#[Title('Browse Rooms - RSS')]
// #[Lazy]
class Browse extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public ?int $buildingId = null;

    #[Url]
    public ?string $type = '';

    #[Url]
    public ?int $minCapacity = null;

    #[Url]
    public string $viewMode = 'grid';

    #[Url]
    public int $perPage = 12;

    public ?array $selectedRoom = null;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedBuildingId()
    {
        $this->resetPage();
    }

    public function updatedType()
    {
        $this->resetPage();
    }

    public function updatedMinCapacity()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function getHasActiveFiltersProperty(): bool
    {
        return $this->search !== ''
            || $this->buildingId !== null
            || ($this->type !== '' && $this->type !== null)
            || $this->minCapacity !== null;
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'buildingId', 'type', 'minCapacity']);
        $this->resetPage();
    }

    public function viewRoom(int $roomId)
    {
        $room = Room::with(['building', 'bookings' => function ($q) {
            $q->where('start_time', '>=', now())
                ->where('status', '!=', 'cancelled')
                ->orderBy('start_time')
                ->limit(5);
        }])->find($roomId);

        if ($room) {
            $this->selectedRoom = [
                'id' => $room->id,
                'name' => $room->name,
                'description' => $room->description,
                'capacity' => $room->capacity,
                'type' => $room->type,
                'floor' => $room->floor,
                'building' => $room->building?->name,
                'building_code' => $room->building?->code,
                'resource_tags' => $room->resource_tags ?? [],
                'image' => $room->image_url,
                'is_active' => $room->is_active,
                'upcoming_bookings' => $room->bookings->map(fn($b) => [
                    'id' => $b->id,
                    'title' => $b->title,
                    'date' => $b->start_time->format('M j'),
                    'time' => $b->start_time->format('g:i A') . ' - ' . $b->end_time->format('g:i A'),
                ])->toArray(),
            ];
        }
    }

    public function closeModal()
    {
        $this->selectedRoom = null;
    }

    public function bookRoom(int $roomId)
    {
        return $this->redirect(route('bookings.create', ['room' => $roomId]), navigate: true);
    }

    public function getRoomAvailability(Room $room): array
    {
        $now = now();

        // Use already eager-loaded bookings instead of querying
        $todayBookings = $room->relationLoaded('bookings')
            ? $room->bookings
            : collect();

        // Check if room has any booking right now
        $currentBooking = $todayBookings
            ->where('start_time', '<=', $now)
            ->where('end_time', '>', $now)
            ->first();

        if ($currentBooking) {
            return [
                'status' => 'occupied',
                'label' => 'In Use',
                'until' => $currentBooking->end_time->format('g:i A'),
            ];
        }

        // Check next booking today
        $nextBooking = $todayBookings
            ->where('start_time', '>', $now)
            ->sortBy('start_time')
            ->first();

        if ($nextBooking) {
            return [
                'status' => 'available',
                'label' => 'Available',
                'until' => $nextBooking->start_time->format('g:i A'),
            ];
        }

        return [
            'status' => 'available',
            'label' => 'Available',
            'until' => null,
        ];
    }

    #[Computed]
    public function buildingOptions(): array
    {
        return Cache::remember('rooms_browse_building_options', 300, function () {
            $buildings = Building::orderBy('name')->get(['id', 'name', 'code']);

            return collect([
                ['value' => '', 'label' => 'All Buildings', 'description' => ''],
            ])->concat(
                $buildings->map(fn($b) => [
                    'value' => $b->id,
                    'label' => $b->name,
                    'description' => $b->code,
                ])
            )->toArray();
        });
    }

    #[Computed]
    public function typeOptions(): array
    {
        return Cache::remember('rooms_browse_type_options', 300, function () {
            $roomTypes = Room::active()
                ->whereNotNull('type')
                ->distinct()
                ->pluck('type')
                ->sort()
                ->values();

            return collect([
                ['value' => '', 'label' => 'All Types', 'description' => ''],
            ])->concat(
                $roomTypes->map(fn($t) => [
                    'value' => $t,
                    'label' => \App\Enums\RoomType::labelFrom($t),
                    'description' => '',
                ])
            )->toArray();
        });
    }

    public function render()
    {
        $now = now();
        $todayEnd = $now->copy()->endOfDay();

        $rooms = Room::with(['building', 'bookings' => function ($q) use ($now, $todayEnd) {
            $q->where('status', '!=', 'cancelled')
                ->where('end_time', '>', $now)
                ->where('start_time', '<', $todayEnd)
                ->orderBy('start_time');
        }])
            ->active()
            ->when($this->search, function ($q) {
                $q->where(function ($query) {
                    $query->where('name', 'ilike', "%{$this->search}%")
                        ->orWhere('description', 'ilike', "%{$this->search}%")
                        ->orWhereHas('building', fn($b) => $b->where('name', 'ilike', "%{$this->search}%"));
                });
            })
            ->when($this->buildingId, fn($q) => $q->where('building_id', $this->buildingId))
            ->when($this->type, fn($q) => $q->where('type', $this->type))
            ->when($this->minCapacity, fn($q) => $q->where('capacity', '>=', $this->minCapacity))
            ->orderBy('name')
            ->paginate($this->perPage);

        return view('livewire.rooms.browse', [
            'rooms' => $rooms,
            'buildingOptions' => $this->buildingOptions,
            'typeOptions' => $this->typeOptions,
        ]);
    }
}
