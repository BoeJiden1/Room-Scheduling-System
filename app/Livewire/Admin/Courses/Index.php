<?php

namespace App\Livewire\Admin\Courses;

use App\Livewire\Traits\WithSoftDeletes;
use App\Models\Course;
use App\Models\Department;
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

#[Layout('components.layouts.app-sidebar', ['breadcrumbs' => [['label' => 'Academic'], ['label' => 'Courses']]])]
#[Title('Courses - Admin - RSS')]
// #[Lazy]
class Index extends Component
{
    use WithPagination, Toastable, WithSoftDeletes;

    protected string $modelClass = Course::class;

    #[Url]
    public string $search = '';

    #[Url]
    public string $departmentFilter = '';

    #[Url]
    public int $perPage = 10;

    #[Url]
    public string $sortField = 'code';

    #[Url]
    public string $sortDirection = 'asc';

    #[Computed]
    public function hasActiveFilters(): bool
    {
        return $this->search !== '' 
            || $this->departmentFilter !== ''
            || $this->sortField !== 'code'
            || $this->sortDirection !== 'asc'
            || $this->showTrashed;
    }

    #[Computed]
    public function isSortDefault(): bool
    {
        return $this->sortField === 'code' && $this->sortDirection === 'asc';
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'departmentFilter', 'showTrashed']);
        $this->sortField = 'code';
        $this->sortDirection = 'asc';
        $this->resetPage();
    }

    public bool $showCreateModal = false;
    public bool $showEditModal = false;
    public bool $showDeleteModal = false;

    public string $code = '';
    public string $name = '';
    public ?int $units = null;
    public ?int $department_id = null;
    public string $description = '';

    public ?int $editingCourseId = null;
    public ?int $deletingCourseId = null;
    public ?string $deletingCourseName = null;

    protected function rules(): array
    {
        $uniqueRule = $this->editingCourseId
            ? 'unique:courses,code,'.$this->editingCourseId
            : 'unique:courses,code';

        return [
            'code' => ['required', 'string', 'max:20', $uniqueRule],
            'name' => 'required|string|max:255',
            'units' => 'nullable|integer|min:1|max:12',
            'department_id' => 'nullable|integer|exists:departments,id',
            'description' => 'nullable|string|max:1000',
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedDepartmentFilter()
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
        $course = Course::findOrFail($id);

        $allowedFields = [
            'code' => 'required|string|max:20|unique:courses,code,' . $id,
            'name' => 'required|string|max:255',
            'units' => 'nullable|integer|min:1|max:12',
            'department_id' => 'nullable|integer|exists:departments,id',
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

        if (in_array($field, ['units', 'department_id']) && $value === '') {
            $value = null;
        }

        $course->update([$field => $value]);
        $this->success(ucfirst(str_replace('_', ' ', $field)) . ' updated successfully.');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function openEditModal(int $courseId)
    {
        $course = Course::findOrFail($courseId);

        $this->editingCourseId = $course->id;
        $this->code = $course->code;
        $this->name = $course->name;
        $this->units = $course->units;
        $this->department_id = $course->department_id;
        $this->description = $course->description ?? '';

        $this->showEditModal = true;
    }

    public function openDeleteModal(int $courseId)
    {
        $course = Course::findOrFail($courseId);
        $this->deletingCourseId = $course->id;
        $this->deletingCourseName = "{$course->code} - {$course->name}";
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
        $this->reset(['code', 'name', 'units', 'department_id', 'description', 'editingCourseId', 'deletingCourseId', 'deletingCourseName']);
        $this->resetErrorBag();
    }

    public function createCourse()
    {
        $this->validate();

        Course::create([
            'code' => strtoupper($this->code),
            'name' => $this->name,
            'units' => $this->units,
            'department_id' => $this->department_id,
            'description' => $this->description ?: null,
        ]);

        $this->closeModals();
        $this->success('Course created successfully.');
    }

    public function updateCourse()
    {
        $this->validate();

        $course = Course::findOrFail($this->editingCourseId);

        $course->update([
            'code' => strtoupper($this->code),
            'name' => $this->name,
            'units' => $this->units,
            'department_id' => $this->department_id,
            'description' => $this->description ?: null,
        ]);

        $this->closeModals();
        $this->success('Course updated successfully.');
    }

    public function deleteCourse()
    {
        $course = Course::findOrFail($this->deletingCourseId);

        if ($course->sections()->count() > 0) {
            $this->error('Cannot delete course with associated sections.');
            $this->closeModals();

            return;
        }

        $course->delete();

        $this->closeModals();
        $this->success('Course deleted successfully.');
    }

    #[Computed]
    public function stats(): array
    {
        // Combined query for all stats
        $stats = DB::selectOne("
            SELECT 
                COUNT(*) as total,
                COUNT(*) FILTER (WHERE EXISTS (SELECT 1 FROM course_sections WHERE course_sections.course_id = courses.id AND course_sections.deleted_at IS NULL)) as with_sections,
                COUNT(DISTINCT department_id) FILTER (WHERE department_id IS NOT NULL) as departments
            FROM courses
            WHERE deleted_at IS NULL
        ");

        return [
            'total' => $stats->total ?? 0,
            'with_sections' => $stats->with_sections ?? 0,
            'departments' => $stats->departments ?? 0,
        ];
    }

    #[Computed]
    public function departments()
    {
        return Cache::remember('admin_departments_list', 300, function () {
            return Department::orderBy('name')->get(['id', 'name']);
        });
    }

    #[Computed]
    public function departmentOptions(): array
    {
        return $this->departments()->map(fn ($dept) => [
            'value' => $dept->id,
            'label' => $dept->name,
        ])->toArray();
    }

    #[Computed]
    public function departmentFilterOptions(): array
    {
        return collect([['value' => '', 'label' => 'All Departments']])
            ->concat($this->departmentOptions())
            ->toArray();
    }

    public function render()
    {
        $query = Course::query()
            ->when($this->search, function ($q) {
                $q->where(function ($query) {
                    $query->where('code', 'ilike', "%{$this->search}%")
                        ->orWhere('name', 'ilike', "%{$this->search}%")
                        ->orWhere('description', 'ilike', "%{$this->search}%");
                });
            })
            ->when($this->departmentFilter, fn ($q) => $q->where('department_id', $this->departmentFilter))
            ->with('department')
            ->withCount('sections')
            ->when($this->sortField === 'code', fn ($q) => $q->orderBy('code', $this->sortDirection))
            ->when($this->sortField === 'name', fn ($q) => $q->orderBy('name', $this->sortDirection))
            ->when($this->sortField === 'department', fn ($q) => $q->orderByRaw('(SELECT name FROM departments WHERE departments.id = courses.department_id) ' . $this->sortDirection))
            ->when($this->sortField === 'units', fn ($q) => $q->orderBy('units', $this->sortDirection))
            ->when($this->sortField === 'sections', fn ($q) => $q->orderBy('sections_count', $this->sortDirection));

        // Apply trashed filter
        $courses = $this->applyTrashedFilter($query)->paginate($this->perPage);

        return view('livewire.admin.courses.index', [
            'courses' => $courses,
        ]);
    }
}
