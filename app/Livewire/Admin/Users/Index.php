<?php

namespace App\Livewire\Admin\Users;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Livewire\Traits\WithSoftDeletes;
use App\Models\Department;
use App\Models\User;
use App\Rules\PasswordRules;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password as PasswordFacade;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
// use Livewire\Attributes\Lazy;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Masmerise\Toaster\Toastable;

#[Layout('components.layouts.app-sidebar', ['breadcrumbs' => [['label' => 'Administration'], ['label' => 'Users']]])]
#[Title('Users - Admin - RSS')]
// #[Lazy]
class Index extends Component
{
    use WithPagination;
    use Toastable;
    use WithSoftDeletes;

    protected string $modelClass = User::class;

    #[Url]
    public string $search = '';

    #[Url]
    public string $roleFilter = '';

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
            || $this->roleFilter !== '' 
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
        $this->reset(['search', 'roleFilter', 'statusFilter', 'showTrashed']);
        $this->sortField = 'name';
        $this->sortDirection = 'asc';
        $this->resetPage();
    }

    public bool $showCreateModal = false;
    public bool $showEditModal = false;
    public bool $showDeleteModal = false;

    public string $first_name = '';
    public string $middle_name = '';
    public string $last_name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $role = 'instructor';
    public string $status = 'active';
    public ?string $phone = '';
    public ?int $department_id = null;

    public ?int $editingUserId = null;
    public ?int $deletingUserId = null;
    public ?string $deletingUserName = null;

    protected function rules(): array
    {
        $rules = [
            'first_name' => 'required|string|max:50',
            'middle_name' => 'nullable|string|max:50',
            'last_name' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'role' => 'required|in:admin,instructor',
            'status' => 'required|in:active,inactive,suspended',
            'phone' => 'nullable|string|max:30',
            'department_id' => 'nullable|exists:departments,id',
        ];

        if (! $this->editingUserId) {
            $rules['email'] .= '|unique:users,email';
            $rules['password'] = PasswordRules::get(required: true);
        } else {
            $rules['email'] .= '|unique:users,email,'.$this->editingUserId;
            // Password is not editable - admins can only send reset links
        }

        return $rules;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedRoleFilter()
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
     * Check constraints when changing a user's role.
     * Returns error message if change is not allowed, null if OK.
     */
    protected function checkRoleChangeConstraints(User $user, string $newRole): ?string
    {
        // No constraint if role is not changing
        if ($user->role->value === $newRole) {
            return null;
        }

        // Prevent demoting the last admin
        if ($user->role === UserRole::Admin && $newRole !== 'admin') {
            $adminCount = User::where('role', UserRole::Admin)->count();
            if ($adminCount <= 1) {
                return 'Cannot change role: This is the only admin in the system.';
            }
        }

        // Warn about active bookings when changing instructor role
        if ($user->role === UserRole::Instructor && $newRole === 'admin') {
            $warnings = [];
            
            $activeBookingsCount = $user->bookings()
                ->where('end_time', '>=', now())
                ->count();
            
            if ($activeBookingsCount > 0) {
                $warnings[] = "{$activeBookingsCount} upcoming/active booking(s)";
            }

            $courseSectionsCount = $user->courseSections()->count();
            if ($courseSectionsCount > 0) {
                $warnings[] = "{$courseSectionsCount} assigned course section(s)";
            }

            if (!empty($warnings)) {
                $this->warning('Note: This user has ' . implode(' and ', $warnings) . '. Role changed successfully.');
            }
        }

        return null;
    }

    /**
     * Update a single field inline (click-to-edit)
     */
    public function updateField(int $id, string $field, mixed $value): void
    {
        $user = User::findOrFail($id);
        
        // Prevent editing own role/status to avoid locking yourself out
        if ($user->id === auth()->id() && in_array($field, ['role', 'status'])) {
            $this->error('You cannot change your own ' . $field . '.');
            return;
        }

        // Check role change constraints
        if ($field === 'role') {
            $constraintError = $this->checkRoleChangeConstraints($user, $value);
            if ($constraintError) {
                $this->error($constraintError);
                return;
            }
        }

        // Define allowed fields and their validation rules
        $allowedFields = [
            'first_name' => 'required|string|max:50',
            'middle_name' => 'nullable|string|max:50',
            'last_name' => 'required|string|max:50',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'phone' => 'nullable|string|max:30',
            'department_id' => 'nullable|exists:departments,id',
            'role' => 'required|in:admin,instructor',
            'status' => 'required|in:active,inactive,suspended',
        ];

        if (!array_key_exists($field, $allowedFields)) {
            $this->error('Invalid field.');
            return;
        }

        // Validate the single field
        $validator = validator(
            [$field => $value],
            [$field => $allowedFields[$field]]
        );

        if ($validator->fails()) {
            $this->error($validator->errors()->first($field));
            return;
        }

        // Handle empty strings for nullable fields
        if (in_array($field, ['middle_name', 'phone']) && $value === '') {
            $value = null;
        }
        
        // Handle department_id
        if ($field === 'department_id' && ($value === '' || $value === null)) {
            $value = null;
        }

        // Update the field
        if ($field === 'role') {
            $user->update([$field => UserRole::from($value)]);
        } elseif ($field === 'status') {
            $user->update([$field => UserStatus::from($value)]);
        } else {
            $user->update([$field => $value]);
        }
        
        $this->success(ucfirst(str_replace('_', ' ', $field)) . ' updated successfully.');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function openEditModal(int $userId)
    {
        $user = User::findOrFail($userId);

        $this->editingUserId = $user->id;
        $this->first_name = $user->first_name;
        $this->middle_name = $user->middle_name ?? '';
        $this->last_name = $user->last_name;
        $this->email = $user->email;
        $this->role = $user->role->value;
        $this->status = $user->status?->value ?? 'active';
        $this->phone = $user->phone ?? '';
        $this->department_id = $user->department_id;
        $this->password = '';
        $this->password_confirmation = '';

        $this->showEditModal = true;
    }

    public function openDeleteModal(int $userId)
    {
        $user = User::findOrFail($userId);
        $this->deletingUserId = $user->id;
        $this->deletingUserName = $user->full_name;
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
        $this->reset(['first_name', 'middle_name', 'last_name', 'email', 'password', 'password_confirmation', 'phone', 'department_id', 'editingUserId', 'deletingUserId', 'deletingUserName']);
        $this->role = 'instructor';
        $this->status = 'active';
        $this->resetErrorBag();
    }

    public function createUser()
    {
        $this->validate();

        User::create([
            'first_name' => $this->first_name,
            'middle_name' => $this->middle_name ?: null,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
            'status' => $this->status,
            'phone' => $this->phone ?: null,
            'department_id' => $this->department_id,
        ]);

        $this->closeModals();
        $this->success('User created successfully.');
    }

    public function updateUser()
    {
        $this->validate();

        $user = User::findOrFail($this->editingUserId);

        // Check role change constraints
        $constraintError = $this->checkRoleChangeConstraints($user, $this->role);
        if ($constraintError) {
            $this->error($constraintError);
            return;
        }

        $data = [
            'first_name' => $this->first_name,
            'middle_name' => $this->middle_name ?: null,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'role' => $this->role,
            'status' => $this->status,
            'phone' => $this->phone ?: null,
            'department_id' => $this->department_id,
        ];

        $user->update($data);

        $this->closeModals();
        $this->success('User updated successfully.');
    }

    public function deleteUser()
    {
        $user = User::findOrFail($this->deletingUserId);

        if ($user->id === auth()->id()) {
            $this->error('You cannot delete your own account.');
            $this->closeModals();

            return;
        }

        $user->delete();

        $this->closeModals();
        $this->success('User deleted successfully.');
    }

    /**
     * Send password reset link to user.
     */
    public function sendPasswordReset(int $userId): void
    {
        $user = User::findOrFail($userId);

        $status = PasswordFacade::sendResetLink(['email' => $user->email]);

        if ($status === PasswordFacade::RESET_LINK_SENT) {
            $this->success('Password reset link sent to ' . $user->email);
        } elseif ($status === PasswordFacade::RESET_THROTTLED) {
            $this->warning('Please wait before requesting another reset link.');
        } else {
            $this->error('Failed to send password reset link. Please ensure mail is configured.');
        }
    }

    /**
     * Cleanup before force deleting a user (delete avatar).
     */
    protected function beforeForceDelete($model): void
    {
        if ($model->avatar) {
            Storage::disk('public')->delete($model->avatar);
        }
    }

    #[Computed]
    public function stats(): array
    {
        // Combined query for all stats
        $stats = DB::selectOne("
            SELECT 
                COUNT(*) as total,
                COUNT(*) FILTER (WHERE role = 'admin') as admins,
                COUNT(*) FILTER (WHERE role = 'instructor') as instructors,
                COUNT(*) FILTER (WHERE status = 'active') as active
            FROM users
            WHERE deleted_at IS NULL
        ");

        return [
            'total' => $stats->total ?? 0,
            'admins' => $stats->admins ?? 0,
            'instructors' => $stats->instructors ?? 0,
            'active' => $stats->active ?? 0,
        ];
    }

    #[Computed]
    public function departments()
    {
        return Cache::remember('active_departments', 300, function () {
            return Department::where('is_active', true)
                ->orderBy('name')
                ->select(['id', 'name', 'code'])
                ->get();
        });
    }

    #[Computed]
    public function departmentOptions(): array
    {
        return $this->departments()->map(fn ($dept) => [
            'value' => $dept->id,
            'label' => $dept->name,
            'description' => $dept->code,
        ])->toArray();
    }

    public function render()
    {
        $query = User::query()
            ->with('department')
            ->when($this->search, function ($q) {
                $q->where(function ($query) {
                    $query->where('first_name', 'ilike', "%{$this->search}%")
                        ->orWhere('last_name', 'ilike', "%{$this->search}%")
                        ->orWhere('email', 'ilike', "%{$this->search}%")
                        ->orWhereHas('department', fn ($dq) => $dq->where('name', 'ilike', "%{$this->search}%"));
                });
            })
            ->when($this->roleFilter, fn ($q) => $q->where('role', $this->roleFilter))
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->withCount('bookings')
            ->when($this->sortField === 'name', fn ($q) => $q->orderBy('last_name', $this->sortDirection)->orderBy('first_name', $this->sortDirection))
            ->when($this->sortField === 'email', fn ($q) => $q->orderBy('email', $this->sortDirection))
            ->when($this->sortField === 'role', fn ($q) => $q->orderBy('role', $this->sortDirection))
            ->when($this->sortField === 'department', fn ($q) => $q->orderBy(
                Department::select('name')->whereColumn('departments.id', 'users.department_id'),
                $this->sortDirection
            ))
            ->when($this->sortField === 'status', fn ($q) => $q->orderBy('status', $this->sortDirection))
            ->when($this->sortField === 'bookings', fn ($q) => $q->orderBy('bookings_count', $this->sortDirection));

        // Apply trashed filter
        $users = $this->applyTrashedFilter($query)->paginate($this->perPage);

        return view('livewire.admin.users.index', [
            'users' => $users,
            'roles' => UserRole::cases(),
            'statuses' => UserStatus::cases(),
        ]);
    }
}
