<?php

namespace App\Livewire\Admin\Buildings;

use App\Livewire\Traits\WithSoftDeletes;
use App\Models\Building;
use App\Traits\HandlesImageUpload;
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

#[Layout('components.layouts.app-sidebar', ['breadcrumbs' => [['label' => 'Facilities'], ['label' => 'Buildings']]])]
#[Title('Buildings - Admin - RSS')]
// #[Lazy]
class Index extends Component
{
    use WithFileUploads, WithPagination, Toastable, HandlesImageUpload, WithSoftDeletes;

    protected string $modelClass = Building::class;

    #[Url]
    public string $search = '';

    #[Url]
    public string $hasRoomsFilter = '';

    #[Url]
    public string $floorsFilter = '';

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
            || $this->hasRoomsFilter !== ''
            || $this->floorsFilter !== ''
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
        $this->reset(['search', 'hasRoomsFilter', 'floorsFilter', 'showTrashed']);
        $this->sortField = 'name';
        $this->sortDirection = 'asc';
        $this->resetPage();
    }

    public bool $showCreateModal = false;
    public bool $showEditModal = false;
    public bool $showDeleteModal = false;

    public string $name = '';
    public string $code = '';
    public string $description = '';
    public ?int $floors = null;
    public $image;
    public ?string $imagePreview = null;
    public ?string $existingImage = null;

    public ?int $editingBuildingId = null;
    public ?int $deletingBuildingId = null;
    public ?string $deletingBuildingName = null;

    protected function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20',
            'description' => 'nullable|string|max:500',
            'floors' => 'nullable|integer|min:1|max:100',
            'image' => 'nullable|image|max:2048',
        ];

        if (!$this->editingBuildingId) {
            $rules['code'] .= '|unique:buildings,code';
        } else {
            $rules['code'] .= '|unique:buildings,code,' . $this->editingBuildingId;
        }

        return $rules;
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
        $building = Building::findOrFail($id);

        $allowedFields = [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:buildings,code,' . $id,
            'description' => 'nullable|string|max:500',
            'floors' => 'nullable|integer|min:1|max:100',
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

        if (in_array($field, ['description', 'floors']) && $value === '') {
            $value = null;
        }

        $building->update([$field => $value]);
        $this->success(ucfirst(str_replace('_', ' ', $field)) . ' updated successfully.');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function openEditModal(int $buildingId)
    {
        $building = Building::findOrFail($buildingId);

        $this->editingBuildingId = $building->id;
        $this->name = $building->name;
        $this->code = $building->code;
        $this->description = $building->description ?? '';
        $this->floors = $building->floors;
        $this->existingImage = $building->image_url;
        $this->image = null;
        $this->imagePreview = null;

        $this->showEditModal = true;
    }

    public function openDeleteModal(int $buildingId)
    {
        $building = Building::findOrFail($buildingId);
        $this->deletingBuildingId = $building->id;
        $this->deletingBuildingName = $building->name;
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
        $this->reset(['name', 'code', 'description', 'floors', 'editingBuildingId', 'deletingBuildingId', 'deletingBuildingName', 'image', 'imagePreview', 'existingImage']);
        $this->resetErrorBag();
    }

    public function removeImage()
    {
        if ($this->editingBuildingId) {
            $building = Building::findOrFail($this->editingBuildingId);
            if ($building->image) {
                Storage::disk('public')->delete($building->image);
                $building->update(['image' => null]);
            }
            $this->existingImage = null;
        }
        $this->image = null;
        $this->imagePreview = null;
    }

    public function createBuilding()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description ?: null,
            'floors' => $this->floors,
        ];

        if ($this->image) {
            $data['image'] = $this->processAndStoreImage($this->image, 'buildings');
        }

        Building::create($data);

        $this->closeModals();
        $this->success('Building created successfully.');
    }

    public function updateBuilding()
    {
        $this->validate();

        $building = Building::findOrFail($this->editingBuildingId);

        $data = [
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description ?: null,
            'floors' => $this->floors,
        ];

        if ($this->image) {
            $data['image'] = $this->replaceImage($this->image, $building->image, 'buildings');
        }

        $building->update($data);

        $this->closeModals();
        $this->success('Building updated successfully.');
    }

    public function deleteBuilding()
    {
        $building = Building::findOrFail($this->deletingBuildingId);

        if ($building->rooms()->count() > 0) {
            $this->error('Cannot delete building with associated rooms.');
            $this->closeModals();
            return;
        }

        $building->delete();

        $this->closeModals();
        $this->success('Building deleted successfully.');
    }

    /**
     * Cleanup before force deleting a building (delete image).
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
                (SELECT COUNT(*) FROM buildings WHERE deleted_at IS NULL) as total,
                (SELECT COUNT(DISTINCT b.id) FROM buildings b INNER JOIN rooms r ON r.building_id = b.id WHERE b.deleted_at IS NULL AND r.deleted_at IS NULL) as with_rooms,
                (SELECT COUNT(*) FROM rooms WHERE deleted_at IS NULL) as total_rooms,
                (SELECT COALESCE(SUM(floors), 0) FROM buildings WHERE deleted_at IS NULL) as total_floors
        ");

        return [
            'total' => $stats->total ?? 0,
            'with_rooms' => $stats->with_rooms ?? 0,
            'total_rooms' => $stats->total_rooms ?? 0,
            'total_floors' => $stats->total_floors ?? 0,
        ];
    }

    public function render()
    {
        $query = Building::query()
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
            ->withCount('rooms')
            ->when($this->sortField === 'name', fn ($q) => $q->orderBy('name', $this->sortDirection))
            ->when($this->sortField === 'code', fn ($q) => $q->orderBy('code', $this->sortDirection))
            ->when($this->sortField === 'floors', fn ($q) => $q->orderBy('floors', $this->sortDirection))
            ->when($this->sortField === 'rooms', fn ($q) => $q->orderBy('rooms_count', $this->sortDirection));

        // Apply trashed filter
        $buildings = $this->applyTrashedFilter($query)->paginate($this->perPage);

        return view('livewire.admin.buildings.index', [
            'buildings' => $buildings,
        ]);
    }
}
