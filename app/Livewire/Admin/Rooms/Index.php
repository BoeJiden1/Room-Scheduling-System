<?php

namespace App\Livewire\Admin\Rooms;

use App\Livewire\Traits\WithSoftDeletes;
use App\Models\Building;
use App\Models\Room;
use App\Traits\HandlesImageUpload;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
// use Livewire\Attributes\Lazy;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Masmerise\Toaster\Toastable;

#[Layout('components.layouts.app-sidebar', ['breadcrumbs' => [['label' => 'Facilities'], ['label' => 'Rooms']]])]
#[Title('Rooms - Admin - RSS')]
// #[Lazy]
class Index extends Component
{
    use WithFileUploads, WithPagination, Toastable, HandlesImageUpload, WithSoftDeletes;

    protected string $modelClass = Room::class;

    #[Url]
    public string $search = '';

    #[Url]
    public string $buildingFilter = '';

    #[Url]
    public string $typeFilter = '';

    #[Url]
    public string $statusFilter = '';

    #[Url]
    public int $perPage = 10;

    #[Url]
    public string $sortField = 'name';

    #[Url]
    public string $sortDirection = 'asc';

    #[Computed]
    public function hasActiveFilters(): bool
    {
        return $this->search !== '' 
            || $this->buildingFilter !== '' 
            || $this->typeFilter !== '' 
            || $this->statusFilter !== ''
            || $this->sortField !== 'name'
            || $this->sortDirection !== 'asc'
            || $this->showTrashed;
    }

    #[Computed]
    public function isSortDefault(): bool
    {
        return $this->sortField === 'name' && $this->sortDirection === 'asc';
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'buildingFilter', 'typeFilter', 'statusFilter', 'showTrashed']);
        $this->sortField = 'name';
        $this->sortDirection = 'asc';
        $this->resetPage();
    }

    public bool $showCreateModal = false;
    public bool $showEditModal = false;
    public bool $showDeleteModal = false;

    public string $name = '';
    public string $description = '';
    public ?int $capacity = null;
    public string $type = 'classroom';
    public ?int $building_id = null;
    public ?int $floor = null;
    public array $resource_tags = [];
    public bool $is_active = true;

    public string $newTag = '';
    public $image;
    public ?string $imagePreview = null;
    public ?string $existingImage = null;

    public ?int $editingRoomId = null;
    public ?int $deletingRoomId = null;
    public ?string $deletingRoomName = null;

    protected function rules(): array
    {
        $roomTypeValues = implode(',', \App\Enums\RoomType::values());
        
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'capacity' => 'required|integer|min:1|max:1000',
            'type' => "required|string|in:{$roomTypeValues}",
            'building_id' => 'required|exists:buildings,id',
            'floor' => 'nullable|integer|min:0|max:100',
            'resource_tags' => 'array',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ];
    }

    public function updatedImage()
    {
        $this->validate(['image' => 'image|max:2048']);
        $this->imagePreview = $this->image->temporaryUrl();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedBuildingFilter()
    {
        $this->resetPage();
    }

    public function updatedTypeFilter()
    {
        $this->resetPage();
    }

    public function updatedStatusFilter()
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

    /**
     * Update a single field inline (click-to-edit)
     */
    public function updateField(int $id, string $field, mixed $value): void
    {
        $room = Room::findOrFail($id);

        $roomTypeValues = implode(',', \App\Enums\RoomType::values());
        
        $allowedFields = [
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1|max:1000',
            'floor' => 'nullable|integer|min:0|max:100',
            'type' => "required|string|in:{$roomTypeValues}",
        ];

        if (!array_key_exists($field, $allowedFields)) {
            $this->error('Invalid field.');
            return;
        }

        $validator = validator([$field => $value], [$field => $allowedFields[$field]]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first($field));
            return;
        }

        if ($field === 'floor' && $value === '') {
            $value = null;
        }

        $room->update([$field => $value]);
        $this->success(ucfirst(str_replace('_', ' ', $field)) . ' updated successfully.');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function openEditModal(int $roomId)
    {
        $room = Room::findOrFail($roomId);

        $this->editingRoomId = $room->id;
        $this->name = $room->name;
        $this->description = $room->description ?? '';
        $this->capacity = $room->capacity;
        $this->type = $room->type;
        $this->building_id = $room->building_id;
        $this->floor = $room->floor;
        $this->resource_tags = $room->resource_tags ?? [];
        $this->is_active = $room->is_active;
        $this->existingImage = $room->image_url;
        $this->image = null;
        $this->imagePreview = null;

        $this->showEditModal = true;
    }

    public function openDeleteModal(int $roomId)
    {
        $room = Room::findOrFail($roomId);
        $this->deletingRoomId = $room->id;
        $this->deletingRoomName = $room->name;
        $this->showDeleteModal = true;
    }

    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showDeleteModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset(['name', 'description', 'capacity', 'floor', 'editingRoomId', 'deletingRoomId', 'deletingRoomName', 'newTag', 'image', 'imagePreview', 'existingImage']);
        $this->type = 'classroom';
        $this->building_id = null;
        $this->resource_tags = [];
        $this->is_active = true;
        $this->resetErrorBag();
    }

    public function removeImage()
    {
        if ($this->editingRoomId) {
            $room = Room::findOrFail($this->editingRoomId);
            if ($room->image) {
                Storage::disk('public')->delete($room->image);
                $room->update(['image' => null]);
            }
            $this->existingImage = null;
        }
        $this->image = null;
        $this->imagePreview = null;
    }

    public function addTag()
    {
        $tag = trim($this->newTag);
        if ($tag && !in_array($tag, $this->resource_tags)) {
            $this->resource_tags[] = $tag;
        }
        $this->newTag = '';
    }

    public function removeTag(int $index)
    {
        unset($this->resource_tags[$index]);
        $this->resource_tags = array_values($this->resource_tags);
    }

    public function createRoom()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'description' => $this->description ?: null,
            'capacity' => $this->capacity,
            'type' => $this->type,
            'building_id' => $this->building_id,
            'floor' => $this->floor,
            'resource_tags' => $this->resource_tags,
            'is_active' => $this->is_active,
        ];

        if ($this->image) {
            $data['image'] = $this->processAndStoreImage($this->image, 'rooms');
        }

        Room::create($data);

        $this->closeModals();
        $this->success('Room created successfully.');
    }

    public function updateRoom()
    {
        $this->validate();

        $room = Room::findOrFail($this->editingRoomId);

        $data = [
            'name' => $this->name,
            'description' => $this->description ?: null,
            'capacity' => $this->capacity,
            'type' => $this->type,
            'building_id' => $this->building_id,
            'floor' => $this->floor,
            'resource_tags' => $this->resource_tags,
            'is_active' => $this->is_active,
        ];

        if ($this->image) {
            $data['image'] = $this->replaceImage($this->image, $room->image, 'rooms');
        }

        $room->update($data);

        $this->closeModals();
        $this->success('Room updated successfully.');
    }

    public function deleteRoom()
    {
        $room = Room::findOrFail($this->deletingRoomId);

        if ($room->bookings()->where('end_time', '>', now())->count() > 0) {
            $this->error('Cannot delete room with upcoming bookings.');
            $this->closeModals();
            return;
        }

        $room->delete();

        $this->closeModals();
        $this->success('Room deleted successfully.');
    }

    public function toggleActive(int $roomId)
    {
        $room = Room::findOrFail($roomId);
        $room->update(['is_active' => !$room->is_active]);
    }

    /**
     * Cleanup before force deleting a room (delete image).
     */
    protected function beforeForceDelete($model): void
    {
        if ($model->image) {
            Storage::disk('public')->delete($model->image);
        }
    }

    #[Computed]
    public function stats(): array
    {
        $stats = DB::selectOne("
            SELECT 
                COUNT(*) as total,
                COUNT(*) FILTER (WHERE is_active = true) as active,
                COALESCE(SUM(capacity), 0) as total_capacity,
                COUNT(DISTINCT type) as types
            FROM rooms
            WHERE deleted_at IS NULL
        ");

        return [
            'total' => $stats->total ?? 0,
            'active' => $stats->active ?? 0,
            'total_capacity' => $stats->total_capacity ?? 0,
            'types' => $stats->types ?? 0,
        ];
    }

    #[Computed]
    public function buildings()
    {
        return Cache::remember('admin_buildings_list', 300, function () {
            return Building::orderBy('name')->get(['id', 'name']);
        });
    }

    #[Computed]
    public function buildingOptions(): array
    {
        return $this->buildings()->map(fn ($building) => [
            'value' => $building->id,
            'label' => $building->name,
        ])->toArray();
    }

    #[Computed]
    public function buildingFilterOptions(): array
    {
        return collect([['value' => '', 'label' => 'All Buildings']])
            ->concat($this->buildingOptions())
            ->toArray();
    }

    #[Computed]
    public function roomTypes(): array
    {
        return \App\Enums\RoomType::options();
    }

    public function render()
    {
        $query = Room::query()
            ->with('building')
            ->when($this->search, function ($q) {
                $q->where(function ($query) {
                    $query->where('name', 'ilike', "%{$this->search}%")
                        ->orWhere('description', 'ilike', "%{$this->search}%")
                        ->orWhereHas('building', fn ($b) => $b->where('name', 'ilike', "%{$this->search}%"));
                });
            })
            ->when($this->buildingFilter, fn ($q) => $q->where('building_id', $this->buildingFilter))
            ->when($this->typeFilter, fn ($q) => $q->where('type', $this->typeFilter))
            ->when($this->statusFilter === 'active', fn ($q) => $q->where('is_active', true))
            ->when($this->statusFilter === 'inactive', fn ($q) => $q->where('is_active', false))
            ->withCount('bookings')
            ->when($this->sortField === 'name', fn ($q) => $q->orderBy('name', $this->sortDirection))
            ->when($this->sortField === 'building', fn ($q) => $q->orderBy(Building::select('name')->whereColumn('buildings.id', 'rooms.building_id'), $this->sortDirection))
            ->when($this->sortField === 'type', fn ($q) => $q->orderBy('type', $this->sortDirection))
            ->when($this->sortField === 'capacity', fn ($q) => $q->orderBy('capacity', $this->sortDirection))
            ->when($this->sortField === 'bookings', fn ($q) => $q->orderBy('bookings_count', $this->sortDirection))
            ->when($this->sortField === 'status', fn ($q) => $q->orderBy('is_active', $this->sortDirection));

        // Apply trashed filter
        $rooms = $this->applyTrashedFilter($query)->paginate($this->perPage);

        return view('livewire.admin.rooms.index', [
            'rooms' => $rooms,
        ]);
    }
}
