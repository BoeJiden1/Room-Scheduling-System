<div class="min-w-0">
    <!-- Page Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">Buildings</h1>
            <p class="text-primary-600">Manage campus buildings and facilities</p>
        </div>
        <button wire:click="openCreateModal" class="btn btn-primary btn-md">
            <x-heroicon-o-plus class="w-5 h-5" />
            Add Building
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <x-ui.stats-card title="Total Buildings" :value="$this->stats()['total']" color="primary" size="compact">
            <x-slot:icon>
                <x-heroicon-o-building-office-2 class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="With Rooms" :value="$this->stats()['with_rooms']" color="success" size="compact">
            <x-slot:icon>
                <x-heroicon-o-check-circle class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Total Rooms" :value="$this->stats()['total_rooms']" color="info" size="compact" href="/admin/rooms">
            <x-slot:icon>
                <x-heroicon-o-building-office class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Total Floors" :value="$this->stats()['total_floors']" color="purple" size="compact">
            <x-slot:icon>
                <x-heroicon-o-squares-2x2 class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>
    </div>

    <!-- Filters -->
    <x-ui.card class="mb-6">
        <x-ui.card-body>
            <div class="flex flex-col gap-4">
                <div class="flex flex-col lg:flex-row lg:items-center gap-4">
                    <!-- Search -->
                    <div class="flex-1">
                        <x-form.search-input 
                            wire:model.live.debounce.300ms="search"
                            placeholder="Search buildings..."
                            class="w-full"
                        />
                    </div>

                    <!-- Has Rooms Filter -->
                    <div class="w-full lg:w-44">
                        <select wire:model.live="hasRoomsFilter" class="input input-md select w-full">
                            <option value="">All Buildings</option>
                            <option value="with_rooms">With Rooms</option>
                            <option value="without_rooms">Without Rooms</option>
                        </select>
                    </div>

                    <!-- Floors Filter -->
                    <div class="w-full lg:w-36">
                        <select wire:model.live="floorsFilter" class="input input-md select w-full">
                            <option value="">All Floors</option>
                            <option value="1">1 Floor</option>
                            <option value="2-3">2-3 Floors</option>
                            <option value="4-5">4-5 Floors</option>
                            <option value="6+">6+ Floors</option>
                        </select>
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

    <!-- Buildings Table -->
    <x-ui.card class="overflow-hidden">
        @if($buildings->isEmpty())
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <x-heroicon-o-building-office-2 class="w-8 h-8 text-primary-400" />
                </div>
                <h3 class="text-lg font-semibold text-primary-900 mb-1">No buildings found</h3>
                <p class="text-primary-500">Try adjusting your search or create a new building</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table min-w-[700px]">
                    <thead>
                        <tr>
                            <x-ui.table-header class="w-[60px]">No.</x-ui.table-header>
                            <x-ui.table-header sortable field="name" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('name')">
                                Building
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="code" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('code')">
                                Code
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="floors" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('floors')">
                                Floors
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="rooms" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('rooms')">
                                Rooms
                            </x-ui.table-header>
                            <x-ui.table-header>Actions</x-ui.table-header>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($buildings as $building)
                            <tr class="hover:bg-primary-50">
                                <td class="text-center text-primary-500 text-sm">{{ $buildings->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        @if($building->image_url)
                                            <x-ui.image-lightbox :src="$building->image_url" :alt="$building->name">
                                                <img src="{{ $building->image_url }}" alt="{{ $building->name }}" class="w-10 h-10 rounded-lg object-cover flex-shrink-0 hover:opacity-80 transition-opacity">
                                            </x-ui.image-lightbox>
                                        @else
                                            <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                <x-heroicon-o-building-office-2 class="w-5 h-5 text-primary-600" />
                                            </div>
                                        @endif
                                        <div>
                                            <x-ui.editable-cell 
                                                :value="$building->name"
                                                field="name"
                                                :id="$building->id"
                                                wire:change="updateField"
                                                class="font-medium text-primary-900"
                                            />
                                            @if($building->description)
                                                <p class="text-sm text-primary-500 truncate max-w-xs">{{ $building->description }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <x-ui.editable-cell 
                                        :value="$building->code"
                                        field="code"
                                        :id="$building->id"
                                        wire:change="updateField"
                                    >
                                        <x-ui.badge variant="secondary">{{ $building->code }}</x-ui.badge>
                                    </x-ui.editable-cell>
                                </td>
                                <td>
                                    <x-ui.editable-cell 
                                        :value="$building->floors"
                                        field="floors"
                                        :id="$building->id"
                                        type="number"
                                        wire:change="updateField"
                                        placeholder="—"
                                        class="text-primary-900"
                                    />
                                </td>
                                <td>
                                    <span class="text-primary-900 font-medium">{{ $building->rooms_count }}</span>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        @if($showTrashed)
                                            {{-- Trashed view actions --}}
                                            <x-ui.tooltip text="Restore building">
                                                <button 
                                                    wire:click="openRestoreModal({{ $building->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon text-success-600 hover:bg-success-50"
                                                >
                                                    <x-heroicon-o-arrow-uturn-left class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                            <x-ui.tooltip text="Delete permanently">
                                                <button 
                                                    wire:click="openForceDeleteModal({{ $building->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon text-red-600 hover:bg-red-50"
                                                >
                                                    <x-heroicon-o-exclamation-triangle class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                        @else
                                            {{-- Normal view actions --}}
                                            <x-ui.tooltip text="Edit building">
                                                <button 
                                                    wire:click="openEditModal({{ $building->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon"
                                                >
                                                    <x-heroicon-o-pencil-square class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                            <x-ui.tooltip text="Delete building">
                                                <button 
                                                    wire:click="openDeleteModal({{ $building->id }})"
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

            <x-ui.table-footer :paginator="$buildings" :perPage="$perPage" />
        @endif
    </x-ui.card>


    <!-- Create Building Modal -->
    <x-ui.form-modal :show="$showCreateModal" title="Add New Building" size="lg" formAction="createBuilding">
        <x-slot:body>
                <div class="space-y-4">
                    <x-ui.form-group label="Building Image" for="image" :error="$errors->first('image')">
                        <div class="space-y-3">
                            <!-- Upload Area -->
                            <label 
                                for="image" 
                                class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-primary-300 rounded-xl cursor-pointer bg-primary-50/50 hover:bg-primary-100/50 transition-colors"
                            >
                                @if($imagePreview)
                                    <img src="{{ $imagePreview }}" alt="Preview" class="h-full w-auto max-w-full object-contain rounded-lg p-2">
                                @else
                                    <div class="flex flex-col items-center justify-center py-4">
                                        <x-heroicon-o-photo class="w-8 h-8 text-primary-400 mb-2" />
                                        <span class="text-sm text-primary-600 font-medium">Click to upload image</span>
                                        <span class="text-xs text-primary-400">JPG, PNG or GIF. Max 2MB</span>
                                    </div>
                                @endif
                                <input 
                                    type="file" 
                                    wire:model="image" 
                                    id="image"
                                    accept="image/*"
                                    class="hidden"
                                />
                            </label>
                            @if($imagePreview)
                                <button type="button" wire:click="$set('image', null)" class="btn btn-outline btn-sm w-full text-red-600 border-red-200 hover:bg-red-50">
                                    <x-heroicon-o-trash class="w-4 h-4" />
                                    Remove Image
                                </button>
                            @endif
                            <div wire:loading wire:target="image" class="flex items-center justify-center gap-2 text-sm text-primary-500">
                                <span class="spinner spinner-sm"></span>
                                Uploading...
                            </div>
                        </div>
                    </x-ui.form-group>

                    <x-ui.form-group label="Building Name" for="name" required :error="$errors->first('name')">
                        <x-ui.input wire:model="name" id="name" placeholder="e.g., Science Building" :error="$errors->has('name')" />
                    </x-ui.form-group>

                    <div class="grid grid-cols-2 gap-4">
                        <x-ui.form-group label="Building Code" for="code" required :error="$errors->first('code')">
                            <x-ui.input wire:model="code" id="code" placeholder="e.g., SCI" :error="$errors->has('code')" />
                        </x-ui.form-group>

                        <x-ui.form-group label="Number of Floors" for="floors" :error="$errors->first('floors')">
                            <x-ui.input type="number" wire:model="floors" id="floors" placeholder="e.g., 5" min="1" :error="$errors->has('floors')" />
                        </x-ui.form-group>
                    </div>

                    <x-ui.form-group label="Description" for="description" :error="$errors->first('description')">
                        <x-ui.textarea wire:model="description" id="description" placeholder="Brief description of the building..." rows="3" :error="$errors->has('description')" />
                    </x-ui.form-group>
                </div>
            </x-slot:body>

            <x-slot:footer>
                <button type="button" wire:click="closeModals" class="btn btn-outline btn-md">Cancel</button>
                <button type="submit" class="btn btn-primary btn-md" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="createBuilding">Create Building</span>
                    <span wire:loading wire:target="createBuilding">
                        <span class="spinner spinner-sm"></span>
                        Creating...
                    </span>
                </button>
            </x-slot:footer>
    </x-ui.form-modal>

    <!-- Edit Building Modal -->
    <x-ui.form-modal :show="$showEditModal" title="Edit Building" size="lg" formAction="updateBuilding">
        <x-slot:body>
                <div class="space-y-4">
                    <x-ui.form-group label="Building Image" for="edit_image" :error="$errors->first('image')">
                        <div class="space-y-3">
                            <!-- Upload Area -->
                            <label 
                                for="edit_image" 
                                class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-primary-300 rounded-xl cursor-pointer bg-primary-50/50 hover:bg-primary-100/50 transition-colors"
                            >
                                @if($imagePreview)
                                    <img src="{{ $imagePreview }}" alt="Preview" class="h-full w-auto max-w-full object-contain rounded-lg p-2">
                                @elseif($existingImage)
                                    <img src="{{ $existingImage }}" alt="Current" class="h-full w-auto max-w-full object-contain rounded-lg p-2">
                                @else
                                    <div class="flex flex-col items-center justify-center py-4">
                                        <x-heroicon-o-photo class="w-8 h-8 text-primary-400 mb-2" />
                                        <span class="text-sm text-primary-600 font-medium">Click to upload image</span>
                                        <span class="text-xs text-primary-400">JPG, PNG or GIF. Max 2MB</span>
                                    </div>
                                @endif
                                <input 
                                    type="file" 
                                    wire:model="image" 
                                    id="edit_image"
                                    accept="image/*"
                                    class="hidden"
                                />
                            </label>
                            @if($existingImage || $imagePreview)
                                <button type="button" wire:click="removeImage" class="btn btn-outline btn-sm w-full text-red-600 border-red-200 hover:bg-red-50">
                                    <x-heroicon-o-trash class="w-4 h-4" />
                                    Remove Image
                                </button>
                            @endif
                            <div wire:loading wire:target="image" class="flex items-center justify-center gap-2 text-sm text-primary-500">
                                <span class="spinner spinner-sm"></span>
                                Uploading...
                            </div>
                        </div>
                    </x-ui.form-group>

                    <x-ui.form-group label="Building Name" for="edit_name" required :error="$errors->first('name')">
                        <x-ui.input wire:model="name" id="edit_name" placeholder="e.g., Science Building" :error="$errors->has('name')" />
                    </x-ui.form-group>

                    <div class="grid grid-cols-2 gap-4">
                        <x-ui.form-group label="Building Code" for="edit_code" required :error="$errors->first('code')">
                            <x-ui.input wire:model="code" id="edit_code" placeholder="e.g., SCI" :error="$errors->has('code')" />
                        </x-ui.form-group>

                        <x-ui.form-group label="Number of Floors" for="edit_floors" :error="$errors->first('floors')">
                            <x-ui.input type="number" wire:model="floors" id="edit_floors" placeholder="e.g., 5" min="1" :error="$errors->has('floors')" />
                        </x-ui.form-group>
                    </div>

                    <x-ui.form-group label="Description" for="edit_description" :error="$errors->first('description')">
                        <x-ui.textarea wire:model="description" id="edit_description" placeholder="Brief description of the building..." rows="3" :error="$errors->has('description')" />
                    </x-ui.form-group>
                </div>
            </x-slot:body>

            <x-slot:footer>
                <button type="button" wire:click="closeModals" class="btn btn-outline btn-md">Cancel</button>
                <button type="submit" class="btn btn-primary btn-md" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="updateBuilding">Save Changes</span>
                    <span wire:loading wire:target="updateBuilding">
                        <span class="spinner spinner-sm"></span>
                        Saving...
                    </span>
                </button>
            </x-slot:footer>
    </x-ui.form-modal>

    <!-- Delete Confirmation Modal -->
    <x-ui.confirm-modal 
        :show="$showDeleteModal"
        title="Delete Building"
        :name="$deletingBuildingName"
        message="The building will be moved to trash and can be restored later."
        confirmText="Move to Trash"
        confirmAction="deleteBuilding"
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
        modelLabel="Building"
    />
</div>
