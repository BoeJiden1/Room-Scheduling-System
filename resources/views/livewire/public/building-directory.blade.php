<div class="min-h-screen bg-primary-50">
    <!-- Header -->
    <x-navigation.public-header subtitle="Building Directory" />

    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-primary-600 to-primary-800 text-white py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-3xl font-bold mb-2">Campus Building Directory</h1>
                <p class="text-primary-100 max-w-xl mx-auto">
                    Explore campus buildings and discover available rooms.
                </p>
            </div>
            <!-- Stats -->
            <div class="grid grid-cols-3 gap-4 mt-6 max-w-lg mx-auto">
                <div class="text-center p-3 bg-white/10 rounded-xl backdrop-blur-sm">
                    <p class="text-2xl font-bold">{{ $this->stats()['total_buildings'] }}</p>
                    <p class="text-primary-200 text-xs">Buildings</p>
                </div>
                <div class="text-center p-3 bg-white/10 rounded-xl backdrop-blur-sm">
                    <p class="text-2xl font-bold">{{ $this->stats()['total_rooms'] }}</p>
                    <p class="text-primary-200 text-xs">Rooms</p>
                </div>
                <div class="text-center p-3 bg-white/10 rounded-xl backdrop-blur-sm">
                    <p class="text-2xl font-bold">{{ number_format($this->stats()['total_capacity']) }}</p>
                    <p class="text-primary-200 text-xs">Total Capacity</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Page Header -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-primary-900">Browse Buildings</h2>
                <p class="text-primary-600 text-sm">Find buildings and their rooms</p>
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
                        <div class="hidden sm:block">
                            <x-ui.clear-filters-button 
                                wire:click="clearFilters" 
                                :show="$this->hasActiveFilters()" 
                            />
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

        <!-- Results Count -->
        <div class="mb-4 flex items-center justify-between">
            <p class="text-sm text-primary-600">
                Showing {{ $buildings->firstItem() ?? 0 }} - {{ $buildings->lastItem() ?? 0 }} of {{ $buildings->total() }} buildings
            </p>
        </div>

        <!-- Buildings Grid/List -->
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
                        <x-ui.card class="overflow-hidden flex flex-col hover:shadow-lg transition-shadow">
                            @if($building->image_url)
                                <x-ui.image-lightbox :src="$building->image_url" :alt="$building->name">
                                    <div class="h-40 overflow-hidden bg-primary-100">
                                        <img src="{{ $building->image_url }}" alt="{{ $building->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                    </div>
                                </x-ui.image-lightbox>
                            @else
                                <div class="h-40 bg-gradient-to-br from-primary-100 to-primary-200 flex items-center justify-center">
                                    <x-heroicon-o-building-office-2 class="w-16 h-16 text-primary-300" />
                                </div>
                            @endif

                            <x-ui.card-body class="flex-1 flex flex-col cursor-pointer" wire:click="viewBuilding({{ $building->id }})">
                                <div class="flex items-start justify-between mb-2">
                                    <div class="min-w-0 flex-1 mr-2">
                                        <h3 class="font-semibold text-primary-900 truncate">{{ $building->name }}</h3>
                                        <p class="text-sm text-primary-500">{{ $building->code }}</p>
                                    </div>
                                    <x-ui.badge variant="secondary">{{ $building->rooms_count }} rooms</x-ui.badge>
                                </div>

                                @if($building->description)
                                    <p class="text-sm text-primary-600 line-clamp-2 mb-3">{{ $building->description }}</p>
                                @endif

                                <div class="flex items-center gap-4 text-sm text-primary-600 mt-auto">
                                    @if($building->floors)
                                        <span class="flex items-center gap-1">
                                            <x-heroicon-o-building-office class="w-4 h-4" />
                                            {{ $building->floors }} floors
                                        </span>
                                    @endif
                                </div>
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
                                            <img src="{{ $building->image_url }}" alt="{{ $building->name }}" class="w-12 h-12 rounded-lg object-cover flex-shrink-0">
                                        @else
                                            <div class="flex-shrink-0 w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center">
                                                <x-heroicon-o-building-office-2 class="w-6 h-6 text-primary-600" />
                                            </div>
                                        @endif
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-2 mb-1">
                                                <h3 class="font-semibold text-primary-900">{{ $building->name }}</h3>
                                                <x-ui.badge variant="secondary">{{ $building->code }}</x-ui.badge>
                                            </div>
                                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-primary-600">
                                                <span>{{ $building->rooms_count }} rooms</span>
                                                @if($building->floors)
                                                    <span>{{ $building->floors }} floors</span>
                                                @endif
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
                        <x-ui.per-page-select :options="[12, 24, 48]" :selected="$perPage" />
                        <x-ui.showing-count :paginator="$buildings" />
                    </div>
                    @if($buildings->hasPages())
                        <x-ui.pagination :paginator="$buildings" />
                    @endif
                </div>
            @endif
        @endif


        <!-- CTA -->
        <div class="mt-8 text-center">
            <x-ui.card class="p-6 bg-gradient-to-br from-primary-50 to-primary-100 border-primary-200">
                <h3 class="text-lg font-bold text-primary-900 mb-2">Looking for a Specific Room?</h3>
                <p class="text-primary-600 text-sm mb-4">Browse our complete room directory to find the perfect space.</p>
                <a href="{{ route('rooms.directory') }}" class="btn btn-primary btn-sm">
                    View Room Directory
                    <x-heroicon-o-arrow-right class="w-4 h-4" />
                </a>
            </x-ui.card>
        </div>
    </div>

    <!-- Building Detail Modal -->
    @if($selectedBuilding)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-data x-on:keydown.escape.window="$wire.closeModal()">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div wire:click="closeModal" class="fixed inset-0 bg-black/50 transition-opacity"></div>

            <div class="relative bg-white rounded-xl shadow-xl max-w-lg w-full mx-auto z-10 max-h-[90vh] flex flex-col">
                @if($selectedBuilding['image'])
                    <x-ui.image-lightbox :src="$selectedBuilding['image']" :alt="$selectedBuilding['name']" class="flex-shrink-0">
                        <div class="h-48 overflow-hidden">
                            <img src="{{ $selectedBuilding['image'] }}" alt="{{ $selectedBuilding['name'] }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                        </div>
                    </x-ui.image-lightbox>
                @endif
                <div class="p-6 overflow-y-auto flex-1">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-primary-900">{{ $selectedBuilding['name'] }}</h3>
                            <p class="text-sm text-primary-500">{{ $selectedBuilding['code'] }}</p>
                        </div>
                        <button wire:click="closeModal" class="text-primary-400 hover:text-primary-600">
                            <x-heroicon-o-x-mark class="w-6 h-6" />
                        </button>
                    </div>

                    @if($selectedBuilding['description'])
                        <p class="text-sm text-primary-600 mb-4">{{ $selectedBuilding['description'] }}</p>
                    @endif

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center">
                                <x-heroicon-o-home-modern class="w-4 h-4 text-primary-600" />
                            </div>
                            <div>
                                <p class="text-xs text-primary-500">Rooms</p>
                                <p class="font-medium text-primary-900">{{ $selectedBuilding['rooms_count'] }}</p>
                            </div>
                        </div>

                        @if($selectedBuilding['floors'])
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center">
                                <x-heroicon-o-building-office class="w-4 h-4 text-primary-600" />
                            </div>
                            <div>
                                <p class="text-xs text-primary-500">Floors</p>
                                <p class="font-medium text-primary-900">{{ $selectedBuilding['floors'] }}</p>
                            </div>
                        </div>
                        @endif
                    </div>

                    @if(count($selectedBuilding['rooms']) > 0)
                        <div class="border-t border-primary-200 pt-4 mb-4">
                            <p class="text-xs text-primary-500 mb-2">Rooms in this Building</p>
                            <div class="space-y-2 max-h-40 overflow-y-auto">
                                @foreach($selectedBuilding['rooms'] as $room)
                                    <div class="flex items-center justify-between text-sm p-2 bg-primary-50 rounded-lg">
                                        <div>
                                            <span class="font-medium text-primary-900">{{ $room['name'] }}</span>
                                            @if($room['floor'])
                                                <span class="text-primary-500 text-xs ml-1">Floor {{ $room['floor'] }}</span>
                                            @endif
                                        </div>
                                        <div class="flex items-center gap-2">
                                            @if($room['type'])
                                                <x-ui.badge variant="secondary" size="sm">{{ \App\Enums\RoomType::labelFrom($room['type']) }}</x-ui.badge>
                                            @endif
                                            <span class="text-primary-500 text-xs">{{ $room['capacity'] }} seats</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @if($selectedBuilding['rooms_count'] > 10)
                                <p class="text-xs text-primary-400 mt-2 text-center">Showing first 10 rooms</p>
                            @endif
                        </div>
                    @endif

                    <div class="flex gap-3">
                        <a 
                            href="{{ route('rooms.directory', ['buildingId' => $selectedBuilding['id']]) }}"
                            class="btn btn-primary btn-md flex-1"
                        >
                            <x-heroicon-o-home-modern class="w-5 h-5" />
                            View All Rooms
                        </a>
                        <button wire:click="closeModal" class="btn btn-outline btn-md">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Go to Top -->
    <x-ui.go-to-top />

    <!-- Footer -->
    <x-navigation.public-footer variant="simple" />
</div>
