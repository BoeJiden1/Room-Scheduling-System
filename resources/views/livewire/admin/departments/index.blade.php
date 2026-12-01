<div class="min-w-0">
    <!-- Page Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">Departments</h1>
            <p class="text-primary-600">Manage academic departments</p>
        </div>
        <button wire:click="openCreateModal" class="btn btn-primary btn-md">
            <x-heroicon-o-plus class="w-5 h-5" />
            Add Department
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <x-ui.stats-card title="Total Departments" :value="$this->stats()['total']" color="primary" size="compact">
            <x-slot:icon>
                <x-heroicon-o-building-office-2 class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Active" :value="$this->stats()['active']" color="success" size="compact">
            <x-slot:icon>
                <x-heroicon-o-check-circle class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Inactive" :value="$this->stats()['inactive']" color="warning" size="compact">
            <x-slot:icon>
                <x-heroicon-o-no-symbol class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="With Users" :value="$this->stats()['with_users']" color="info" size="compact">
            <x-slot:icon>
                <x-heroicon-o-user-group class="w-5 h-5" />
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
                            placeholder="Search departments by name, code, description..."
                            class="w-full"
                        />
                    </div>

                    <div class="flex gap-3">
                        <select wire:model.live="statusFilter" class="input input-md select w-full lg:w-40">
                            <option value="">All Statuses</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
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

    <!-- Departments Table -->
    <x-ui.card class="overflow-hidden">
        @if($departments->isEmpty())
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <x-heroicon-o-building-office-2 class="w-8 h-8 text-primary-400" />
                </div>
                <h3 class="text-lg font-semibold text-primary-900 mb-1">No departments found</h3>
                <p class="text-primary-500">Try adjusting your search or create a new department</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table min-w-[700px]">
                    <thead>
                        <tr>
                            <x-ui.table-header class="w-[60px]">No.</x-ui.table-header>
                            <x-ui.table-header sortable field="name" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('name')">
                                Name
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="code" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('code')">
                                Code
                            </x-ui.table-header>
                            <x-ui.table-header>Description</x-ui.table-header>
                            <x-ui.table-header class="text-center">Users</x-ui.table-header>
                            <x-ui.table-header class="text-center">Courses</x-ui.table-header>
                            <x-ui.table-header class="text-center">Status</x-ui.table-header>
                            <x-ui.table-header>Actions</x-ui.table-header>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($departments as $department)
                            <tr class="hover:bg-primary-50">
                                <td class="text-center text-primary-500 text-sm">{{ $departments->firstItem() + $loop->index }}</td>
                                <td>
                                    <x-ui.editable-cell 
                                        :value="$department->name"
                                        field="name"
                                        :id="$department->id"
                                        wire:change="updateField"
                                        class="font-medium text-primary-900"
                                        :editable="!$showTrashed"
                                    />
                                <td>
                                    <x-ui.editable-cell 
                                        :value="$department->code"
                                        field="code"
                                        :id="$department->id"
                                        wire:change="updateField"
                                        :editable="!$showTrashed"
                                    >
                                        <x-ui.badge variant="secondary">{{ $department->code }}</x-ui.badge>
                                    </x-ui.editable-cell>
                                </td>
                                <td>
                                    <x-ui.editable-cell 
                                        :value="$department->description ?? ''"
                                        field="description"
                                        :id="$department->id"
                                        wire:change="updateField"
                                        placeholder="—"
                                        class="text-primary-600 text-sm"
                                        :editable="!$showTrashed"
                                    />
                                </td>
                                <td class="text-center">
                                    <span class="text-primary-900 font-medium">{{ $department->users_count }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="text-primary-900 font-medium">{{ $department->courses_count }}</span>
                                </td>
                                <td class="text-center">
                                    @if($showTrashed)
                                        <x-ui.badge variant="danger">Deleted</x-ui.badge>
                                    @elseif($department->is_active)
                                        <x-ui.tooltip text="Click to deactivate">
                                            <button 
                                                wire:click="toggleActive({{ $department->id }})"
                                                class="cursor-pointer"
                                            >
                                                <x-ui.badge variant="success">
                                                    <x-heroicon-o-check-circle class="w-3 h-3 mr-1" />
                                                    Active
                                                </x-ui.badge>
                                            </button>
                                        </x-ui.tooltip>
                                    @else
                                        <x-ui.tooltip text="Click to activate">
                                            <button 
                                                wire:click="toggleActive({{ $department->id }})"
                                                class="cursor-pointer"
                                            >
                                                <x-ui.badge variant="secondary">
                                                    Inactive
                                                </x-ui.badge>
                                            </button>
                                        </x-ui.tooltip>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        @if($showTrashed)
                                            {{-- Trashed view actions --}}
                                            <x-ui.tooltip text="Restore department">
                                                <button 
                                                    wire:click="openRestoreModal({{ $department->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon text-success-600 hover:bg-success-50"
                                                >
                                                    <x-heroicon-o-arrow-uturn-left class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                            <x-ui.tooltip text="Delete permanently">
                                                <button 
                                                    wire:click="openForceDeleteModal({{ $department->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon text-red-600 hover:bg-red-50"
                                                >
                                                    <x-heroicon-o-exclamation-triangle class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                        @else
                                            {{-- Normal view actions --}}
                                            <x-ui.tooltip text="Edit department">
                                                <button 
                                                    wire:click="openEditModal({{ $department->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon"
                                                >
                                                    <x-heroicon-o-pencil-square class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                            <x-ui.tooltip text="Delete department">
                                                <button 
                                                    wire:click="openDeleteModal({{ $department->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon text-red-600 hover:bg-red-50"
                                                >
                                                    <x-heroicon-o-trash class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-ui.table-footer :paginator="$departments" :perPage="$perPage" />
        @endif
    </x-ui.card>

    <!-- Create Department Modal -->
    <x-ui.form-modal :show="$showCreateModal" title="Add New Department" size="lg" formAction="createDepartment">
        <x-slot:body>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <x-ui.form-group label="Department Name" for="name" :error="$errors->first('name')" required>
                            <x-ui.input wire:model="name" id="name" placeholder="e.g. Computer Science" :error="$errors->has('name')" />
                        </x-ui.form-group>

                        <x-ui.form-group label="Code" for="code" :error="$errors->first('code')" required>
                            <x-ui.input wire:model="code" id="code" placeholder="e.g. CS" class="uppercase" :error="$errors->has('code')" />
                        </x-ui.form-group>
                    </div>

                    <x-ui.form-group label="Description" for="description" :error="$errors->first('description')">
                        <x-ui.textarea wire:model="description" id="description" placeholder="Brief description of the department..." rows="3" :error="$errors->has('description')" />
                    </x-ui.form-group>

                    <x-ui.form-group label="Status" for="is_active">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" wire:model="is_active" class="checkbox checkbox-primary" />
                            <span class="text-sm text-primary-700">Active</span>
                        </label>
                    </x-ui.form-group>
                </div>
            </x-slot:body>

            <x-slot:footer>
                <button type="button" wire:click="closeModals" class="btn btn-outline btn-md">Cancel</button>
                <button type="submit" class="btn btn-primary btn-md" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="createDepartment">Create Department</span>
                    <span wire:loading wire:target="createDepartment">
                        <span class="spinner spinner-sm"></span>
                        Creating...
                    </span>
                </button>
            </x-slot:footer>
    </x-ui.form-modal>

    <!-- Edit Department Modal -->
    <x-ui.form-modal :show="$showEditModal" title="Edit Department" size="lg" formAction="updateDepartment">
        <x-slot:body>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <x-ui.form-group label="Department Name" for="edit_name" :error="$errors->first('name')" required>
                            <x-ui.input wire:model="name" id="edit_name" placeholder="e.g. Computer Science" :error="$errors->has('name')" />
                        </x-ui.form-group>

                        <x-ui.form-group label="Code" for="edit_code" :error="$errors->first('code')" required>
                            <x-ui.input wire:model="code" id="edit_code" placeholder="e.g. CS" class="uppercase" :error="$errors->has('code')" />
                        </x-ui.form-group>
                    </div>

                    <x-ui.form-group label="Description" for="edit_description" :error="$errors->first('description')">
                        <x-ui.textarea wire:model="description" id="edit_description" placeholder="Brief description of the department..." rows="3" :error="$errors->has('description')" />
                    </x-ui.form-group>

                    <x-ui.form-group label="Status" for="edit_is_active">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" wire:model="is_active" class="checkbox checkbox-primary" />
                            <span class="text-sm text-primary-700">Active</span>
                        </label>
                    </x-ui.form-group>
                </div>
            </x-slot:body>

            <x-slot:footer>
                <button type="button" wire:click="closeModals" class="btn btn-outline btn-md">Cancel</button>
                <button type="submit" class="btn btn-primary btn-md" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="updateDepartment">Save Changes</span>
                    <span wire:loading wire:target="updateDepartment">
                        <span class="spinner spinner-sm"></span>
                        Saving...
                    </span>
                </button>
            </x-slot:footer>
    </x-ui.form-modal>

    <!-- Delete Confirmation Modal -->
    <x-ui.confirm-modal 
        :show="$showDeleteModal"
        title="Delete Department"
        :name="$deletingDepartmentName"
        message="The department will be moved to trash and can be restored later."
        confirmText="Move to Trash"
        confirmAction="deleteDepartment"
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
        modelLabel="Department"
    />
</div>
