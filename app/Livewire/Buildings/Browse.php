<?php

namespace App\Livewire\Buildings;

use App\Models\Building;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
// use Livewire\Attributes\Lazy;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app-sidebar', ['breadcrumbs' => [['label' => 'Resources'], ['label' => 'Buildings']]])]
#[Title('Buildings - RSS')]
// #[Lazy]
class Browse extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $availability = '';

    #[Url]
    public string $sortBy = 'name';

    #[Url]
    public string $viewMode = 'grid';

    #[Url]
    public int $perPage = 12;

    #[Computed]
    public function hasActiveFilters(): bool
    {
        return $this->search !== '' 
            || $this->availability !== '' 
            || $this->sortBy !== 'name';
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'availability']);
        $this->sortBy = 'name';
        $this->resetPage();
    }

    public ?array $selectedBuilding = null;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedAvailability()
    {
        $this->resetPage();
    }

    public function updatedSortBy()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function viewBuilding(int $buildingId)
    {
        $building = Building::withCount(['rooms' => fn($q) => $q->where('is_active', true)])
            ->with(['rooms' => fn($q) => $q->where('is_active', true)->orderBy('name')])
            ->find($buildingId);

        if ($building) {
            // Get room type breakdown
            $roomTypes = $building->rooms
                ->groupBy('type')
                ->map(fn($rooms) => $rooms->count())
                ->toArray();

            // Get total capacity
            $totalCapacity = $building->rooms->sum('capacity');

            $this->selectedBuilding = [
                'id' => $building->id,
                'name' => $building->name,
                'code' => $building->code,
                'description' => $building->description,
                'floors' => $building->floors,
                'image' => $building->image_url,
                'rooms_count' => $building->rooms_count,
                'total_capacity' => $totalCapacity,
                'room_types' => $roomTypes,
                'rooms' => $building->rooms->map(fn($r) => [
                    'id' => $r->id,
                    'name' => $r->name,
                    'capacity' => $r->capacity,
                    'type' => $r->type,
                    'floor' => $r->floor,
                ])->toArray(),
            ];
        }
    }

    public function closeModal()
    {
        $this->selectedBuilding = null;
    }

    public function viewRoomsInBuilding(int $buildingId)
    {
        return $this->redirect(route('rooms.index', ['buildingId' => $buildingId]), navigate: true);
    }

    public function render()
    {
        $now = now();

        // Use subqueries for counts instead of eager loading all rooms with bookings
        $buildings = Building::query()
            ->withCount(['rooms' => fn($q) => $q->where('is_active', true)])
            ->addSelect([
                // Total capacity via subquery
                'total_capacity' => \App\Models\Room::selectRaw('COALESCE(SUM(capacity), 0)')
                    ->whereColumn('building_id', 'buildings.id')
                    ->where('is_active', true),
                // Available rooms count via subquery (rooms with no active bookings right now)
                'available_rooms' => \App\Models\Room::selectRaw('COUNT(*)')
                    ->whereColumn('building_id', 'buildings.id')
                    ->where('is_active', true)
                    ->whereNotExists(function ($query) use ($now) {
                        $query->from('bookings')
                            ->whereColumn('bookings.room_id', 'rooms.id')
                            ->where('bookings.status', '!=', 'cancelled')
                            ->where('bookings.start_time', '<=', $now)
                            ->where('bookings.end_time', '>', $now)
                            ->whereNull('bookings.deleted_at');
                    }),
            ])
            ->when($this->search, function ($q) {
                $q->where(function ($query) {
                    $query->where('name', 'ilike', "%{$this->search}%")
                        ->orWhere('code', 'ilike', "%{$this->search}%")
                        ->orWhere('description', 'ilike', "%{$this->search}%");
                });
            })
            ->when($this->sortBy === 'name', fn($q) => $q->orderBy('name'))
            ->when($this->sortBy === 'rooms', fn($q) => $q->orderByDesc('rooms_count'))
            ->when($this->sortBy === 'newest', fn($q) => $q->orderByDesc('created_at'))
            ->paginate($this->perPage);

        // Filter by availability in PHP (PostgreSQL doesn't support HAVING on subquery aliases)
        if ($this->availability === 'available') {
            $filtered = $buildings->getCollection()->filter(fn($b) => $b->available_rooms > 0);
            $buildings->setCollection($filtered);
        }

        return view('livewire.buildings.browse', [
            'buildings' => $buildings,
        ]);
    }
}
