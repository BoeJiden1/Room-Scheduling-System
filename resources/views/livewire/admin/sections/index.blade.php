<div class="min-w-0">
    <!-- Page Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">Course Sections</h1>
            <p class="text-primary-600">Manage course sections and assignments</p>
        </div>
        <button wire:click="openCreateModal" class="btn btn-primary btn-md">
            <x-heroicon-o-plus class="w-5 h-5" />
            Add Section
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-ui.stats-card title="Total Sections" :value="$this->stats()['total']" color="primary" size="compact">
            <x-slot:icon>
                <x-heroicon-o-squares-plus class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Active" :value="$this->stats()['active']" color="success" size="compact">
            <x-slot:icon>
                <x-heroicon-o-check-circle class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Current Term" :value="$this->stats()['current_term']" color="info" size="compact">
            <x-slot:icon>
                <x-heroicon-o-calendar class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>
    </div>

    <!-- Filters -->
    <x-ui.card class="mb-6">
        <x-ui.card-body>
            <div class="flex flex-col gap-4">
                <div class="flex-1">
                    <x-form.search-input 
                        wire:model.live.debounce.300ms="search"
                        placeholder="Search sections, courses, instructors..."
                        class="w-full"
                    />
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 flex-1">
                        <x-ui.searchable-select
                            wire:model.live="termFilter"
                            :options="$this->termFilterOptions()"
                            placeholder="All Terms"
                            searchPlaceholder="Search terms..."
                        />
                        <x-ui.searchable-select
                            wire:model.live="courseFilter"
                            :options="$this->courseFilterOptions()"
                            placeholder="All Courses"
                            searchPlaceholder="Search courses..."
                        />
                        <select wire:model.live="statusFilter" class="input input-md select w-full">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>

                    {{-- Mobile: Full buttons --}}
                    <div class="flex items-center gap-2 sm:hidden">
                        <x-ui.trashed-toggle-mobile :showTrashed="$showTrashed" />
                        <x-ui.clear-filters-button-mobile 
                            wire:click="clearFilters" 
                            :show="$this->hasActiveFilters()" 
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
            </div>
        </x-ui.card-body>
    </x-ui.card>

    <!-- Sections Table -->
    <x-ui.card class="overflow-hidden">
        @if($sections->isEmpty())
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <x-heroicon-o-squares-plus class="w-8 h-8 text-primary-400" />
                </div>
                <h3 class="text-lg font-semibold text-primary-900 mb-1">No sections found</h3>
                <p class="text-primary-500">Try adjusting your filters or create a new section</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table min-w-[900px]">
                    <thead>
                        <tr>
                            <x-ui.table-header class="w-[60px]">No.</x-ui.table-header>
                            <x-ui.table-header sortable field="section" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('section')" class="min-w-[220px]">
                                Section
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="term" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('term')" class="min-w-[140px]">
                                Term
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="instructor" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('instructor')" class="min-w-[180px]">
                                Instructor
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="capacity" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('capacity')" class="w-[90px]">
                                Capacity
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="bookings" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('bookings')" class="w-[90px]">
                                Bookings
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="status" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('status')" class="w-[90px]">
                                Status
                            </x-ui.table-header>
                            <x-ui.table-header class="w-[90px]">Actions</x-ui.table-header>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sections as $section)
                            <tr class="hover:bg-primary-50">
                                <td class="text-center text-primary-500 text-sm">{{ $sections->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 {{ $section->is_lab ? 'bg-purple-100' : 'bg-primary-100' }} rounded-lg flex items-center justify-center flex-shrink-0">
                                            @if($section->is_lab)
                                                <x-heroicon-o-beaker class="w-5 h-5 text-purple-600" />
                                            @else
                                                <x-heroicon-o-book-open class="w-5 h-5 text-primary-600" />
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-medium text-primary-900">
                                                <span>{{ $section->course->code }} - </span>
                                                <x-ui.editable-cell 
                                                    :value="$section->section_code"
                                                    field="section_code"
                                                    :id="$section->id"
                                                    wire:change="updateField"
                                                />
                                            </div>
                                            <p class="text-sm text-primary-500 truncate max-w-[200px]">{{ $section->course->name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <x-ui.badge variant="secondary">{{ $section->term->name }}</x-ui.badge>
                                </td>
                                <td>
                                    @if($section->instructor)
                                        <div class="flex items-center gap-2">
                                            <x-ui.avatar 
                                                :src="$section->instructor->avatar_url" 
                                                :initials="$section->instructor->initials" 
                                                size="sm"
                                                :alt="$section->instructor->full_name"
                                            />
                                            <span class="text-sm text-primary-900">{{ $section->instructor->full_name }}</span>
                                        </div>
                                    @else
                                        <span class="text-primary-400">Unassigned</span>
                                    @endif
                                </td>
                                <td>
                                    <x-ui.editable-cell 
                                        :value="$section->capacity"
                                        field="capacity"
                                        :id="$section->id"
                                        type="number"
                                        wire:change="updateField"
                                        placeholder="—"
                                        class="text-primary-900"
                                    />
                                </td>
                                <td>
                                    <span class="text-primary-900 font-medium">{{ $section->bookings_count }}</span>
                                </td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'active' => 'success',
                                            'inactive' => 'warning',
                                            'cancelled' => 'danger',
                                        ];
                                    @endphp
                                    <x-ui.editable-cell 
                                        :value="$section->status ?? 'active'"
                                        field="status"
                                        :id="$section->id"
                                        type="select"
                                        :options="['active' => 'Active', 'inactive' => 'Inactive', 'cancelled' => 'Cancelled']"
                                        wire:change="updateField"
                                    >
                                        <x-ui.badge variant="{{ $statusColors[$section->status ?? 'active'] ?? 'secondary' }}">
                                            {{ ucfirst($section->status ?? 'active') }}
                                        </x-ui.badge>
                                    </x-ui.editable-cell>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        @if($showTrashed)
                                            {{-- Trashed view actions --}}
                                            <x-ui.tooltip text="Restore section">
                                                <button 
                                                    wire:click="openRestoreModal({{ $section->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon text-success-600 hover:bg-success-50"
                                                >
                                                    <x-heroicon-o-arrow-uturn-left class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                            <x-ui.tooltip text="Delete permanently">
                                                <button 
                                                    wire:click="openForceDeleteModal({{ $section->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon text-red-600 hover:bg-red-50"
                                                >
                                                    <x-heroicon-o-exclamation-triangle class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                        @else
                                            {{-- Normal view actions --}}
                                            <button 
                                                wire:click="openEditModal({{ $section->id }})"
                                                class="btn btn-ghost btn-sm btn-icon"
                                                title="Edit"
                                            >
                                                <x-heroicon-o-pencil-square class="w-4 h-4" />
                                            </button>
                                            <button 
                                                wire:click="openDeleteModal({{ $section->id }})"
                                                class="btn btn-ghost btn-sm btn-icon text-red-600 hover:bg-red-50"
                                                title="Delete"
                                            >
                                                <x-heroicon-o-trash class="w-4 h-4" />
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-ui.table-footer :paginator="$sections" :perPage="$perPage" />
        @endif
    </x-ui.card>


    <!-- Create Section Modal -->
    @if($showCreateModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-data x-on:keydown.escape.window="$wire.closeModals()">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div wire:click="closeModals" class="fixed inset-0 bg-black/50 transition-opacity"></div>

            <div class="relative bg-white rounded-xl shadow-xl max-w-lg w-full mx-auto z-10 max-h-[90vh] flex flex-col">
                <div class="modal-header flex-shrink-0">
                    <h3 class="modal-title">Add New Section</h3>
                    <button wire:click="closeModals" class="text-primary-400 hover:text-primary-600">
                        <x-heroicon-o-x-mark class="w-6 h-6" />
                    </button>
                </div>

                <form wire:submit="createSection" class="flex flex-col overflow-hidden">
                    <div class="modal-body space-y-4 overflow-y-auto flex-1">
                        <x-ui.form-group label="Course" for="course_id" required :error="$errors->first('course_id')">
                            <x-ui.searchable-select
                                wire:model="course_id"
                                :options="$this->courseOptions()"
                                placeholder="Select Course"
                                searchPlaceholder="Search courses..."
                            />
                        </x-ui.form-group>

                        <div class="grid grid-cols-2 gap-4">
                            <x-ui.form-group label="Term" for="term_id" required :error="$errors->first('term_id')">
                                <x-ui.searchable-select
                                    wire:model="term_id"
                                    :options="$this->termOptions()"
                                    placeholder="Select Term"
                                    searchPlaceholder="Search terms..."
                                    :error="$errors->has('term_id')"
                                />
                            </x-ui.form-group>

                            <x-ui.form-group label="Section Code" for="section_code" required :error="$errors->first('section_code')">
                                <x-ui.input wire:model="section_code" id="section_code" placeholder="e.g., A, B, 001" :error="$errors->has('section_code')" />
                            </x-ui.form-group>
                        </div>

                        <x-ui.form-group label="Instructor" for="instructor_id" :error="$errors->first('instructor_id')">
                            <x-ui.searchable-select
                                wire:model="instructor_id"
                                :options="$this->instructorOptions()"
                                placeholder="Select Instructor (Optional)"
                                searchPlaceholder="Search instructors..."
                            />
                        </x-ui.form-group>

                        <div class="grid grid-cols-2 gap-4">
                            <x-ui.form-group label="Capacity" for="capacity" :error="$errors->first('capacity')">
                                <x-ui.input type="number" wire:model="capacity" id="capacity" min="1" max="500" placeholder="e.g., 30" :error="$errors->has('capacity')" />
                            </x-ui.form-group>

                            <x-ui.form-group label="Status" for="status" required :error="$errors->first('status')">
                                <select wire:model="status" id="status" class="input input-md select w-full">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </x-ui.form-group>
                        </div>

                        <div class="flex items-center gap-3">
                            <input 
                                type="checkbox" 
                                wire:model="is_lab" 
                                id="is_lab"
                                class="w-4 h-4 text-primary-600 border-primary-300 rounded focus:ring-primary-500"
                            >
                            <label for="is_lab" class="text-sm text-primary-700">This is a lab section</label>
                        </div>
                    </div>

                    <div class="modal-footer flex-shrink-0">
                        <button type="button" wire:click="closeModals" class="btn btn-outline btn-md">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-md" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="createSection">Create Section</span>
                            <span wire:loading wire:target="createSection">
                                <span class="spinner spinner-sm"></span>
                                Creating...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- Edit Section Modal -->
    @if($showEditModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-data x-on:keydown.escape.window="$wire.closeModals()">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div wire:click="closeModals" class="fixed inset-0 bg-black/50 transition-opacity"></div>

            <div class="relative bg-white rounded-xl shadow-xl max-w-lg w-full mx-auto z-10 max-h-[90vh] flex flex-col">
                <div class="modal-header flex-shrink-0">
                    <h3 class="modal-title">Edit Section</h3>
                    <button wire:click="closeModals" class="text-primary-400 hover:text-primary-600">
                        <x-heroicon-o-x-mark class="w-6 h-6" />
                    </button>
                </div>

                <form wire:submit="updateSection" class="flex flex-col overflow-hidden">
                    <div class="modal-body space-y-4 overflow-y-auto flex-1">
                        <x-ui.form-group label="Course" for="edit_course_id" required :error="$errors->first('course_id')">
                            <x-ui.searchable-select
                                wire:model="course_id"
                                :options="$this->courseOptions()"
                                placeholder="Select Course"
                                searchPlaceholder="Search courses..."
                            />
                        </x-ui.form-group>

                        <div class="grid grid-cols-2 gap-4">
                            <x-ui.form-group label="Term" for="edit_term_id" required :error="$errors->first('term_id')">
                                <x-ui.searchable-select
                                    wire:model="term_id"
                                    :options="$this->termOptions()"
                                    placeholder="Select Term"
                                    searchPlaceholder="Search terms..."
                                    :error="$errors->has('term_id')"
                                />
                            </x-ui.form-group>

                            <x-ui.form-group label="Section Code" for="edit_section_code" required :error="$errors->first('section_code')">
                                <x-ui.input wire:model="section_code" id="edit_section_code" placeholder="e.g., A, B, 001" :error="$errors->has('section_code')" />
                            </x-ui.form-group>
                        </div>

                        <x-ui.form-group label="Instructor" for="edit_instructor_id" :error="$errors->first('instructor_id')">
                            <x-ui.searchable-select
                                wire:model="instructor_id"
                                :options="$this->instructorOptions()"
                                placeholder="Select Instructor (Optional)"
                                searchPlaceholder="Search instructors..."
                            />
                        </x-ui.form-group>

                        <div class="grid grid-cols-2 gap-4">
                            <x-ui.form-group label="Capacity" for="edit_capacity" :error="$errors->first('capacity')">
                                <x-ui.input type="number" wire:model="capacity" id="edit_capacity" min="1" max="500" placeholder="e.g., 30" :error="$errors->has('capacity')" />
                            </x-ui.form-group>

                            <x-ui.form-group label="Status" for="edit_status" required :error="$errors->first('status')">
                                <select wire:model="status" id="edit_status" class="input input-md select w-full">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </x-ui.form-group>
                        </div>

                        <div class="flex items-center gap-3">
                            <input 
                                type="checkbox" 
                                wire:model="is_lab" 
                                id="edit_is_lab"
                                class="w-4 h-4 text-primary-600 border-primary-300 rounded focus:ring-primary-500"
                            >
                            <label for="edit_is_lab" class="text-sm text-primary-700">This is a lab section</label>
                        </div>
                    </div>

                    <div class="modal-footer flex-shrink-0">
                        <button type="button" wire:click="closeModals" class="btn btn-outline btn-md">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-md" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="updateSection">Save Changes</span>
                            <span wire:loading wire:target="updateSection">
                                <span class="spinner spinner-sm"></span>
                                Saving...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- Delete Confirmation Modal -->
    @if($showDeleteModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-data x-on:keydown.escape.window="$wire.closeModals()">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div wire:click="closeModals" class="fixed inset-0 bg-black/50 transition-opacity"></div>

            <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full mx-auto z-10">
                <div class="p-6 text-center">
                    <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <x-heroicon-o-trash class="w-8 h-8 text-amber-600" />
                    </div>
                    <h3 class="text-lg font-semibold text-primary-900 mb-2">Delete Section</h3>
                    <p class="text-primary-600 mb-6">
                        Are you sure you want to delete <span class="font-medium">{{ $deletingSectionName }}</span>? 
                        The section will be moved to trash and can be restored later.
                    </p>
                    <div class="flex gap-3 justify-center">
                        <button wire:click="closeModals" class="btn btn-outline btn-md">Cancel</button>
                        <button wire:click="deleteSection" class="btn btn-warning btn-md" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="deleteSection">Move to Trash</span>
                            <span wire:loading wire:target="deleteSection">
                                <span class="spinner spinner-sm"></span>
                                Moving...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Restore / Force Delete Modals -->
    <x-ui.soft-delete-modals 
        :showRestoreModal="$showRestoreModal"
        :showForceDeleteModal="$showForceDeleteModal"
        :restoringName="$restoringName"
        :forceDeleteName="$forceDeleteName"
        :canForceDelete="$canForceDelete"
        :forceDeleteBlockMessage="$forceDeleteBlockMessage"
        modelLabel="Section"
    />
</div>
