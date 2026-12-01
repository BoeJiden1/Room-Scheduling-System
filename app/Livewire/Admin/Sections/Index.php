<?php

namespace App\Livewire\Admin\Sections;

use App\Livewire\Traits\WithSoftDeletes;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Term;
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

#[Layout('components.layouts.app-sidebar', ['breadcrumbs' => [['label' => 'Academic'], ['label' => 'Course Sections']]])]
#[Title('Course Sections - Admin - RSS')]
// #[Lazy]
class Index extends Component
{
    use WithPagination, Toastable, WithSoftDeletes;

    protected string $modelClass = CourseSection::class;

    #[Url]
    public string $search = '';

    #[Url]
    public string $termFilter = '';

    #[Url]
    public string $courseFilter = '';

    #[Url]
    public string $statusFilter = '';

    #[Url]
    public int $perPage = 10;

    #[Url]
    public string $sortField = 'created_at';

    #[Url]
    public string $sortDirection = 'desc';

    #[Computed]
    public function hasActiveFilters(): bool
    {
        return $this->search !== '' 
            || $this->termFilter !== '' 
            || $this->courseFilter !== '' 
            || $this->statusFilter !== ''
            || $this->sortField !== 'created_at'
            || $this->sortDirection !== 'desc'
            || $this->showTrashed;
    }

    #[Computed]
    public function isSortDefault(): bool
    {
        return $this->sortField === 'created_at' && $this->sortDirection === 'desc';
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'termFilter', 'courseFilter', 'statusFilter', 'showTrashed']);
        $this->sortField = 'created_at';
        $this->sortDirection = 'desc';
        $this->resetPage();
    }

    public bool $showCreateModal = false;
    public bool $showEditModal = false;
    public bool $showDeleteModal = false;

    public ?int $course_id = null;
    public ?int $term_id = null;
    public string $section_code = '';
    public ?int $instructor_id = null;
    public ?int $capacity = null;
    public string $status = 'active';
    public bool $is_lab = false;

    public ?int $editingSectionId = null;
    public ?int $deletingSectionId = null;
    public ?string $deletingSectionName = null;

    protected function rules(): array
    {
        return [
            'course_id' => 'required|exists:courses,id',
            'term_id' => 'required|exists:terms,id',
            'section_code' => 'required|string|max:20',
            'instructor_id' => 'nullable|exists:users,id',
            'capacity' => 'nullable|integer|min:1|max:500',
            'status' => 'required|in:active,inactive,cancelled',
            'is_lab' => 'boolean',
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedTermFilter()
    {
        $this->resetPage();
    }

    public function updatedCourseFilter()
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
        $section = CourseSection::findOrFail($id);

        $allowedFields = [
            'section_code' => 'required|string|max:20',
            'capacity' => 'nullable|integer|min:1|max:500',
            'status' => 'required|in:active,inactive,cancelled',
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

        if ($field === 'capacity' && $value === '') {
            $value = null;
        }

        $section->update([$field => $value]);
        $this->success(ucfirst(str_replace('_', ' ', $field)) . ' updated successfully.');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $activeTerm = Term::where('is_active', true)->first();
        if ($activeTerm) {
            $this->term_id = $activeTerm->id;
        }
        $this->showCreateModal = true;
    }

    public function openEditModal(int $sectionId)
    {
        $section = CourseSection::findOrFail($sectionId);

        $this->editingSectionId = $section->id;
        $this->course_id = $section->course_id;
        $this->term_id = $section->term_id;
        $this->section_code = $section->section_code;
        $this->instructor_id = $section->instructor_id;
        $this->capacity = $section->capacity;
        $this->status = $section->status ?? 'active';
        $this->is_lab = $section->is_lab ?? false;

        $this->showEditModal = true;
    }

    public function openDeleteModal(int $sectionId)
    {
        $section = CourseSection::with('course')->findOrFail($sectionId);
        $this->deletingSectionId = $section->id;
        $this->deletingSectionName = "{$section->course->code} - {$section->section_code}";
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
        $this->reset(['course_id', 'term_id', 'section_code', 'instructor_id', 'capacity', 'editingSectionId', 'deletingSectionId', 'deletingSectionName']);
        $this->status = 'active';
        $this->is_lab = false;
        $this->resetErrorBag();
    }

    public function createSection()
    {
        $this->validate();

        CourseSection::create([
            'course_id' => $this->course_id,
            'term_id' => $this->term_id,
            'section_code' => strtoupper($this->section_code),
            'instructor_id' => $this->instructor_id,
            'capacity' => $this->capacity,
            'status' => $this->status,
            'is_lab' => $this->is_lab,
        ]);

        $this->closeModals();
        $this->success('Course section created successfully.');
    }

    public function updateSection()
    {
        $this->validate();

        $section = CourseSection::findOrFail($this->editingSectionId);

        $section->update([
            'course_id' => $this->course_id,
            'term_id' => $this->term_id,
            'section_code' => strtoupper($this->section_code),
            'instructor_id' => $this->instructor_id,
            'capacity' => $this->capacity,
            'status' => $this->status,
            'is_lab' => $this->is_lab,
        ]);

        $this->closeModals();
        $this->success('Course section updated successfully.');
    }

    public function deleteSection()
    {
        $section = CourseSection::findOrFail($this->deletingSectionId);

        if ($section->bookings()->count() > 0) {
            $this->error('Cannot delete section with associated bookings.');
            $this->closeModals();

            return;
        }

        $section->delete();

        $this->closeModals();
        $this->success('Course section deleted successfully.');
    }

    #[Computed]
    public function stats(): array
    {
        // Combined query for all stats
        $stats = DB::selectOne("
            SELECT 
                COUNT(*) as total,
                COUNT(*) FILTER (WHERE status = 'active') as active,
                COUNT(*) FILTER (WHERE term_id IN (SELECT id FROM terms WHERE is_active = true AND deleted_at IS NULL)) as current_term
            FROM course_sections
            WHERE deleted_at IS NULL
        ");

        return [
            'total' => $stats->total ?? 0,
            'active' => $stats->active ?? 0,
            'current_term' => $stats->current_term ?? 0,
        ];
    }

    #[Computed]
    public function terms()
    {
        return Cache::remember('admin_terms_list', 300, function () {
            return Term::orderBy('start_date', 'desc')->get(['id', 'name']);
        });
    }

    #[Computed]
    public function courses()
    {
        return Cache::remember('admin_courses_list', 300, function () {
            return Course::orderBy('code')->get(['id', 'code', 'name']);
        });
    }

    #[Computed]
    public function instructors()
    {
        return Cache::remember('admin_instructors_list', 300, function () {
            return User::where('role', 'instructor')
                ->orWhere('role', 'admin')
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->get(['id', 'first_name', 'last_name']);
        });
    }

    #[Computed]
    public function termOptions(): array
    {
        return $this->terms()->map(fn ($term) => [
            'value' => $term->id,
            'label' => $term->name,
        ])->toArray();
    }

    #[Computed]
    public function termFilterOptions(): array
    {
        return collect([['value' => '', 'label' => 'All Terms']])
            ->concat($this->termOptions())
            ->toArray();
    }

    #[Computed]
    public function courseOptions(): array
    {
        return $this->courses()->map(fn ($course) => [
            'value' => $course->id,
            'label' => "{$course->code} - {$course->name}",
        ])->toArray();
    }

    #[Computed]
    public function courseFilterOptions(): array
    {
        return collect([['value' => '', 'label' => 'All Courses']])
            ->concat($this->courseOptions())
            ->toArray();
    }

    #[Computed]
    public function instructorOptions(): array
    {
        return collect([['value' => '', 'label' => 'No Instructor']])
            ->concat($this->instructors()->map(fn ($instructor) => [
                'value' => $instructor->id,
                'label' => $instructor->full_name,
            ]))
            ->toArray();
    }

    public function render()
    {
        $query = CourseSection::with(['course', 'term', 'instructor'])
            ->when($this->search, function ($q) {
                $q->where(function ($query) {
                    $query->where('section_code', 'ilike', "%{$this->search}%")
                        ->orWhereHas('course', fn ($c) => $c->where('code', 'ilike', "%{$this->search}%")
                            ->orWhere('name', 'ilike', "%{$this->search}%"))
                        ->orWhereHas('instructor', fn ($i) => $i->where('first_name', 'ilike', "%{$this->search}%")
                            ->orWhere('last_name', 'ilike', "%{$this->search}%"));
                });
            })
            ->when($this->termFilter, fn ($q) => $q->where('term_id', $this->termFilter))
            ->when($this->courseFilter, fn ($q) => $q->where('course_id', $this->courseFilter))
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->withCount('bookings')
            ->when($this->sortField === 'created_at', fn ($q) => $q->orderBy('created_at', $this->sortDirection))
            ->when($this->sortField === 'section', fn ($q) => $q->orderBy(Course::select('code')->whereColumn('courses.id', 'course_sections.course_id'), $this->sortDirection))
            ->when($this->sortField === 'term', fn ($q) => $q->orderBy(Term::select('name')->whereColumn('terms.id', 'course_sections.term_id'), $this->sortDirection))
            ->when($this->sortField === 'instructor', fn ($q) => $q->orderBy(User::select('last_name')->whereColumn('users.id', 'course_sections.instructor_id'), $this->sortDirection))
            ->when($this->sortField === 'capacity', fn ($q) => $q->orderBy('capacity', $this->sortDirection))
            ->when($this->sortField === 'bookings', fn ($q) => $q->orderBy('bookings_count', $this->sortDirection))
            ->when($this->sortField === 'status', fn ($q) => $q->orderBy('status', $this->sortDirection));

        // Apply trashed filter
        $sections = $this->applyTrashedFilter($query)->paginate($this->perPage);

        return view('livewire.admin.sections.index', [
            'sections' => $sections,
        ]);
    }
}
