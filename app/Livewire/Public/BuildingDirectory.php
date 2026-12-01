<?php

namespace App\Livewire\Public;

use App\Models\Building;
use App\Models\Room;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
// use Livewire\Attributes\Lazy;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

// #[Lazy]
class BuildingDirectory extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $hasRoomsFilter = '';

    #[Url]
    public string $floorsFilter = '';

    #[Url]
    public string $viewMode = 'grid';

    #[Url]
    public int $perPage = 12;

    #[Computed]
    public function hasActiveFilters(): bool
    {
        return $this->search !== ''
            || $this->hasRoomsFilter !== ''
            || $this->floorsFilter !== '';
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'hasRoomsFilter', 'floorsFilter']);
        $this->resetPage();
    }

    public ?array $selectedBuilding = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    public function viewBuilding(int $buildingId): void
    {
        $building = Building::withCount(['rooms' => fn($q) => $q->where('is_active', true)])
            ->with(['rooms' => fn($q) => $q->where('is_active', true)->orderBy('name')->limit(10)])
            ->find($buildingId);

        if ($building) {
            $this->selectedBuilding = [
                'id' => $building->id,
                'name' => $building->name,
                'code' => $building->code,
                'description' => $building->description,
                'floors' => $building->floors,
                'image' => $building->image_url,
                'rooms_count' => $building->rooms_count,
                'rooms' => $building->rooms->map(fn($r) => [
                    'id' => $r->id,
                    'name' => $r->name,
                    'type' => $r->type,
                    'capacity' => $r->capacity,
                    'floor' => $r->floor,
                ])->toArray(),
            ];
        }
    }

    public function closeModal(): void
    {
        $this->selectedBuilding = null;
    }

    #[Computed]
    public function stats(): array
    {
        // Combined query for all stats
        $stats = DB::selectOne("
            SELECT 
                (SELECT COUNT(*) FROM buildings WHERE deleted_at IS NULL) as total_buildings,
                (SELECT COUNT(*) FROM rooms WHERE is_active = true AND deleted_at IS NULL) as total_rooms,
                (SELECT COALESCE(SUM(capacity), 0) FROM rooms WHERE is_active = true AND deleted_at IS NULL) as total_capacity
        ");

        return [
            'total_buildings' => $stats->total_buildings ?? 0,
            'total_rooms' => $stats->total_rooms ?? 0,
            'total_capacity' => $stats->total_capacity ?? 0,
        ];
    }

    public function render()
    {
        $query = Building::withCount(['rooms' => fn($q) => $q->where('is_active', true)])
            ->when($this->search, function ($q) {
                $q->where(function ($query) {
                    $query->where('name', 'ilike', "%{$this->search}%")
                        ->orWhere('code', 'ilike', "%{$this->search}%")
                        ->orWhere('description', 'ilike', "%{$this->search}%");
                });
            })
            ->when($this->hasRoomsFilter !== '', function ($q) {
                if ($this->hasRoomsFilter === 'with_rooms') {
                    $q->has('rooms');
                } elseif ($this->hasRoomsFilter === 'without_rooms') {
                    $q->doesntHave('rooms');
                }
            })
            ->when($this->floorsFilter !== '', function ($q) {
                if ($this->floorsFilter === '1') {
                    $q->where('floors', 1);
                } elseif ($this->floorsFilter === '2-3') {
                    $q->whereBetween('floors', [2, 3]);
                } elseif ($this->floorsFilter === '4-5') {
                    $q->whereBetween('floors', [4, 5]);
                } elseif ($this->floorsFilter === '6+') {
                    $q->where('floors', '>=', 6);
                }
            })
            ->orderBy('name');

        $buildings = $query->paginate($this->perPage);

        return view('livewire.public.building-directory', [
            'buildings' => $buildings,
            'stats' => $this->stats,
        ])->layout('components.layouts.guest', ['title' => 'Building Directory - RSS']);
    }
}
