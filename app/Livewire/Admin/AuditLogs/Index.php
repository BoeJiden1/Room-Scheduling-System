<?php

namespace App\Livewire\Admin\AuditLogs;

use App\Models\AuditLog;
use App\Models\User;
use Livewire\Attributes\Layout;
// use Livewire\Attributes\Lazy;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app-sidebar', ['breadcrumbs' => [['label' => 'System'], ['label' => 'Audit Logs']]])]
#[Title('Audit Logs - Admin - RSS')]
// #[Lazy]
class Index extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $actionFilter = '';

    #[Url]
    public string $tableFilter = '';

    #[Url]
    public string $userFilter = '';

    #[Url]
    public string $dateFrom = '';

    #[Url]
    public string $dateTo = '';

    #[Url]
    public int $perPage = 10;

    #[Url]
    public string $sortField = 'created_at';

    #[Url]
    public string $sortDirection = 'desc';

    public bool $showDetailModal = false;
    public ?array $selectedLog = null;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedActionFilter()
    {
        $this->resetPage();
    }

    public function updatedTableFilter()
    {
        $this->resetPage();
    }

    public function updatedUserFilter()
    {
        $this->resetPage();
    }

    public function updatedDateFrom()
    {
        $this->resetPage();
    }

    public function updatedDateTo()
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

    public function viewDetails(int $logId)
    {
        $log = AuditLog::with('user')->findOrFail($logId);
        $this->selectedLog = [
            'id' => $log->id,
            'user' => $log->user?->full_name ?? 'System',
            'action' => $log->action,
            'table_name' => $log->table_name,
            'record_id' => $log->record_id,
            'old_value' => $log->old_value,
            'new_value' => $log->new_value,
            'created_at' => $log->created_at->format('M j, Y g:i:s A'),
        ];
        $this->showDetailModal = true;
    }

    public function closeModal()
    {
        $this->showDetailModal = false;
        $this->selectedLog = null;
    }

    public function getHasActiveFiltersProperty(): bool
    {
        return $this->search !== '' 
            || $this->actionFilter !== '' 
            || $this->tableFilter !== '' 
            || $this->userFilter !== ''
            || $this->dateFrom !== ''
            || $this->dateTo !== ''
            || $this->sortField !== 'created_at'
            || $this->sortDirection !== 'desc';
    }

    public function getIsSortDefaultProperty(): bool
    {
        return $this->sortField === 'created_at' && $this->sortDirection === 'desc';
    }

    public function clearFilters()
    {
        $this->reset(['search', 'actionFilter', 'tableFilter', 'userFilter', 'dateFrom', 'dateTo']);
        $this->sortField = 'created_at';
        $this->sortDirection = 'desc';
        $this->resetPage();
    }

    public function render()
    {
        $logs = AuditLog::query()
            ->with('user')
            ->when($this->search, function ($q) {
                $q->where(function ($query) {
                    $query->whereHas('user', fn ($u) => $u->where('first_name', 'ilike', "%{$this->search}%")
                            ->orWhere('last_name', 'ilike', "%{$this->search}%")
                            ->orWhere('email', 'ilike', "%{$this->search}%"))
                        ->orWhere('table_name', 'ilike', "%{$this->search}%")
                        ->orWhere('action', 'ilike', "%{$this->search}%");
                });
            })
            ->when($this->actionFilter, fn ($q) => $q->where('action', $this->actionFilter))
            ->when($this->tableFilter, fn ($q) => $q->where('table_name', $this->tableFilter))
            ->when($this->userFilter, fn ($q) => $q->where('user_id', $this->userFilter))
            ->when($this->dateFrom, fn ($q) => $q->whereDate('created_at', '>=', $this->dateFrom))
            ->when($this->dateTo, fn ($q) => $q->whereDate('created_at', '<=', $this->dateTo))
            ->when($this->sortField === 'created_at', fn ($q) => $q->orderBy('created_at', $this->sortDirection))
            ->when($this->sortField === 'user', fn ($q) => $q->orderBy(User::select('last_name')->whereColumn('users.id', 'audit_logs.user_id'), $this->sortDirection))
            ->when($this->sortField === 'action', fn ($q) => $q->orderBy('action', $this->sortDirection))
            ->when($this->sortField === 'table', fn ($q) => $q->orderBy('table_name', $this->sortDirection))
            ->when($this->sortField === 'record_id', fn ($q) => $q->orderBy('record_id', $this->sortDirection))
            ->paginate($this->perPage);

        $stats = [
            'total' => AuditLog::count(),
            'today' => AuditLog::whereDate('created_at', today())->count(),
            'this_week' => AuditLog::where('created_at', '>=', now()->startOfWeek())->count(),
            'inserts' => AuditLog::where('action', 'INSERT')->count(),
            'updates' => AuditLog::where('action', 'UPDATE')->count(),
            'deletes' => AuditLog::where('action', 'DELETE')->count(),
        ];

        $actions = AuditLog::distinct('action')->pluck('action')->filter();
        $tables = AuditLog::distinct('table_name')->pluck('table_name')->filter();
        $users = User::whereIn('id', AuditLog::distinct('user_id')->pluck('user_id'))->orderBy('first_name')->orderBy('last_name')->get();

        // Format users for searchable-select
        $userFilterOptions = collect([['value' => '', 'label' => 'All Users']])
            ->concat($users->map(fn ($user) => [
                'value' => $user->id,
                'label' => $user->full_name,
            ]))
            ->toArray();

        return view('livewire.admin.audit-logs.index', [
            'logs' => $logs,
            'stats' => $stats,
            'actions' => $actions,
            'tables' => $tables,
            'users' => $users,
            'userFilterOptions' => $userFilterOptions,
        ]);
    }
}
