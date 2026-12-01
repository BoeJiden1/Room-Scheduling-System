<div class="min-w-0">
    <!-- Page Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">Rooms</h1>
            <p class="text-primary-600">Manage rooms and their configurations</p>
        </div>
        <button wire:click="openCreateModal" class="btn btn-primary btn-md">
            <x-heroicon-o-plus class="w-5 h-5" />
            Add Room
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <x-ui.stats-card title="Total Rooms" :value="$this->stats()['total']" color="primary" size="compact">
            <x-slot:icon>
                <x-heroicon-o-building-office class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Active" :value="$this->stats()['active']" color="success" size="compact">
            <x-slot:icon>
                <x-heroicon-o-check-circle class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Total Capacity" :value="$this->stats()['total_capacity']" color="info" size="compact">
            <x-slot:icon>
                <x-heroicon-o-user-group class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Room Types" :value="$this->stats()['types']" color="purple" size="compact">
            <x-slot:icon>
                <x-heroicon-o-tag class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>
    </div>

    <!-- Filters -->
    <x-ui.card class="mb-6">
        <x-ui.card-body>
            <div class="flex flex-col lg:flex-row lg:items-center gap-4">
                <!-- Search -->
                <div class="flex-1">
                    <x-form.search-input 
                        wire:model.live.debounce.300ms="search"
                        placeholder="Search rooms..."
                        class="w-full"
                    />
                </div>

                <!-- Building Filter -->
                <div class="w-full lg:w-48">
                    <x-ui.searchable-select
                        wire:model.live="buildingFilter"
                        :options="$this->buildingFilterOptions()"
                        placeholder="All Buildings"
                        searchPlaceholder="Search buildings..."
                    />
                </div>

                <!-- Type Filter -->
                <div class="w-full lg:w-40">
                    <select wire:model.live="typeFilter" class="input input-md select w-full">
                        <option value="">All Types</option>
                        @foreach($this->roomTypes() as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Status Filter -->
                <div class="w-full lg:w-36">
                    <select wire:model.live="statusFilter" class="input input-md select w-full">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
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
            <div class="flex items-center gap-2 sm:hidden mt-4">
                <x-ui.trashed-toggle-mobile :showTrashed="$showTrashed" />
                <x-ui.clear-filters-button-mobile 
                    wire:click="clearFilters" 
                    :show="$this->hasActiveFilters()" 
                />
            </div>
        </x-ui.card-body>
    </x-ui.card>

    <!-- Rooms Table -->
    <x-ui.card class="overflow-hidden">
        @if($rooms->isEmpty())
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <x-heroicon-o-building-office class="w-8 h-8 text-primary-400" />
                </div>
                <h3 class="text-lg font-semibold text-primary-900 mb-1">No rooms found</h3>
                <p class="text-primary-500">Try adjusting your search or create a new room</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table min-w-[800px]">
                    <thead>
                        <tr>
                            <x-ui.table-header class="w-[60px]">No.</x-ui.table-header>
                            <x-ui.table-header sortable field="name" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('name')">
                                Room
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="building" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('building')">
                                Building
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="type" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('type')">
                                Type
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="capacity" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('capacity')">
                                Capacity
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="bookings" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('bookings')">
                                Bookings
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="status" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('status')">
                                Status
                            </x-ui.table-header>
                            <x-ui.table-header>Actions</x-ui.table-header>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rooms as $room)
                            <tr class="hover:bg-primary-50">
                                <td class="text-center text-primary-500 text-sm">{{ $rooms->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        @if($room->image_url)
                                            <x-ui.image-lightbox :src="$room->image_url" :alt="$room->name">
                                                <img src="{{ $room->image_url }}" alt="{{ $room->name }}" class="w-10 h-10 rounded-lg object-cover flex-shrink-0 hover:opacity-80 transition-opacity">
                                            </x-ui.image-lightbox>
                                        @else
                                            <div class="w-10 h-10 {{ $room->is_active ? 'bg-primary-100' : 'bg-gray-100' }} rounded-lg flex items-center justify-center flex-shrink-0">
                                                <x-heroicon-o-building-office class="w-5 h-5 {{ $room->is_active ? 'text-primary-600' : 'text-gray-400' }}" />
                                            </div>
                                        @endif
                                        <div>
                                            <x-ui.editable-cell 
                                                :value="$room->name"
                                                field="name"
                                                :id="$room->id"
                                                wire:change="updateField"
                                                class="font-medium text-primary-900"
                                            />
                                            @if($room->floor)
                                                <p class="text-sm text-primary-500">Floor {{ $room->floor }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-primary-600">{{ $room->building?->name ?? '—' }}</span>
                                </td>
                                <td>
                                    <x-ui.editable-cell 
                                        :value="$room->type"
                                        field="type"
                                        :id="$room->id"
                                        type="select"
                                        :options="$this->roomTypes()"
                                        wire:change="updateField"
                                    >
                                        <x-ui.badge variant="secondary">{{ \App\Enums\RoomType::labelFrom($room->type) }}</x-ui.badge>
                                    </x-ui.editable-cell>
                                </td>
                                <td>
                                    <div class="flex items-center gap-1">
                                        <x-heroicon-o-user-group class="w-4 h-4 text-primary-400" />
                                        <x-ui.editable-cell 
                                            :value="$room->capacity"
                                            field="capacity"
                                            :id="$room->id"
                                            type="number"
                                            wire:change="updateField"
                                            class="text-primary-900"
                                        />
                                    </div>
                                </td>
                                <td>
                                    <span class="text-primary-900 font-medium">{{ $room->bookings_count }}</span>
                                </td>
                                <td>
                                    <x-ui.tooltip text="Click to toggle status">
                                        <button 
                                            wire:click="toggleActive({{ $room->id }})"
                                            class="cursor-pointer"
                                        >
                                            <x-ui.badge variant="{{ $room->is_active ? 'success' : 'warning' }}">
                                                {{ $room->is_active ? 'Active' : 'Inactive' }}
                                            </x-ui.badge>
                                        </button>
                                    </x-ui.tooltip>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        @if($showTrashed)
                                            {{-- Trashed view actions --}}
                                            <x-ui.tooltip text="Restore room">
                                                <button 
                                                    wire:click="openRestoreModal({{ $room->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon text-success-600 hover:bg-success-50"
                                                >
                                                    <x-heroicon-o-arrow-uturn-left class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                            <x-ui.tooltip text="Delete permanently">
                                                <button 
                                                    wire:click="openForceDeleteModal({{ $room->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon text-red-600 hover:bg-red-50"
                                                >
                                                    <x-heroicon-o-exclamation-triangle class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                        @else
                                            {{-- Normal view actions --}}
                                            <x-ui.tooltip text="Edit room">
                                                <button 
                                                    wire:click="openEditModal({{ $room->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon"
                                                >
                                                    <x-heroicon-o-pencil-square class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                            <x-ui.tooltip text="Delete room">
                                                <button 
                                                    wire:click="openDeleteModal({{ $room->id }})"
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

            <x-ui.table-footer :paginator="$rooms" :perPage="$perPage" />
        @endif
    </x-ui.card>


    <!-- Create Room Modal -->
    <x-ui.form-modal :show="$showCreateModal" title="Add New Room" size="lg" formAction="createRoom">
        <x-slot:body>
                <div class="space-y-4">
                    <x-ui.form-group label="Room Image" for="image" :error="$errors->first('image')">
                        <div class="space-y-3">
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

                    <x-ui.form-group label="Room Name" for="name" required :error="$errors->first('name')">
                        <x-ui.input wire:model="name" id="name" placeholder="e.g., Room 101" :error="$errors->has('name')" />
                    </x-ui.form-group>

                    <div class="grid grid-cols-2 gap-4">
                        <x-ui.form-group label="Building" for="building_id" required :error="$errors->first('building_id')">
                            <x-ui.searchable-select
                                wire:model="building_id"
                                :options="$this->buildingOptions()"
                                placeholder="Select Building"
                                searchPlaceholder="Search buildings..."
                            />
                        </x-ui.form-group>

                        <x-ui.form-group label="Room Type" for="type" required :error="$errors->first('type')">
                            <select wire:model="type" id="type" class="input input-md select w-full">
                                @foreach($this->roomTypes() as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </x-ui.form-group>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <x-ui.form-group label="Capacity" for="capacity" required :error="$errors->first('capacity')">
                            <x-ui.input type="number" wire:model="capacity" id="capacity" placeholder="e.g., 30" min="1" :error="$errors->has('capacity')" />
                        </x-ui.form-group>

                        <x-ui.form-group label="Floor" for="floor" :error="$errors->first('floor')">
                            <x-ui.input type="number" wire:model="floor" id="floor" placeholder="e.g., 2" min="0" :error="$errors->has('floor')" />
                        </x-ui.form-group>
                    </div>

                    <x-ui.form-group label="Description" for="description" :error="$errors->first('description')">
                        <x-ui.textarea wire:model="description" id="description" placeholder="Brief description of the room..." rows="2" :error="$errors->has('description')" />
                    </x-ui.form-group>

                    <x-ui.form-group label="Resource Tags" for="newTag">
                        <div class="flex gap-2">
                            <x-ui.input wire:model="newTag" id="newTag" placeholder="e.g., Projector, Whiteboard" wire:keydown.enter.prevent="addTag" />
                            <button type="button" wire:click="addTag" class="btn btn-outline btn-md">Add</button>
                        </div>
                        @if(count($resource_tags) > 0)
                            <div class="flex flex-wrap gap-2 mt-2">
                                @foreach($resource_tags as $index => $tag)
                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-primary-100 text-primary-700 rounded-md text-sm">
                                        {{ $tag }}
                                        <button type="button" wire:click="removeTag({{ $index }})" class="text-primary-500 hover:text-primary-700">
                                            <x-heroicon-o-x-mark class="w-4 h-4" />
                                        </button>
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </x-ui.form-group>

                    <div class="flex items-center gap-3">
                        <input 
                            type="checkbox" 
                            wire:model="is_active" 
                            id="is_active"
                            class="w-4 h-4 text-primary-600 border-primary-300 rounded focus:ring-primary-500"
                        >
                        <label for="is_active" class="text-sm text-primary-700">Active (available for booking)</label>
                    </div>
                </div>
            </x-slot:body>

            <x-slot:footer>
                <button type="button" wire:click="closeModals" class="btn btn-outline btn-md">Cancel</button>
                <button type="submit" class="btn btn-primary btn-md" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="createRoom">Create Room</span>
                    <span wire:loading wire:target="createRoom">
                        <span class="spinner spinner-sm"></span>
                        Creating...
                    </span>
                </button>
            </x-slot:footer>
    </x-ui.form-modal>

    <!-- Edit Room Modal -->
    <x-ui.form-modal :show="$showEditModal" title="Edit Room" size="lg" formAction="updateRoom">
        <x-slot:body>
                <div class="space-y-4">
                    <x-ui.form-group label="Room Image" for="edit_image" :error="$errors->first('image')">
                        <div class="space-y-3">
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

                    <x-ui.form-group label="Room Name" for="edit_name" required :error="$errors->first('name')">
                        <x-ui.input wire:model="name" id="edit_name" placeholder="e.g., Room 101" :error="$errors->has('name')" />
                    </x-ui.form-group>

                    <div class="grid grid-cols-2 gap-4">
                        <x-ui.form-group label="Building" for="edit_building_id" required :error="$errors->first('building_id')">
                            <x-ui.searchable-select
                                wire:model="building_id"
                                :options="$this->buildingOptions()"
                                placeholder="Select Building"
                                searchPlaceholder="Search buildings..."
                            />
                        </x-ui.form-group>

                        <x-ui.form-group label="Room Type" for="edit_type" required :error="$errors->first('type')">
                            <select wire:model="type" id="edit_type" class="input input-md select w-full">
                                @foreach($this->roomTypes() as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </x-ui.form-group>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <x-ui.form-group label="Capacity" for="edit_capacity" required :error="$errors->first('capacity')">
                            <x-ui.input type="number" wire:model="capacity" id="edit_capacity" placeholder="e.g., 30" min="1" :error="$errors->has('capacity')" />
                        </x-ui.form-group>

                        <x-ui.form-group label="Floor" for="edit_floor" :error="$errors->first('floor')">
                            <x-ui.input type="number" wire:model="floor" id="edit_floor" placeholder="e.g., 2" min="0" :error="$errors->has('floor')" />
                        </x-ui.form-group>
                    </div>

                    <x-ui.form-group label="Description" for="edit_description" :error="$errors->first('description')">
                        <x-ui.textarea wire:model="description" id="edit_description" placeholder="Brief description of the room..." rows="2" :error="$errors->has('description')" />
                    </x-ui.form-group>

                    <x-ui.form-group label="Resource Tags" for="edit_newTag">
                        <div class="flex gap-2">
                            <x-ui.input wire:model="newTag" id="edit_newTag" placeholder="e.g., Projector, Whiteboard" wire:keydown.enter.prevent="addTag" />
                            <button type="button" wire:click="addTag" class="btn btn-outline btn-md">Add</button>
                        </div>
                        @if(count($resource_tags) > 0)
                            <div class="flex flex-wrap gap-2 mt-2">
                                @foreach($resource_tags as $index => $tag)
                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-primary-100 text-primary-700 rounded-md text-sm">
                                        {{ $tag }}
                                        <button type="button" wire:click="removeTag({{ $index }})" class="text-primary-500 hover:text-primary-700">
                                            <x-heroicon-o-x-mark class="w-4 h-4" />
                                        </button>
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </x-ui.form-group>

                    <div class="flex items-center gap-3">
                        <input 
                            type="checkbox" 
                            wire:model="is_active" 
                            id="edit_is_active"
                            class="w-4 h-4 text-primary-600 border-primary-300 rounded focus:ring-primary-500"
                        >
                        <label for="edit_is_active" class="text-sm text-primary-700">Active (available for booking)</label>
                    </div>
                </div>
            </x-slot:body>

            <x-slot:footer>
                <button type="button" wire:click="closeModals" class="btn btn-outline btn-md">Cancel</button>
                <button type="submit" class="btn btn-primary btn-md" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="updateRoom">Save Changes</span>
                    <span wire:loading wire:target="updateRoom">
                        <span class="spinner spinner-sm"></span>
                        Saving...
                    </span>
                </button>
            </x-slot:footer>
    </x-ui.form-modal>

    <!-- Delete Confirmation Modal -->
    <x-ui.confirm-modal 
        :show="$showDeleteModal"
        title="Delete Room"
        :name="$deletingRoomName"
        message="The room will be moved to trash and can be restored later."
        confirmText="Move to Trash"
        confirmAction="deleteRoom"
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
        modelLabel="Room"
    />
</div>
