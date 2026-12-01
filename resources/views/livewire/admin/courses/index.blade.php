<div class="min-w-0">
    <!-- Page Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">Courses</h1>
            <p class="text-primary-600">Manage course catalog</p>
        </div>
        <button wire:click="openCreateModal" class="btn btn-primary btn-md">
            <x-heroicon-o-plus class="w-5 h-5" />
            Add Course
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-ui.stats-card title="Total Courses" :value="$this->stats()['total']" color="primary" size="compact">
            <x-slot:icon>
                <x-heroicon-o-book-open class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="With Sections" :value="$this->stats()['with_sections']" color="success" size="compact" href="/admin/sections">
            <x-slot:icon>
                <x-heroicon-o-squares-plus class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Departments" :value="$this->stats()['departments']" color="info" size="compact">
            <x-slot:icon>
                <x-heroicon-o-building-office-2 class="w-5 h-5" />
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
                            placeholder="Search courses..."
                            class="w-full"
                        />
                    </div>
                    <x-ui.searchable-select
                        wire:model.live="departmentFilter"
                        :options="$this->departmentFilterOptions()"
                        placeholder="All Departments"
                        searchPlaceholder="Search departments..."
                    />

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

    <!-- Courses Table -->
    <x-ui.card class="overflow-hidden">
        @if($courses->isEmpty())
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <x-heroicon-o-book-open class="w-8 h-8 text-primary-400" />
                </div>
                <h3 class="text-lg font-semibold text-primary-900 mb-1">No courses found</h3>
                <p class="text-primary-500">Try adjusting your search or create a new course</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table min-w-[700px]">
                    <thead>
                        <tr>
                            <x-ui.table-header class="w-[60px]">No.</x-ui.table-header>
                            <x-ui.table-header sortable field="code" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('code')">
                                Course
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="department" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('department')">
                                Department
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="units" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('units')">
                                Units
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="sections" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('sections')">
                                Sections
                            </x-ui.table-header>
                            <x-ui.table-header>Actions</x-ui.table-header>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($courses as $course)
                            <tr class="hover:bg-primary-50">
                                <td class="text-center text-primary-500 text-sm">{{ $courses->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                            <x-heroicon-o-book-open class="w-5 h-5 text-primary-600" />
                                        </div>
                                        <div>
                                            <x-ui.editable-cell 
                                                :value="$course->code"
                                                field="code"
                                                :id="$course->id"
                                                wire:change="updateField"
                                                class="font-medium text-primary-900"
                                            />
                                            <x-ui.editable-cell 
                                                :value="$course->name"
                                                field="name"
                                                :id="$course->id"
                                                wire:change="updateField"
                                                class="text-sm text-primary-500"
                                            />
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($course->department)
                                        <x-ui.badge variant="secondary">{{ $course->department->name }}</x-ui.badge>
                                    @else
                                        <span class="text-primary-400">—</span>
                                    @endif
                                </td>
                                <td>
                                    <x-ui.editable-cell 
                                        :value="$course->units"
                                        field="units"
                                        :id="$course->id"
                                        type="number"
                                        wire:change="updateField"
                                        placeholder="—"
                                        class="text-primary-900"
                                    />
                                </td>
                                <td>
                                    <span class="text-primary-900 font-medium">{{ $course->sections_count }}</span>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        @if($showTrashed)
                                            {{-- Trashed view actions --}}
                                            <x-ui.tooltip text="Restore course">
                                                <button 
                                                    wire:click="openRestoreModal({{ $course->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon text-success-600 hover:bg-success-50"
                                                >
                                                    <x-heroicon-o-arrow-uturn-left class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                            <x-ui.tooltip text="Delete permanently">
                                                <button 
                                                    wire:click="openForceDeleteModal({{ $course->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon text-red-600 hover:bg-red-50"
                                                >
                                                    <x-heroicon-o-exclamation-triangle class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                        @else
                                            {{-- Normal view actions --}}
                                            <button 
                                                wire:click="openEditModal({{ $course->id }})"
                                                class="btn btn-ghost btn-sm btn-icon"
                                                title="Edit"
                                            >
                                                <x-heroicon-o-pencil-square class="w-4 h-4" />
                                            </button>
                                            <button 
                                                wire:click="openDeleteModal({{ $course->id }})"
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

            <x-ui.table-footer :paginator="$courses" :perPage="$perPage" />
        @endif
    </x-ui.card>


    <!-- Create Course Modal -->
    <x-ui.form-modal :show="$showCreateModal" title="Add New Course" size="lg" formAction="createCourse">
        <x-slot:body>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <x-ui.form-group label="Course Code" for="code" required :error="$errors->first('code')">
                            <x-ui.input wire:model="code" id="code" placeholder="e.g., CS101" :error="$errors->has('code')" />
                        </x-ui.form-group>

                        <x-ui.form-group label="Units" for="units" :error="$errors->first('units')">
                            <x-ui.input type="number" wire:model="units" id="units" min="1" max="12" placeholder="e.g., 3" :error="$errors->has('units')" />
                        </x-ui.form-group>
                    </div>

                    <x-ui.form-group label="Course Name" for="name" required :error="$errors->first('name')">
                        <x-ui.input wire:model="name" id="name" placeholder="e.g., Introduction to Computer Science" :error="$errors->has('name')" />
                    </x-ui.form-group>

                    <x-ui.form-group label="Department" for="department_id" :error="$errors->first('department_id')">
                        <x-ui.searchable-select
                            wire:model="department_id"
                            :options="$this->departmentOptions()"
                            placeholder="Select department..."
                            searchPlaceholder="Search departments..."
                        />
                    </x-ui.form-group>

                    <x-ui.form-group label="Description" for="description" :error="$errors->first('description')">
                        <x-ui.textarea wire:model="description" id="description" placeholder="Course description..." rows="3" :error="$errors->has('description')" />
                    </x-ui.form-group>
                </div>
            </x-slot:body>

            <x-slot:footer>
                <button type="button" wire:click="closeModals" class="btn btn-outline btn-md">Cancel</button>
                <button type="submit" class="btn btn-primary btn-md" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="createCourse">Create Course</span>
                    <span wire:loading wire:target="createCourse">
                        <span class="spinner spinner-sm"></span>
                        Creating...
                    </span>
                </button>
            </x-slot:footer>
    </x-ui.form-modal>

    <!-- Edit Course Modal -->
    <x-ui.form-modal :show="$showEditModal" title="Edit Course" size="lg" formAction="updateCourse">
        <x-slot:body>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <x-ui.form-group label="Course Code" for="edit_code" required :error="$errors->first('code')">
                            <x-ui.input wire:model="code" id="edit_code" placeholder="e.g., CS101" :error="$errors->has('code')" />
                        </x-ui.form-group>

                        <x-ui.form-group label="Units" for="edit_units" :error="$errors->first('units')">
                            <x-ui.input type="number" wire:model="units" id="edit_units" min="1" max="12" placeholder="e.g., 3" :error="$errors->has('units')" />
                        </x-ui.form-group>
                    </div>

                    <x-ui.form-group label="Course Name" for="edit_name" required :error="$errors->first('name')">
                        <x-ui.input wire:model="name" id="edit_name" placeholder="e.g., Introduction to Computer Science" :error="$errors->has('name')" />
                    </x-ui.form-group>

                    <x-ui.form-group label="Department" for="edit_department_id" :error="$errors->first('department_id')">
                        <x-ui.searchable-select
                            wire:model="department_id"
                            :options="$this->departmentOptions()"
                            placeholder="Select department..."
                            searchPlaceholder="Search departments..."
                        />
                    </x-ui.form-group>

                    <x-ui.form-group label="Description" for="edit_description" :error="$errors->first('description')">
                        <x-ui.textarea wire:model="description" id="edit_description" placeholder="Course description..." rows="3" :error="$errors->has('description')" />
                    </x-ui.form-group>
                </div>
            </x-slot:body>

            <x-slot:footer>
                <button type="button" wire:click="closeModals" class="btn btn-outline btn-md">Cancel</button>
                <button type="submit" class="btn btn-primary btn-md" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="updateCourse">Save Changes</span>
                    <span wire:loading wire:target="updateCourse">
                        <span class="spinner spinner-sm"></span>
                        Saving...
                    </span>
                </button>
            </x-slot:footer>
    </x-ui.form-modal>

    <!-- Delete Confirmation Modal -->
    <x-ui.confirm-modal 
        :show="$showDeleteModal"
        title="Delete Course"
        :name="$deletingCourseName"
        message="The course will be moved to trash and can be restored later."
        confirmText="Move to Trash"
        confirmAction="deleteCourse"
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
        modelLabel="Course"
    />
</div>
