<?php

namespace App\Livewire\Public;

use App\Models\Building;
use App\Models\Room;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
// use Livewire\Attributes\Lazy;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

// #[Lazy]
class RoomDirectory extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public ?int $buildingId = null;

    #[Url]
    public string $type = '';

    #[Url]
    public ?int $minCapacity = null;

    #[Url]
    public string $viewMode = 'grid';

    #[Url]
    public int $perPage = 12;

    public ?array $selectedRoom = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedBuildingId(): void
    {
        $this->resetPage();
    }

    public function updatedType(): void
    {
        $this->resetPage();
    }

    public function updatedMinCapacity(): void
    {
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function hasActiveFilters(): bool
    {
        return $this->search !== '' 
            || $this->buildingId !== null 
            || $this->type !== '' 
            || $this->minCapacity !== null;
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'buildingId', 'type', 'minCapacity']);
        $this->resetPage();
    }

    public function viewRoom(int $roomId): void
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

    public function closeModal(): void
    {
        $this->selectedRoom = null;
    }

    public function getRoomAvailability(Room $room): array
    {
        $now = now();

        // Use already eager-loaded bookings instead of querying
        $todayBookings = $room->relationLoaded('bookings') 
            ? $room->bookings 
            : collect();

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
    public function stats(): array
    {
        $now = now();

        // Combined query for all stats
        $stats = DB::selectOne("
            SELECT 
                (SELECT COUNT(*) FROM rooms WHERE is_active = true AND deleted_at IS NULL) as total_rooms,
                (SELECT COUNT(*) FROM buildings WHERE deleted_at IS NULL) as total_buildings,
                (SELECT COUNT(*) FROM rooms WHERE is_active = true AND deleted_at IS NULL 
                    AND id NOT IN (
                        SELECT DISTINCT room_id FROM bookings 
                        WHERE status = 'confirmed' 
                        AND start_time <= ? 
                        AND end_time >= ?
                        AND deleted_at IS NULL
                    )
                ) as available_now
        ", [$now, $now]);

        return [
            'total_rooms' => $stats->total_rooms ?? 0,
            'total_buildings' => $stats->total_buildings ?? 0,
            'available_now' => $stats->available_now ?? 0,
        ];
    }

    #[Computed]
    public function buildingOptions(): array
    {
        $buildings = Cache::remember('public_building_options', 300, function () {
            return Building::orderBy('name')
                ->select(['id', 'name', 'code'])
                ->get();
        });

        return collect([
            ['value' => '', 'label' => 'All Buildings', 'description' => ''],
        ])->concat(
            $buildings->map(fn($b) => [
                'value' => $b->id,
                'label' => $b->name,
                'description' => $b->code,
            ])
        )->toArray();
    }

    #[Computed]
    public function typeOptions(): array
    {
        $roomTypes = Cache::remember('public_room_type_options', 300, function () {
            return Room::active()
                ->whereNotNull('type')
                ->distinct()
                ->pluck('type')
                ->sort()
                ->values();
        });

        return collect([
            ['value' => '', 'label' => 'All Types', 'description' => ''],
        ])->concat(
            $roomTypes->map(fn($t) => [
                'value' => $t,
                'label' => \App\Enums\RoomType::labelFrom($t),
                'description' => '',
            ])
        )->toArray();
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

        return view('livewire.public.room-directory', [
            'rooms' => $rooms,
        ])->layout('components.layouts.guest', ['title' => 'Room Directory - RSS']);
    }
}
