<div class="min-h-screen bg-primary-50">
    <!-- Header -->
    <x-navigation.public-header subtitle="Room Directory" />

    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-primary-600 to-primary-800 text-white py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-3xl font-bold mb-2">Campus Room Directory</h1>
                <p class="text-primary-100 max-w-xl mx-auto">
                    Browse available rooms across campus and view real-time availability.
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
                    <p class="text-2xl font-bold text-green-300">{{ $this->stats()['available_now'] }}</p>
                    <p class="text-primary-200 text-xs">Available Now</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Page Header -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-primary-900">Browse Rooms</h2>
                <p class="text-primary-600 text-sm">Find available rooms across campus</p>
            </div>
            <div class="flex items-center gap-2">
                <!-- View Toggle -->
                <div class="flex rounded-lg border border-primary-200 overflow-hidden">
                    <button 
                        wire:click="$set('viewMode', 'grid')"
                        class="p-2 {{ $viewMode === 'grid' ? 'bg-primary-600 text-white' : 'bg-white text-primary-600 hover:bg-primary-50' }}"
                        title="Grid view"
                    >
                        <x-heroicon-o-squares-2x2 class="w-5 h-5" />
                    </button>
                    <button 
                        wire:click="$set('viewMode', 'list')"
                        class="p-2 border-l border-primary-200 {{ $viewMode === 'list' ? 'bg-primary-600 text-white' : 'bg-white text-primary-600 hover:bg-primary-50' }}"
                        title="List view"
                    >
                        <x-heroicon-o-list-bullet class="w-5 h-5" />
                    </button>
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
                                placeholder="Search rooms, buildings..."
                                class="w-full"
                            />
                        </div>

                        <!-- Building Filter -->
                        <div class="w-full lg:w-48">
                            <x-ui.searchable-select 
                                wire:model.live="buildingId"
                                :options="$this->buildingOptions()"
                                placeholder="All Buildings"
                                size="md"
                            />
                        </div>

                        <!-- Type Filter -->
                        <div class="w-full lg:w-40">
                            <x-ui.searchable-select 
                                wire:model.live="type"
                                :options="$this->typeOptions()"
                                placeholder="All Types"
                                size="md"
                            />
                        </div>

                        <!-- Capacity Filter -->
                        <div class="w-full lg:w-36">
                            <input 
                                type="number" 
                                wire:model.live.debounce.300ms="minCapacity"
                                placeholder="Min Capacity"
                                min="1"
                                class="input input-md w-full"
                            >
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
                Showing {{ $rooms->firstItem() ?? 0 }} - {{ $rooms->lastItem() ?? 0 }} of {{ $rooms->total() }} rooms
            </p>
        </div>

        <!-- Rooms Grid/List -->
        @if($rooms->isEmpty())
            <x-ui.card>
                <div class="p-12 text-center">
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <x-heroicon-o-building-office class="w-8 h-8 text-primary-400" />
                    </div>
                    <h3 class="text-lg font-semibold text-primary-900 mb-1">No rooms found</h3>
                    <p class="text-primary-500">Try adjusting your filters</p>
                </div>
            </x-ui.card>
        @else
            @if($viewMode === 'grid')
                <!-- Grid View -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($rooms as $room)
                        @php $availability = $this->getRoomAvailability($room); @endphp
                        <x-ui.card class="room-card overflow-hidden flex flex-col">
                            @if($room->image_url)
                                <x-ui.image-lightbox :src="$room->image_url" :alt="$room->name">
                                    <div class="h-40 overflow-hidden bg-primary-100">
                                        <img src="{{ $room->image_url }}" alt="{{ $room->name }}" class="room-image w-full h-full object-cover">
                                    </div>
                                </x-ui.image-lightbox>
                            @else
                                <div class="h-40 bg-gradient-to-br from-primary-100 to-primary-200 flex items-center justify-center overflow-hidden">
                                    <x-heroicon-o-building-office class="room-image w-16 h-16 text-primary-300" />
                                </div>
                            @endif

                            <x-ui.card-body class="cursor-pointer flex-1 flex flex-col" wire:click="viewRoom({{ $room->id }})">
                                <div class="flex items-start justify-between mb-2">
                                    <div class="min-w-0 flex-1 mr-2">
                                        <h3 class="font-semibold text-primary-900 truncate">{{ $room->name }}</h3>
                                        <p class="text-sm text-primary-500 truncate">{{ $room->building?->name ?? 'No Building' }}</p>
                                    </div>
                                    <x-ui.badge variant="{{ $availability['status'] === 'available' ? 'success' : 'warning' }}" class="flex-shrink-0">
                                        {{ $availability['label'] }}
                                    </x-ui.badge>
                                </div>

                                <div class="flex items-center gap-4 text-sm text-primary-600 mb-3">
                                    <span class="flex items-center gap-1">
                                        <x-heroicon-o-user-group class="w-4 h-4" />
                                        {{ $room->capacity }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <x-heroicon-o-tag class="w-4 h-4" />
                                        {{ \App\Enums\RoomType::labelFrom($room->type) }}
                                    </span>
                                    @if($room->floor)
                                        <span class="flex items-center gap-1">
                                            <x-heroicon-o-building-office class="w-4 h-4" />
                                            F{{ $room->floor }}
                                        </span>
                                    @endif
                                </div>

                                <div class="h-6 overflow-hidden">
                                    @if($room->resource_tags && count($room->resource_tags) > 0)
                                        <div class="flex flex-wrap gap-1">
                                            @foreach(array_slice($room->resource_tags, 0, 3) as $tag)
                                                <x-ui.badge variant="secondary" size="sm">{{ Str::limit($tag, 12) }}</x-ui.badge>
                                            @endforeach
                                            @if(count($room->resource_tags) > 3)
                                                <x-ui.badge variant="secondary" size="sm">+{{ count($room->resource_tags) - 3 }}</x-ui.badge>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-xs text-primary-400">No amenities listed</span>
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
                        @foreach($rooms as $room)
                            @php $availability = $this->getRoomAvailability($room); @endphp
                            <div 
                                wire:click="viewRoom({{ $room->id }})"
                                class="group p-4 hover:bg-primary-50 cursor-pointer transition-all duration-200 hover:pl-5"
                            >
                                <div class="flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-4 min-w-0 flex-1">
                                        <div class="flex-shrink-0 w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center">
                                            <x-heroicon-o-building-office class="w-6 h-6 text-primary-600" />
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-2 mb-1">
                                                <h3 class="font-semibold text-primary-900">{{ $room->name }}</h3>
                                                @if($room->building)
                                                    <span class="text-sm text-primary-500">({{ $room->building->code }})</span>
                                                @endif
                                            </div>
                                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-primary-600">
                                                <span>Capacity: {{ $room->capacity }}</span>
                                                @if($room->type)
                                                    <span>{{ \App\Enums\RoomType::labelFrom($room->type) }}</span>
                                                @endif
                                                @if($room->floor)
                                                    <span>Floor {{ $room->floor }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <div class="text-right">
                                            <x-ui.badge variant="{{ $availability['status'] === 'available' ? 'success' : 'warning' }}">
                                                {{ $availability['label'] }}
                                            </x-ui.badge>
                                            @if($availability['until'])
                                                <p class="text-xs text-primary-500 mt-1">
                                                    {{ $availability['status'] === 'available' ? 'Until' : 'Free at' }} {{ $availability['until'] }}
                                                </p>
                                            @endif
                                        </div>
                                        <x-heroicon-o-chevron-right class="w-5 h-5 text-primary-400 transition-transform duration-200 group-hover:translate-x-1" />
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-ui.card>
            @endif

            <!-- Pagination -->
            @if($rooms->hasPages() || $rooms->total() > 0)
                <div class="mt-6 flex flex-wrap items-center justify-between gap-4 p-4 bg-white border border-primary-200 rounded-xl">
                    <div class="flex flex-wrap items-center gap-4">
                        <x-ui.per-page-select :options="[12, 24, 48, 96]" :selected="$perPage" />
                        <x-ui.showing-count :paginator="$rooms" />
                    </div>
                    @if($rooms->hasPages())
                        <x-ui.pagination :paginator="$rooms" />
                    @endif
                </div>
            @endif
        @endif


        <!-- CTA -->
        <div class="mt-8 text-center">
            <x-ui.card class="p-6 bg-gradient-to-br from-primary-50 to-primary-100 border-primary-200">
                <h3 class="text-lg font-bold text-primary-900 mb-2">Need to Book a Room?</h3>
                <p class="text-primary-600 text-sm mb-4">Sign in to your account to make reservations.</p>
                <a href="/login" class="btn btn-primary btn-sm">
                    Sign In to Book
                    <x-heroicon-o-arrow-right class="w-4 h-4" />
                </a>
            </x-ui.card>
        </div>
    </div>

    <!-- Room Detail Modal -->
    @if($selectedRoom)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-data x-on:keydown.escape.window="$wire.closeModal()">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div wire:click="closeModal" class="fixed inset-0 bg-black/50 transition-opacity"></div>

            <div class="relative bg-white rounded-xl shadow-xl max-w-lg w-full mx-auto z-10 max-h-[90vh] flex flex-col">
                @if($selectedRoom['image'])
                    <x-ui.image-lightbox :src="$selectedRoom['image']" :alt="$selectedRoom['name']" class="flex-shrink-0">
                        <div class="h-48 overflow-hidden">
                            <img src="{{ $selectedRoom['image'] }}" alt="{{ $selectedRoom['name'] }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                        </div>
                    </x-ui.image-lightbox>
                @endif
                <div class="p-6 overflow-y-auto flex-1">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-primary-900">{{ $selectedRoom['name'] }}</h3>
                            @if($selectedRoom['building'])
                                <p class="text-sm text-primary-500">{{ $selectedRoom['building'] }} ({{ $selectedRoom['building_code'] }})</p>
                            @endif
                        </div>
                        <button wire:click="closeModal" class="text-primary-400 hover:text-primary-600">
                            <x-heroicon-o-x-mark class="w-6 h-6" />
                        </button>
                    </div>

                    @if($selectedRoom['description'])
                        <p class="text-sm text-primary-600 mb-4">{{ $selectedRoom['description'] }}</p>
                    @endif

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center">
                                <x-heroicon-o-user-group class="w-4 h-4 text-primary-600" />
                            </div>
                            <div>
                                <p class="text-xs text-primary-500">Capacity</p>
                                <p class="font-medium text-primary-900">{{ $selectedRoom['capacity'] }} seats</p>
                            </div>
                        </div>

                        @if($selectedRoom['type'])
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center">
                                <x-heroicon-o-tag class="w-4 h-4 text-primary-600" />
                            </div>
                            <div>
                                <p class="text-xs text-primary-500">Type</p>
                                <p class="font-medium text-primary-900">{{ \App\Enums\RoomType::labelFrom($selectedRoom['type']) }}</p>
                            </div>
                        </div>
                        @endif

                        @if($selectedRoom['floor'])
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center">
                                <x-heroicon-o-building-office class="w-4 h-4 text-primary-600" />
                            </div>
                            <div>
                                <p class="text-xs text-primary-500">Floor</p>
                                <p class="font-medium text-primary-900">{{ $selectedRoom['floor'] }}</p>
                            </div>
                        </div>
                        @endif
                    </div>

                    @if(count($selectedRoom['resource_tags']) > 0)
                        <div class="mb-4">
                            <p class="text-xs text-primary-500 mb-2">Amenities & Resources</p>
                            <div class="flex flex-wrap gap-1">
                                @foreach($selectedRoom['resource_tags'] as $tag)
                                    <x-ui.badge variant="secondary">{{ $tag }}</x-ui.badge>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(count($selectedRoom['upcoming_bookings']) > 0)
                        <div class="border-t border-primary-200 pt-4 mb-4">
                            <p class="text-xs text-primary-500 mb-2">Upcoming Bookings</p>
                            <div class="space-y-2">
                                @foreach($selectedRoom['upcoming_bookings'] as $booking)
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="text-primary-900">{{ $booking['title'] }}</span>
                                        <span class="text-primary-500">{{ $booking['date'] }}, {{ $booking['time'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="flex gap-3">
                        <a href="/login" class="btn btn-primary btn-md flex-1">
                            <x-heroicon-o-plus class="w-5 h-5" />
                            Sign In to Book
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
