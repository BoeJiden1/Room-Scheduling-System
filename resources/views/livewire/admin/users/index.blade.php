<div class="min-w-0">
    <!-- Page Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">Users</h1>
            <p class="text-primary-600">Manage system users and their roles</p>
        </div>
        <button wire:click="openCreateModal" class="btn btn-primary btn-md">
            <x-heroicon-o-plus class="w-5 h-5" />
            Add User
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <x-ui.stats-card title="Total Users" :value="$this->stats()['total']" color="primary" size="compact">
            <x-slot:icon>
                <x-heroicon-o-user-group class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Admins" :value="$this->stats()['admins']" color="purple" size="compact">
            <x-slot:icon>
                <x-heroicon-o-shield-check class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Instructors" :value="$this->stats()['instructors']" color="info" size="compact">
            <x-slot:icon>
                <x-heroicon-o-academic-cap class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Active" :value="$this->stats()['active']" color="success" size="compact">
            <x-slot:icon>
                <x-heroicon-o-check-circle class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>
    </div>

    <!-- Filters -->
    <x-ui.card class="mb-6">
        <x-ui.card-body>
            <div class="flex flex-col gap-4">
                <div class="flex flex-col lg:flex-row lg:items-center gap-4">
                    <div class="flex-1">
                        <x-form.search-input 
                            wire:model.live.debounce.300ms="search"
                            placeholder="Search users by name, email, department..."
                            class="w-full"
                        />
                    </div>

                    <div class="grid grid-cols-2 gap-3 lg:flex lg:gap-3">
                        <select wire:model.live="roleFilter" class="input input-md select w-full lg:w-40">
                            <option value="">All Roles</option>
                            @foreach($roles as $r)
                                <option value="{{ $r->value }}">{{ $r->label() }}</option>
                            @endforeach
                        </select>

                        <select wire:model.live="statusFilter" class="input input-md select w-full lg:w-40">
                            <option value="">All Statuses</option>
                            @foreach(\App\Enums\UserStatus::cases() as $statusOption)
                                <option value="{{ $statusOption->value }}">{{ $statusOption->label() }}</option>
                            @endforeach
                        </select>

                        {{-- Desktop: Icon only --}}
                        <div class="hidden sm:flex items-center gap-2">
                            <x-ui.trashed-toggle :showTrashed="$showTrashed" />
                            <x-ui.clear-filters-button 
                                wire:click="clearFilters" 
                                :show="$this->hasActiveFilters()" 
                            />
                        </div>
                    </div>
                </div>

                {{-- Mobile: Full buttons --}}
                <div class="flex items-center gap-2 sm:hidden">
                    <x-ui.trashed-toggle-mobile :showTrashed="$showTrashed" />
                    <x-ui.clear-filters-button-mobile 
                        wire:click="clearFilters" 
                        :show="$this->hasActiveFilters()" 
                    />
                </div>
            </div>
        </x-ui.card-body>
    </x-ui.card>

    <!-- Users Table -->
    <x-ui.card class="overflow-hidden">
        @if($users->isEmpty())
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <x-heroicon-o-user-group class="w-8 h-8 text-primary-400" />
                </div>
                <h3 class="text-lg font-semibold text-primary-900 mb-1">No users found</h3>
                <p class="text-primary-500">Try adjusting your search or filters</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table min-w-[800px]">
                    <thead>
                        <tr>
                            <x-ui.table-header class="w-[60px]">No.</x-ui.table-header>
                            <x-ui.table-header sortable field="name" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('name')">
                                User
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="email" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('email')">
                                Email
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="role" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('role')">
                                Role
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="department" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('department')">
                                Department
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="status" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('status')">
                                Status
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="bookings" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('bookings')">
                                Bookings
                            </x-ui.table-header>
                            <x-ui.table-header>Actions</x-ui.table-header>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr class="hover:bg-primary-50">
                                <td class="text-center text-primary-500 text-sm">{{ $users->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <x-ui.avatar 
                                            :src="$user->avatar_url" 
                                            :initials="$user->initials" 
                                            size="md"
                                            :alt="$user->full_name"
                                        />
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-1">
                                                <x-ui.editable-cell 
                                                    :value="$user->first_name"
                                                    field="first_name"
                                                    :id="$user->id"
                                                    wire:change="updateField"
                                                    class="font-medium text-primary-900"
                                                />
                                                <x-ui.editable-cell 
                                                    :value="$user->last_name"
                                                    field="last_name"
                                                    :id="$user->id"
                                                    wire:change="updateField"
                                                    class="font-medium text-primary-900"
                                                />
                                            </div>
                                            <x-ui.editable-cell 
                                                :value="$user->phone"
                                                field="phone"
                                                :id="$user->id"
                                                wire:change="updateField"
                                                placeholder="Add phone"
                                                class="text-xs text-primary-500"
                                            />
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <x-ui.editable-cell 
                                        :value="$user->email"
                                        field="email"
                                        :id="$user->id"
                                        type="email"
                                        wire:change="updateField"
                                        class="text-sm text-primary-900"
                                    />
                                </td>
                                <td>
                                    @if($user->id === auth()->id())
                                        <x-user.role-badge :role="$user->role" />
                                    @else
                                        <x-ui.editable-cell 
                                            :value="$user->role->value"
                                            field="role"
                                            :id="$user->id"
                                            type="select"
                                            :options="['admin' => 'Admin', 'instructor' => 'Instructor']"
                                            wire:change="updateField"
                                        >
                                            <x-user.role-badge :role="$user->role" />
                                        </x-ui.editable-cell>
                                    @endif
                                </td>
                                <td>
                                    <x-ui.editable-cell 
                                        :value="$user->department_id"
                                        field="department_id"
                                        :id="$user->id"
                                        type="select"
                                        :options="$this->departments()->pluck('name', 'id')->toArray()"
                                        wire:change="updateField"
                                        placeholder="Select department"
                                    >
                                        <span class="text-sm text-primary-600">{{ $user->department?->name ?? '—' }}</span>
                                    </x-ui.editable-cell>
                                </td>
                                <td>
                                    @if($user->id === auth()->id())
                                        <x-ui.badge variant="{{ $user->status->color() }}">
                                            {{ $user->status->label() }}
                                        </x-ui.badge>
                                    @else
                                        <x-ui.editable-cell 
                                            :value="$user->status->value"
                                            field="status"
                                            :id="$user->id"
                                            type="select"
                                            :options="collect(\App\Enums\UserStatus::cases())->mapWithKeys(fn($s) => [$s->value => $s->label()])->toArray()"
                                            wire:change="updateField"
                                        >
                                            <x-ui.badge variant="{{ $user->status->color() }}">
                                                {{ $user->status->label() }}
                                            </x-ui.badge>
                                        </x-ui.editable-cell>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-sm text-primary-600">{{ $user->bookings_count }}</span>
                                </td>
                                <td>
                                    <div class="flex items-center gap-1">
                                        @if($showTrashed)
                                            {{-- Trashed view actions --}}
                                            <x-ui.tooltip text="Restore user">
                                                <button 
                                                    wire:click="openRestoreModal({{ $user->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon text-success-600 hover:bg-success-50"
                                                >
                                                    <x-heroicon-o-arrow-uturn-left class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                            <x-ui.tooltip text="Delete permanently">
                                                <button 
                                                    wire:click="openForceDeleteModal({{ $user->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon text-red-600 hover:bg-red-50"
                                                >
                                                    <x-heroicon-o-exclamation-triangle class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                        @else
                                            {{-- Normal view actions --}}
                                            <x-ui.tooltip text="Edit user">
                                                <button 
                                                    wire:click="openEditModal({{ $user->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon"
                                                >
                                                    <x-heroicon-o-pencil-square class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                            @if($user->id !== auth()->id())
                                                <x-ui.tooltip text="Delete user">
                                                    <button 
                                                        wire:click="openDeleteModal({{ $user->id }})"
                                                        class="btn btn-ghost btn-sm btn-icon text-red-600 hover:bg-red-50"
                                                    >
                                                        <x-heroicon-o-trash class="w-4 h-4" />
                                                    </button>
                                                </x-ui.tooltip>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-ui.table-footer :paginator="$users" :perPage="$perPage" />
        @endif
    </x-ui.card>


    <!-- Create User Modal -->
    <x-ui.form-modal :show="$showCreateModal" title="Add New User" size="lg" formAction="createUser">
        <x-slot:body>
                <div class="space-y-4">
                    <div class="grid grid-cols-3 gap-4">
                        <x-ui.form-group label="First Name" for="first_name" required :error="$errors->first('first_name')">
                            <x-ui.input wire:model="first_name" id="first_name" :error="$errors->has('first_name')" />
                        </x-ui.form-group>

                        <x-ui.form-group label="Middle Name" for="middle_name" :error="$errors->first('middle_name')">
                            <x-ui.input wire:model="middle_name" id="middle_name" :error="$errors->has('middle_name')" />
                        </x-ui.form-group>

                        <x-ui.form-group label="Last Name" for="last_name" required :error="$errors->first('last_name')">
                            <x-ui.input wire:model="last_name" id="last_name" :error="$errors->has('last_name')" />
                        </x-ui.form-group>
                    </div>

                    <x-ui.form-group label="Email Address" for="email" required :error="$errors->first('email')">
                        <x-ui.input type="email" wire:model="email" id="email" :error="$errors->has('email')" />
                    </x-ui.form-group>

                    <div class="grid grid-cols-2 gap-4">
                        <x-ui.form-group label="Password" for="password" required :error="$errors->first('password')">
                            <x-ui.password-input wire:model="password" id="password" :error="$errors->has('password')" />
                        </x-ui.form-group>

                        <x-ui.form-group label="Confirm Password" for="password_confirmation" required>
                            <x-ui.password-input wire:model="password_confirmation" id="password_confirmation" />
                        </x-ui.form-group>
                    </div>

                    <!-- Password Requirements -->
                    <div class="text-xs text-primary-500 -mt-2">
                        <span class="font-medium">Requirements:</span>
                        {{ implode(', ', array_column(\App\Rules\PasswordRules::requirementsList(), 'label')) }}
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <x-ui.form-group label="Role" for="role" required :error="$errors->first('role')">
                            <select wire:model="role" id="role" class="input input-md select w-full">
                                <option value="instructor">Instructor</option>
                                <option value="admin">Admin</option>
                            </select>
                        </x-ui.form-group>

                        <x-ui.form-group label="Status" for="status" required :error="$errors->first('status')">
                            <select wire:model="status" id="status" class="input input-md select w-full">
                                @foreach(\App\Enums\UserStatus::cases() as $statusOption)
                                    <option value="{{ $statusOption->value }}">{{ $statusOption->label() }}</option>
                                @endforeach
                            </select>
                        </x-ui.form-group>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <x-ui.form-group label="Phone" for="phone" :error="$errors->first('phone')">
                            <x-ui.input type="tel" wire:model="phone" id="phone" placeholder="(123) 456-7890" :error="$errors->has('phone')" />
                        </x-ui.form-group>

                        <x-ui.form-group label="Department" for="department_id" :error="$errors->first('department_id')">
                            <x-ui.searchable-select
                                wire:model="department_id"
                                :options="$this->departmentOptions()"
                                placeholder="Select Department"
                                searchPlaceholder="Search departments..."
                            />
                        </x-ui.form-group>
                    </div>
                </div>
            </x-slot:body>

            <x-slot:footer>
                <button type="button" wire:click="closeModals" class="btn btn-outline btn-md">Cancel</button>
                <button type="submit" class="btn btn-primary btn-md" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="createUser">Create User</span>
                    <span wire:loading wire:target="createUser">
                        <span class="spinner spinner-sm"></span>
                        Creating...
                    </span>
                </button>
            </x-slot:footer>
    </x-ui.form-modal>

    <!-- Edit User Modal -->
    <x-ui.form-modal :show="$showEditModal" title="Edit User" size="lg" formAction="updateUser">
        <x-slot:body>
                <div class="space-y-4">
                    <div class="grid grid-cols-3 gap-4">
                        <x-ui.form-group label="First Name" for="edit_first_name" required :error="$errors->first('first_name')">
                            <x-ui.input wire:model="first_name" id="edit_first_name" :error="$errors->has('first_name')" />
                        </x-ui.form-group>

                        <x-ui.form-group label="Middle Name" for="edit_middle_name" :error="$errors->first('middle_name')">
                            <x-ui.input wire:model="middle_name" id="edit_middle_name" :error="$errors->has('middle_name')" />
                        </x-ui.form-group>

                        <x-ui.form-group label="Last Name" for="edit_last_name" required :error="$errors->first('last_name')">
                            <x-ui.input wire:model="last_name" id="edit_last_name" :error="$errors->has('last_name')" />
                        </x-ui.form-group>
                    </div>

                    <x-ui.form-group label="Email Address" for="edit_email" required :error="$errors->first('email')">
                        <x-ui.input type="email" wire:model="email" id="edit_email" :error="$errors->has('email')" />
                    </x-ui.form-group>

                    <!-- Password Reset Section -->
                    <div class="flex items-center justify-between p-3 bg-primary-50 rounded-lg border border-primary-200">
                        <div>
                            <p class="text-sm font-medium text-primary-700">Password</p>
                            <p class="text-xs text-primary-500">Send a reset link to the user's email</p>
                        </div>
                        <button 
                            type="button" 
                            wire:click="sendPasswordReset({{ $editingUserId }})"
                            wire:loading.attr="disabled"
                            wire:target="sendPasswordReset"
                            class="btn btn-sm btn-outline"
                        >
                            <span wire:loading.remove wire:target="sendPasswordReset">Send Reset Link</span>
                            <span wire:loading wire:target="sendPasswordReset">Sending...</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <x-ui.form-group label="Role" for="edit_role" required :error="$errors->first('role')">
                            <select wire:model="role" id="edit_role" class="input input-md select w-full">
                                <option value="instructor">Instructor</option>
                                <option value="admin">Admin</option>
                            </select>
                        </x-ui.form-group>

                        <x-ui.form-group label="Status" for="edit_status" required :error="$errors->first('status')">
                            <select wire:model="status" id="edit_status" class="input input-md select w-full">
                                @foreach(\App\Enums\UserStatus::cases() as $statusOption)
                                    <option value="{{ $statusOption->value }}">{{ $statusOption->label() }}</option>
                                @endforeach
                            </select>
                        </x-ui.form-group>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <x-ui.form-group label="Phone" for="edit_phone" :error="$errors->first('phone')">
                            <x-ui.input type="tel" wire:model="phone" id="edit_phone" placeholder="(123) 456-7890" :error="$errors->has('phone')" />
                        </x-ui.form-group>

                        <x-ui.form-group label="Department" for="edit_department_id" :error="$errors->first('department_id')">
                            <x-ui.searchable-select
                                wire:model="department_id"
                                :options="$this->departmentOptions()"
                                placeholder="Select Department"
                                searchPlaceholder="Search departments..."
                            />
                        </x-ui.form-group>
                    </div>
                </div>
            </x-slot:body>

            <x-slot:footer>
                <button type="button" wire:click="closeModals" class="btn btn-outline btn-md">Cancel</button>
                <button type="submit" class="btn btn-primary btn-md" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="updateUser">Save Changes</span>
                    <span wire:loading wire:target="updateUser">
                        <span class="spinner spinner-sm"></span>
                        Saving...
                    </span>
                </button>
            </x-slot:footer>
    </x-ui.form-modal>

    <!-- Delete Confirmation Modal -->
    <x-ui.confirm-modal 
        :show="$showDeleteModal"
        title="Delete User"
        :name="$deletingUserName"
        message="The user will be moved to trash and can be restored later."
        confirmText="Move to Trash"
        confirmAction="deleteUser"
        closeAction="closeModals"
        variant="warning"
    />

    <!-- Restore / Force Delete Modals -->
    <x-ui.soft-delete-modals 
        :showRestoreModal="$showRestoreModal"
        :showForceDeleteModal="$showForceDeleteModal"
        :restoringName="$restoringName"
        :forceDeleteName="$forceDeleteName"
        :canForceDelete="$canForceDelete"
        :forceDeleteBlockMessage="$forceDeleteBlockMessage"
        modelLabel="User"
    />
</div>
