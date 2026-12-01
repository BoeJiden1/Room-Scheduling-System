<div>
    <!-- Page Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">Buildings</h1>
            <p class="text-primary-600">Browse campus buildings and their rooms</p>
        </div>
        <div class="flex items-center gap-2">
            <!-- View Toggle -->
            <div class="flex rounded-lg border border-primary-200 overflow-hidden">
                <x-ui.tooltip text="Grid view">
                    <button 
                        wire:click="$set('viewMode', 'grid')"
                        class="p-2 {{ $viewMode === 'grid' ? 'bg-primary-600 text-white' : 'bg-white text-primary-600 hover:bg-primary-50' }}"
                    >
                        <x-heroicon-o-squares-2x2 class="w-5 h-5" />
                    </button>
                </x-ui.tooltip>
                <x-ui.tooltip text="List view">
                    <button 
                        wire:click="$set('viewMode', 'list')"
                        class="p-2 border-l border-primary-200 {{ $viewMode === 'list' ? 'bg-primary-600 text-white' : 'bg-white text-primary-600 hover:bg-primary-50' }}"
                    >
                        <x-heroicon-o-list-bullet class="w-5 h-5" />
                    </button>
                </x-ui.tooltip>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <x-ui.card class="mb-6">
        <x-ui.card-body>
            <div class="flex flex-col gap-4">
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1">
                        <x-form.search-input 
                            wire:model.live.debounce.300ms="search"
                            placeholder="Search buildings..."
                            class="w-full"
                        />
                    </div>
                    <div class="flex gap-3 shrink-0">
                        <x-ui.select 
                            wire:model.live="availability"
                            :options="[
                                '' => 'All Buildings',
                                'available' => 'Has Available Rooms',
                            ]"
                        />
                        <x-ui.select 
                            wire:model.live="sortBy"
                            :options="[
                                'name' => 'Sort by Name',
                                'rooms' => 'Most Rooms',
                                'newest' => 'Newest First',
                            ]"
                        />

                        {{-- Desktop: Icon only --}}
                        <div class="hidden sm:block">
                            <x-ui.clear-filters-button 
                                wire:click="clearFilters" 
                                :show="$this->hasActiveFilters()" 
                            />
                        </div>
                    </div>
                </div>

                {{-- Mobile: Full button --}}
                <div class="flex sm:hidden">
                    <x-ui.clear-filters-button-mobile 
                        wire:click="clearFilters" 
                        :show="$this->hasActiveFilters()" 
                    />
                </div>
            </div>
        </x-ui.card-body>
    </x-ui.card>

    <!-- Buildings Grid -->
    @if($buildings->isEmpty())
        <x-ui.card>
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <x-heroicon-o-building-office-2 class="w-8 h-8 text-primary-400" />
                </div>
                <h3 class="text-lg font-semibold text-primary-900 mb-1">No buildings found</h3>
                <p class="text-primary-500">Try adjusting your search</p>
            </div>
        </x-ui.card>
    @else
        @if($viewMode === 'grid')
            <!-- Grid View -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($buildings as $building)
                    <x-ui.card class="room-card overflow-hidden flex flex-col">
                        {{-- Image or Placeholder --}}
                        @if($building->image_url)
                            <x-ui.image-lightbox :src="$building->image_url" :alt="$building->name">
                                <div class="h-40 overflow-hidden bg-primary-100">
                                    <img src="{{ $building->image_url }}" alt="{{ $building->name }}" class="room-image w-full h-full object-cover">
                                </div>
                            </x-ui.image-lightbox>
                        @else
                            <div class="h-40 bg-gradient-to-br from-primary-100 to-primary-200 flex items-center justify-center overflow-hidden">
                                <x-heroicon-o-building-office-2 class="room-image w-16 h-16 text-primary-300" />
                            </div>
                        @endif

                        <x-ui.card-body class="cursor-pointer flex-1 flex flex-col" wire:click="viewBuilding({{ $building->id }})">
                            <div class="flex items-start justify-between mb-2">
                                <h3 class="font-semibold text-primary-900 truncate flex-1 mr-2">{{ $building->name }}</h3>
                                <x-ui.badge variant="primary" class="shrink-0">{{ $building->code }}</x-ui.badge>
                            </div>
                            @if($building->description)
                                <p class="text-sm text-primary-500 mb-3 line-clamp-2">{{ $building->description }}</p>
                            @endif

                            <div class="grid grid-cols-2 gap-3 pt-3 border-t border-primary-100">
                                <div>
                                    <p class="text-2xl font-bold text-primary-900">{{ $building->rooms_count }}</p>
                                    <p class="text-xs text-primary-500">Rooms</p>
                                </div>
                                <div>
                                    <p class="text-2xl font-bold text-primary-900">{{ $building->total_capacity }}</p>
                                    <p class="text-xs text-primary-500">Total Capacity</p>
                                </div>
                            </div>

                            @if($building->floors)
                                <div class="mt-3 pt-3 border-t border-primary-100 flex items-center justify-between">
                                    <span class="text-sm text-primary-600">{{ $building->floors }} {{ Str::plural('floor', $building->floors) }}</span>
                                    <span class="text-sm text-green-600 font-medium">{{ $building->available_rooms }} available now</span>
                                </div>
                            @endif
                        </x-ui.card-body>
                    </x-ui.card>
                @endforeach
            </div>
        @else
            <!-- List View -->
            <x-ui.card>
                <div class="divide-y divide-primary-200">
                    @foreach($buildings as $building)
                        <div 
                            wire:click="viewBuilding({{ $building->id }})"
                            class="group p-4 hover:bg-primary-50 cursor-pointer transition-all duration-200 hover:pl-5"
                        >
                            <div class="flex items-center justify-between gap-4">
                                <div class="flex items-center gap-4 min-w-0 flex-1">
                                    @if($building->image_url)
                                        <img src="{{ $building->image_url }}" alt="{{ $building->name }}" class="w-12 h-12 rounded-lg object-cover shrink-0">
                                    @else
                                        <div class="shrink-0 w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center">
                                            <x-heroicon-o-building-office-2 class="w-6 h-6 text-primary-600" />
                                        </div>
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2 mb-1">
                                            <h3 class="font-semibold text-primary-900">{{ $building->name }}</h3>
                                            <x-ui.badge variant="primary">{{ $building->code }}</x-ui.badge>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-primary-600">
                                            <span>{{ $building->rooms_count }} rooms</span>
                                            <span>Capacity: {{ $building->total_capacity }}</span>
                                            @if($building->floors)
                                                <span>{{ $building->floors }} {{ Str::plural('floor', $building->floors) }}</span>
                                            @endif
                                            <span class="text-green-600 font-medium">{{ $building->available_rooms }} available</span>
                                        </div>
                                    </div>
                                </div>
                                <x-heroicon-o-chevron-right class="w-5 h-5 text-primary-400 transition-transform duration-200 group-hover:translate-x-1" />
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-ui.card>
        @endif

        <!-- Pagination -->
        @if($buildings->hasPages() || $buildings->total() > 0)
            <div class="mt-6 flex flex-wrap items-center justify-between gap-4 p-4 bg-white border border-primary-200 rounded-xl">
                <div class="flex flex-wrap items-center gap-4">
                    <x-ui.per-page-select :options="[12, 24, 48, 96]" :selected="$perPage" />
                    <x-ui.showing-count :paginator="$buildings" />
                </div>
                @if($buildings->hasPages())
                    <x-ui.pagination :paginator="$buildings" />
                @endif
            </div>
        @endif
    @endif

    <!-- Building Detail Modal -->
    <x-ui.form-modal 
        :show="$selectedBuilding" 
        :title="$selectedBuilding ? $selectedBuilding['name'] : ''" 
        size="xl" 
        closeAction="closeModal"
    >
        <x-slot:body>
            @if($selectedBuilding)
                @if($selectedBuilding['image'])
                    <div class="-mx-5 -mt-5 mb-5">
                        <x-ui.image-lightbox :src="$selectedBuilding['image']" :alt="$selectedBuilding['name']">
                            <div class="h-48 overflow-hidden">
                                <img src="{{ $selectedBuilding['image'] }}" alt="{{ $selectedBuilding['name'] }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                            </div>
                        </x-ui.image-lightbox>
                    </div>
                @endif

                <div class="space-y-5">
                    <div class="flex items-center gap-3">
                        @if(!$selectedBuilding['image'])
                        <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center shrink-0">
                            <x-heroicon-o-building-office-2 class="w-6 h-6 text-primary-600" />
                        </div>
                        @endif
                        <div>
                            <p class="text-sm text-primary-500 font-medium">Building Code</p>
                            <p class="text-lg font-semibold text-primary-900">{{ $selectedBuilding['code'] }}</p>
                        </div>
                    </div>

                    @if($selectedBuilding['description'])
                        <p class="text-sm text-primary-600">{{ $selectedBuilding['description'] }}</p>
                    @endif

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-4">
                        <div class="bg-primary-50 rounded-lg p-3 text-center">
                            <p class="text-2xl font-bold text-primary-900">{{ $selectedBuilding['rooms_count'] }}</p>
                            <p class="text-xs text-primary-500">Rooms</p>
                        </div>
                        <div class="bg-primary-50 rounded-lg p-3 text-center">
                            <p class="text-2xl font-bold text-primary-900">{{ $selectedBuilding['total_capacity'] }}</p>
                            <p class="text-xs text-primary-500">Total Capacity</p>
                        </div>
                        @if($selectedBuilding['floors'])
                        <div class="bg-primary-50 rounded-lg p-3 text-center">
                            <p class="text-2xl font-bold text-primary-900">{{ $selectedBuilding['floors'] }}</p>
                            <p class="text-xs text-primary-500">Floors</p>
                        </div>
                        @endif
                    </div>

                    <!-- Room Types Breakdown -->
                    @if(count($selectedBuilding['room_types']) > 0)
                        <div>
                            <p class="text-sm font-medium text-primary-700 mb-2">Room Types</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($selectedBuilding['room_types'] as $type => $count)
                                    <x-ui.badge variant="secondary">
                                        {{ \App\Enums\RoomType::labelFrom($type) }}: {{ $count }}
                                    </x-ui.badge>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Rooms List -->
                    @if(count($selectedBuilding['rooms']) > 0)
                        <div class="border-t border-primary-200 pt-5">
                            <div class="flex items-center justify-between mb-3">
                                <p class="text-sm font-medium text-primary-700">Rooms in this Building</p>
                                <button 
                                    wire:click="viewRoomsInBuilding({{ $selectedBuilding['id'] }})"
                                    class="text-sm text-primary-600 hover:text-primary-800"
                                >
                                    View all →
                                </button>
                            </div>
                            <div class="space-y-2 max-h-60 overflow-y-auto">
                                @foreach(array_slice($selectedBuilding['rooms'], 0, 10) as $room)
                                    <div class="flex items-center justify-between p-2 rounded-lg hover:bg-primary-50">
                                        <div>
                                            <p class="font-medium text-primary-900">{{ $room['name'] }}</p>
                                            <p class="text-xs text-primary-500">
                                                Capacity: {{ $room['capacity'] }}
                                                @if($room['type']) • {{ \App\Enums\RoomType::labelFrom($room['type']) }} @endif
                                                @if($room['floor']) • Floor {{ $room['floor'] }} @endif
                                            </p>
                                        </div>
                                        <a 
                                            href="{{ route('bookings.create', ['room' => $room['id']]) }}"
                                            wire:navigate
                                            class="btn btn-sm btn-outline"
                                            onclick="event.stopPropagation()"
                                        >
                                            Book
                                        </a>
                                    </div>
                                @endforeach
                                @if(count($selectedBuilding['rooms']) > 10)
                                    <p class="text-sm text-primary-500 text-center py-2">
                                        +{{ count($selectedBuilding['rooms']) - 10 }} more rooms
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </x-slot:body>

        <x-slot:footer>
            @if($selectedBuilding)
                <button 
                    wire:click="viewRoomsInBuilding({{ $selectedBuilding['id'] }})"
                    class="btn btn-primary btn-md flex-1"
                >
                    <x-heroicon-o-building-office class="w-5 h-5" />
                    Browse Rooms
                </button>
                <button wire:click="closeModal" class="btn btn-outline btn-md">Close</button>
            @endif
        </x-slot:footer>
    </x-ui.form-modal>
</div>
