<?php

namespace App\Livewire\Admin\Terms;

use App\Livewire\Traits\WithSoftDeletes;
use App\Models\Term;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
// use Livewire\Attributes\Lazy;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Masmerise\Toaster\Toastable;

#[Layout('components.layouts.app-sidebar', ['breadcrumbs' => [['label' => 'Academic'], ['label' => 'Terms']]])]
#[Title('Terms - Admin - RSS')]
// #[Lazy]
class Index extends Component
{
    use WithPagination, Toastable, WithSoftDeletes;

    protected string $modelClass = Term::class;

    #[Url]
    public string $search = '';

    #[Url]
    public string $statusFilter = '';

    #[Url]
    public int $perPage = 10;

    #[Url]
    public string $sortField = 'start_date';

    #[Url]
    public string $sortDirection = 'desc';

    #[Computed]
    public function hasActiveFilters(): bool
    {
        return $this->search !== '' 
            || $this->statusFilter !== ''
            || $this->sortField !== 'start_date'
            || $this->sortDirection !== 'desc'
            || $this->showTrashed;
    }

    #[Computed]
    public function isSortDefault(): bool
    {
        return $this->sortField === 'start_date' && $this->sortDirection === 'desc';
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'statusFilter', 'showTrashed']);
        $this->sortField = 'start_date';
        $this->sortDirection = 'desc';
        $this->resetPage();
    }

    public bool $showCreateModal = false;
    public bool $showEditModal = false;
    public bool $showDeleteModal = false;

    public string $name = '';
    public string $academic_year = '';
    public string $start_date = '';
    public string $end_date = '';
    public bool $is_active = true;

    public ?int $editingTermId = null;
    public ?int $deletingTermId = null;
    public ?string $deletingTermName = null;

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'academic_year' => 'required|string|max:20',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_active' => 'boolean',
        ];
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
        $term = Term::findOrFail($id);

        $allowedFields = [
            'name' => 'required|string|max:255',
            'academic_year' => 'required|string|max:20',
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

        $term->update([$field => $value]);
        $this->success(ucfirst(str_replace('_', ' ', $field)) . ' updated successfully.');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function openEditModal(int $termId)
    {
        $term = Term::findOrFail($termId);

        $this->editingTermId = $term->id;
        $this->name = $term->name;
        $this->academic_year = $term->academic_year ?? '';
        $this->start_date = $term->start_date->format('Y-m-d');
        $this->end_date = $term->end_date->format('Y-m-d');
        $this->is_active = $term->is_active;

        $this->showEditModal = true;
    }

    public function openDeleteModal(int $termId)
    {
        $term = Term::findOrFail($termId);
        $this->deletingTermId = $term->id;
        $this->deletingTermName = $term->name;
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
        $this->reset(['name', 'academic_year', 'start_date', 'end_date', 'editingTermId', 'deletingTermId', 'deletingTermName']);
        $this->is_active = true;
        $this->resetErrorBag();
    }

    public function createTerm()
    {
        $this->validate();

        // Check if trying to activate a term that has already ended
        if ($this->is_active && \Carbon\Carbon::parse($this->end_date)->isPast()) {
            $this->error('Cannot create an active term that has already ended.');
            return;
        }

        // Check if trying to create an active term when one already exists
        if ($this->is_active && Term::where('is_active', true)->exists()) {
            $this->warning('Another term is currently active. Creating this term will deactivate it.');
        }

        Term::create([
            'name' => $this->name,
            'academic_year' => $this->academic_year,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'is_active' => $this->is_active,
        ]);

        $this->closeModals();
        $this->success('Term created successfully.');
    }

    public function updateTerm()
    {
        $this->validate();

        $term = Term::findOrFail($this->editingTermId);

        // Check if trying to activate a term that has already ended
        if ($this->is_active && !$term->is_active && \Carbon\Carbon::parse($this->end_date)->isPast()) {
            $this->error('Cannot activate a term that has already ended.');
            return;
        }

        // Check if trying to set as active when another term is already active
        if ($this->is_active && ! $term->is_active && Term::where('is_active', true)->exists()) {
            $this->warning('Another term was active and has been deactivated.');
        }

        $term->update([
            'name' => $this->name,
            'academic_year' => $this->academic_year,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'is_active' => $this->is_active,
        ]);

        $this->closeModals();
        $this->success('Term updated successfully.');
    }

    public function deleteTerm()
    {
        $term = Term::findOrFail($this->deletingTermId);

        if ($term->courseSections()->count() > 0) {
            $this->error('Cannot delete term with associated course sections.');
            $this->closeModals();

            return;
        }

        $term->delete();

        $this->closeModals();
        $this->success('Term deleted successfully.');
    }

    public function toggleActive(int $termId)
    {
        $term = Term::findOrFail($termId);

        if ($term->is_active) {
            // Deactivating the active term
            $term->update(['is_active' => false]);
            $this->info('Term deactivated. No active term is currently set.');
        } else {
            // Check if term has already ended
            if ($term->end_date->isPast()) {
                $this->error("Cannot activate a term that has already ended ({$term->end_date->format('M d, Y')}).");
                return;
            }

            // Warn if term hasn't started yet
            if ($term->start_date->isFuture()) {
                $this->info("Note: This term starts on {$term->start_date->format('M d, Y')}.");
            }

            // Activating this term will deactivate any other active term
            $term->setAsActive();
            $this->success('Term set as active. Previous active term has been deactivated.');
        }
    }

    public function setAsActive(int $termId)
    {
        $term = Term::findOrFail($termId);

        // Check if term has already ended
        if ($term->end_date->isPast()) {
            $this->error("Cannot activate a term that has already ended ({$term->end_date->format('M d, Y')}).");
            return;
        }

        // Warn if term hasn't started yet
        if ($term->start_date->isFuture()) {
            $this->info("Note: This term starts on {$term->start_date->format('M d, Y')}.");
        }

        $term->setAsActive();
        $this->success("{$term->name} is now the active term.");
    }

    #[Computed]
    public function stats(): array
    {
        $now = now()->toDateTimeString();

        // Combined query for all stats
        $stats = DB::selectOne("
            SELECT 
                COUNT(*) as total,
                (SELECT name FROM terms WHERE is_active = true AND deleted_at IS NULL LIMIT 1) as active_term,
                COUNT(*) FILTER (WHERE start_date > ?) as upcoming
            FROM terms
            WHERE deleted_at IS NULL
        ", [$now]);

        return [
            'total' => $stats->total ?? 0,
            'activeTerm' => $stats->active_term,
            'upcoming' => $stats->upcoming ?? 0,
        ];
    }

    public function render()
    {
        $query = Term::query()
            ->when($this->search, function ($q) {
                $q->where(function ($query) {
                    $query->where('name', 'ilike', "%{$this->search}%")
                        ->orWhere('academic_year', 'ilike', "%{$this->search}%");
                });
            })
            ->when($this->statusFilter === 'active', fn ($q) => $q->where('is_active', true))
            ->when($this->statusFilter === 'inactive', fn ($q) => $q->where('is_active', false))
            ->when($this->statusFilter === 'upcoming', fn ($q) => $q->where('start_date', '>', now()))
            ->withCount('courseSections')
            ->when($this->sortField === 'start_date', fn ($q) => $q->orderBy('start_date', $this->sortDirection))
            ->when($this->sortField === 'name', fn ($q) => $q->orderBy('name', $this->sortDirection))
            ->when($this->sortField === 'academic_year', fn ($q) => $q->orderBy('academic_year', $this->sortDirection))
            ->when($this->sortField === 'sections', fn ($q) => $q->orderBy('course_sections_count', $this->sortDirection))
            ->when($this->sortField === 'status', fn ($q) => $q->orderBy('is_active', $this->sortDirection));

        // Apply trashed filter
        $terms = $this->applyTrashedFilter($query)->paginate($this->perPage);

        return view('livewire.admin.terms.index', [
            'terms' => $terms,
        ]);
    }
}
