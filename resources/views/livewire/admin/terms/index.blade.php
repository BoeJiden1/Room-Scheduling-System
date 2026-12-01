<div class="min-w-0">
    <!-- Page Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">Terms</h1>
            <p class="text-primary-600">Manage academic terms and semesters</p>
        </div>
        <button wire:click="openCreateModal" class="btn btn-primary btn-md">
            <x-heroicon-o-plus class="w-5 h-5" />
            Add Term
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-ui.stats-card title="Total Terms" :value="$this->stats()['total']" color="primary" size="compact">
            <x-slot:icon>
                <x-heroicon-o-calendar class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Active Term" :value="$this->stats()['activeTerm'] ?? 'None'" color="success" size="compact">
            <x-slot:icon>
                <x-heroicon-o-check-circle class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Upcoming" :value="$this->stats()['upcoming']" color="purple" size="compact">
            <x-slot:icon>
                <x-heroicon-o-bolt class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>
    </div>

    <!-- Filters -->
    <x-ui.card class="mb-6">
        <x-ui.card-body>
            <div class="flex flex-col gap-4">
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1">
                        <x-form.search-input 
                            wire:model.live.debounce.300ms="search"
                            placeholder="Search terms..."
                            class="w-full"
                        />
                    </div>
                    <div class="shrink-0">
                        <x-ui.select 
                            wire:model.live="statusFilter"
                            :options="[
                                '' => 'All Status',
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                                'upcoming' => 'Upcoming',
                            ]"
                        />
                    </div>

                    {{-- Desktop: Icon only --}}
                    <div class="hidden sm:flex items-center gap-2">
                        <x-ui.trashed-toggle :showTrashed="$showTrashed" />
                        <x-ui.clear-filters-button 
                            wire:click="clearFilters" 
                            :show="$this->hasActiveFilters()" 
                        />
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

    <!-- Terms Table -->
    <x-ui.card class="overflow-hidden">
        @if($terms->isEmpty())
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <x-heroicon-o-calendar class="w-8 h-8 text-primary-400" />
                </div>
                <h3 class="text-lg font-semibold text-primary-900 mb-1">No terms found</h3>
                <p class="text-primary-500">Try adjusting your search or create a new term</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table min-w-[700px]">
                    <thead>
                        <tr>
                            <x-ui.table-header class="w-[60px]">No.</x-ui.table-header>
                            <x-ui.table-header sortable field="name" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('name')" class="min-w-[200px]">
                                Term
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="academic_year" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('academic_year')" class="min-w-[130px]">
                                Academic Year
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="start_date" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('start_date')" class="min-w-[150px]">
                                Duration
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="sections" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('sections')" class="w-[100px]">
                                Sections
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="status" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('status')" class="w-[100px]">
                                Status
                            </x-ui.table-header>
                            <x-ui.table-header class="w-[100px]">Actions</x-ui.table-header>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($terms as $term)
                            <tr class="hover:bg-primary-50 {{ $term->is_active ? 'bg-primary-50/50' : '' }}">
                                <td class="text-center text-primary-500 text-sm">{{ $terms->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 {{ $term->is_active ? 'bg-primary-200' : 'bg-primary-100' }} rounded-lg flex items-center justify-center flex-shrink-0">
                                            <x-heroicon-o-academic-cap class="w-5 h-5 {{ $term->is_active ? 'text-primary-700' : 'text-primary-600' }}" />
                                        </div>
                                        <div>
                                            <x-ui.editable-cell 
                                                :value="$term->name"
                                                field="name"
                                                :id="$term->id"
                                                wire:change="updateField"
                                                class="font-medium text-primary-900"
                                            />
                                            @if($term->is_active)
                                                <span class="text-xs font-medium" style="color: var(--color-success-dark);">Active Term</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <x-ui.editable-cell 
                                        :value="$term->academic_year"
                                        field="academic_year"
                                        :id="$term->id"
                                        wire:change="updateField"
                                        placeholder="—"
                                        class="text-primary-900"
                                    />
                                </td>
                                <td>
                                    <div>
                                        <p class="text-sm text-primary-900">{{ $term->start_date->format('M j, Y') }}</p>
                                        <p class="text-xs text-primary-500">to {{ $term->end_date->format('M j, Y') }}</p>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-primary-900 font-medium">{{ $term->course_sections_count }}</span>
                                </td>
                                <td>
                                    @if($term->is_active)
                                        <x-ui.tooltip text="Click to deactivate">
                                            <button 
                                                wire:click="toggleActive({{ $term->id }})"
                                                class="cursor-pointer"
                                            >
                                                <x-ui.badge variant="success">
                                                    <x-heroicon-o-check-circle class="w-3 h-3 mr-1" />
                                                    Active
                                                </x-ui.badge>
                                            </button>
                                        </x-ui.tooltip>
                                    @else
                                        <x-ui.tooltip text="Click to set as active term">
                                            <button 
                                                wire:click="toggleActive({{ $term->id }})"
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
                                            <x-ui.tooltip text="Restore term">
                                                <button 
                                                    wire:click="openRestoreModal({{ $term->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon text-success-600 hover:bg-success-50"
                                                >
                                                    <x-heroicon-o-arrow-uturn-left class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                            <x-ui.tooltip text="Delete permanently">
                                                <button 
                                                    wire:click="openForceDeleteModal({{ $term->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon text-red-600 hover:bg-red-50"
                                                >
                                                    <x-heroicon-o-exclamation-triangle class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                        @else
                                            {{-- Normal view actions --}}
                                            <x-ui.tooltip text="Edit term">
                                                <button 
                                                    wire:click="openEditModal({{ $term->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon"
                                                >
                                                    <x-heroicon-o-pencil-square class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                            <x-ui.tooltip text="Delete term">
                                                <button 
                                                    wire:click="openDeleteModal({{ $term->id }})"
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

            <x-ui.table-footer :paginator="$terms" :perPage="$perPage" />
        @endif
    </x-ui.card>


    <!-- Create Term Modal -->
    <x-ui.form-modal :show="$showCreateModal" title="Add New Term" size="lg" formAction="createTerm">
        <x-slot:body>
                <div class="space-y-4">
                    <x-ui.form-group label="Term Name" for="name" required :error="$errors->first('name')">
                        <x-ui.input wire:model="name" id="name" placeholder="e.g., Fall 2025" :error="$errors->has('name')" />
                    </x-ui.form-group>

                    <x-ui.form-group label="Academic Year" for="academic_year" required :error="$errors->first('academic_year')">
                        <x-ui.input wire:model="academic_year" id="academic_year" placeholder="e.g., 2025-2026" :error="$errors->has('academic_year')" />
                    </x-ui.form-group>

                    <div class="grid grid-cols-2 gap-4">
                        <x-ui.form-group label="Start Date" for="start_date" required :error="$errors->first('start_date')">
                            <x-ui.datepicker wire:model="start_date" id="start_date" placeholder="Select start date" :error="$errors->has('start_date')" />
                        </x-ui.form-group>

                        <x-ui.form-group label="End Date" for="end_date" required :error="$errors->first('end_date')">
                            <x-ui.datepicker wire:model="end_date" id="end_date" placeholder="Select end date" :error="$errors->has('end_date')" />
                        </x-ui.form-group>
                    </div>

                    <div class="flex items-center gap-3">
                        <input 
                            type="checkbox" 
                            wire:model="is_active" 
                            id="is_active"
                            class="w-4 h-4 text-primary-600 border-primary-300 rounded focus:ring-primary-500"
                        >
                        <label for="is_active" class="text-sm text-primary-700">Active term (available for scheduling)</label>
                    </div>
                    <p class="text-xs text-primary-500 mt-1">
                        <x-heroicon-o-information-circle class="w-4 h-4 inline-block mr-1" />
                        Only one term can be active at a time. Setting this as active will deactivate any other active term.
                    </p>
                </div>
            </x-slot:body>

            <x-slot:footer>
                <button type="button" wire:click="closeModals" class="btn btn-outline btn-md">Cancel</button>
                <button type="submit" class="btn btn-primary btn-md" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="createTerm">Create Term</span>
                    <span wire:loading wire:target="createTerm">
                        <span class="spinner spinner-sm"></span>
                        Creating...
                    </span>
                </button>
            </x-slot:footer>
    </x-ui.form-modal>

    <!-- Edit Term Modal -->
    <x-ui.form-modal :show="$showEditModal" title="Edit Term" size="lg" formAction="updateTerm">
        <x-slot:body>
                <div class="space-y-4">
                    <x-ui.form-group label="Term Name" for="edit_name" required :error="$errors->first('name')">
                        <x-ui.input wire:model="name" id="edit_name" placeholder="e.g., Fall 2025" :error="$errors->has('name')" />
                    </x-ui.form-group>

                    <x-ui.form-group label="Academic Year" for="edit_academic_year" required :error="$errors->first('academic_year')">
                        <x-ui.input wire:model="academic_year" id="edit_academic_year" placeholder="e.g., 2025-2026" :error="$errors->has('academic_year')" />
                    </x-ui.form-group>

                    <div class="grid grid-cols-2 gap-4">
                        <x-ui.form-group label="Start Date" for="edit_start_date" required :error="$errors->first('start_date')">
                            <x-ui.datepicker wire:model="start_date" id="edit_start_date" placeholder="Select start date" :error="$errors->has('start_date')" />
                        </x-ui.form-group>

                        <x-ui.form-group label="End Date" for="edit_end_date" required :error="$errors->first('end_date')">
                            <x-ui.datepicker wire:model="end_date" id="edit_end_date" placeholder="Select end date" :error="$errors->has('end_date')" />
                        </x-ui.form-group>
                    </div>

                    <div class="flex items-center gap-3">
                        <input 
                            type="checkbox" 
                            wire:model="is_active" 
                            id="edit_is_active"
                            class="w-4 h-4 text-primary-600 border-primary-300 rounded focus:ring-primary-500"
                        >
                        <label for="edit_is_active" class="text-sm text-primary-700">Active term (available for scheduling)</label>
                    </div>
                    <p class="text-xs text-primary-500 mt-1">
                        <x-heroicon-o-information-circle class="w-4 h-4 inline-block mr-1" />
                        Only one term can be active at a time. Setting this as active will deactivate any other active term.
                    </p>
                </div>
            </x-slot:body>

            <x-slot:footer>
                <button type="button" wire:click="closeModals" class="btn btn-outline btn-md">Cancel</button>
                <button type="submit" class="btn btn-primary btn-md" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="updateTerm">Save Changes</span>
                    <span wire:loading wire:target="updateTerm">
                        <span class="spinner spinner-sm"></span>
                        Saving...
                    </span>
                </button>
            </x-slot:footer>
    </x-ui.form-modal>

    <!-- Delete Confirmation Modal -->
    <x-ui.confirm-modal 
        :show="$showDeleteModal"
        title="Delete Term"
        :name="$deletingTermName"
        message="The term will be moved to trash and can be restored later."
        confirmText="Move to Trash"
        confirmAction="deleteTerm"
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
        modelLabel="Term"
    />
</div>
