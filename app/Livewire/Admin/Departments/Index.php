<?php

namespace App\Livewire\Admin\Departments;

use App\Livewire\Traits\WithSoftDeletes;
use App\Models\Department;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
// use Livewire\Attributes\Lazy;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Masmerise\Toaster\Toastable;

#[Layout('components.layouts.app-sidebar', ['breadcrumbs' => [['label' => 'Academic'], ['label' => 'Departments']]])]
#[Title('Departments - Admin - RSS')]
// #[Lazy]
class Index extends Component
{
    use WithPagination, Toastable, WithSoftDeletes;

    protected string $modelClass = Department::class;

    #[Url]
    public string $search = '';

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
        $this->reset(['search', 'statusFilter', 'showTrashed']);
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
    public bool $is_active = true;

    public ?int $editingDepartmentId = null;
    public ?int $deletingDepartmentId = null;
    public ?string $deletingDepartmentName = null;

    protected function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:100',
            'code' => 'required|string|max:20',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ];

        if (!$this->editingDepartmentId) {
            $rules['name'] .= '|unique:departments,name';
            $rules['code'] .= '|unique:departments,code';
        } else {
            $rules['name'] .= '|unique:departments,name,' . $this->editingDepartmentId;
            $rules['code'] .= '|unique:departments,code,' . $this->editingDepartmentId;
        }

        return $rules;
    }

    public function updatedSearch()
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
        $department = Department::findOrFail($id);

        $allowedFields = [
            'name' => 'required|string|max:100|unique:departments,name,' . $id,
            'code' => 'required|string|max:20|unique:departments,code,' . $id,
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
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

        if ($field === 'description' && $value === '') {
            $value = null;
        }

        if ($field === 'is_active') {
            $value = (bool) $value;
        }

        $department->update([$field => $value]);
        $this->success(ucfirst(str_replace('_', ' ', $field)) . ' updated successfully.');
    }

    public function toggleActive(int $id): void
    {
        $department = Department::findOrFail($id);

        // If trying to deactivate, check for constraints
        if ($department->is_active) {
            $hasUsers = $department->users()->exists();
            $hasCourses = $department->courses()->exists();

            if ($hasUsers || $hasCourses) {
                $constraints = [];
                if ($hasUsers) {
                    $constraints[] = $department->users()->count() . ' user(s)';
                }
                if ($hasCourses) {
                    $constraints[] = $department->courses()->count() . ' course(s)';
                }
                
                $this->error('Cannot deactivate department with ' . implode(' and ', $constraints) . ' assigned.');
                return;
            }
        }

        $department->update(['is_active' => !$department->is_active]);
        $this->success('Department status updated successfully.');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function openEditModal(int $departmentId)
    {
        $department = Department::findOrFail($departmentId);

        $this->editingDepartmentId = $department->id;
        $this->name = $department->name;
        $this->code = $department->code;
        $this->description = $department->description ?? '';
        $this->is_active = $department->is_active;

        $this->showEditModal = true;
    }

    public function openDeleteModal(int $departmentId)
    {
        $department = Department::findOrFail($departmentId);
        $this->deletingDepartmentId = $department->id;
        $this->deletingDepartmentName = $department->name;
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
        $this->reset(['name', 'code', 'description', 'editingDepartmentId', 'deletingDepartmentId', 'deletingDepartmentName']);
        $this->is_active = true;
        $this->resetValidation();
    }

    public function createDepartment()
    {
        $this->validate();

        Department::create([
            'name' => $this->name,
            'code' => strtoupper($this->code),
            'description' => $this->description ?: null,
            'is_active' => $this->is_active,
        ]);

        $this->closeModals();
        $this->success('Department created successfully.');
    }

    public function updateDepartment()
    {
        $this->validate();

        $department = Department::findOrFail($this->editingDepartmentId);

        $department->update([
            'name' => $this->name,
            'code' => strtoupper($this->code),
            'description' => $this->description ?: null,
            'is_active' => $this->is_active,
        ]);

        $this->closeModals();
        $this->success('Department updated successfully.');
    }

    public function deleteDepartment()
    {
        $department = Department::findOrFail($this->deletingDepartmentId);

        // Check for associated users and courses
        $usersCount = $department->users()->count();
        $coursesCount = $department->courses()->count();

        if ($usersCount > 0 || $coursesCount > 0) {
            $this->error("Cannot delete department. It has {$usersCount} users and {$coursesCount} courses associated.");
            $this->closeModals();
            return;
        }

        $department->delete();

        $this->closeModals();
        $this->success('Department deleted successfully.');
    }

    #[Computed]
    public function stats(): array
    {
        // Combined query for all stats
        $stats = DB::selectOne("
            SELECT 
                COUNT(*) as total,
                COUNT(*) FILTER (WHERE is_active = true) as active,
                COUNT(*) FILTER (WHERE is_active = false) as inactive,
                COUNT(*) FILTER (WHERE EXISTS (SELECT 1 FROM users WHERE users.department_id = departments.id AND users.deleted_at IS NULL)) as with_users
            FROM departments
            WHERE deleted_at IS NULL
        ");

        return [
            'total' => $stats->total ?? 0,
            'active' => $stats->active ?? 0,
            'inactive' => $stats->inactive ?? 0,
            'with_users' => $stats->with_users ?? 0,
        ];
    }

    public function render()
    {
        $query = Department::query()
            ->withCount(['users', 'courses'])
            ->when($this->search, fn ($q) => $q->where(function ($query) {
                $query->where('name', 'ilike', "%{$this->search}%")
                    ->orWhere('code', 'ilike', "%{$this->search}%")
                    ->orWhere('description', 'ilike', "%{$this->search}%");
            }))
            ->when($this->statusFilter !== '', fn ($q) => $q->where('is_active', $this->statusFilter === 'active'))
            ->orderBy($this->sortField, $this->sortDirection);

        // Apply trashed filter
        $departments = $this->applyTrashedFilter($query)->paginate($this->perPage);

        return view('livewire.admin.departments.index', [
            'departments' => $departments,
        ]);
    }
}
