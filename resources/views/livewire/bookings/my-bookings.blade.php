<div>
    <!-- Page Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">My Bookings</h1>
            <p class="text-primary-600">View and manage your room bookings</p>
        </div>
        <a href="{{ route('bookings.create') }}" class="btn btn-primary btn-md" wire:navigate>
            <x-heroicon-o-plus class="w-5 h-5" />
            New Booking
        </a>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-ui.stats-card title="Upcoming" :value="$stats['upcoming']" color="primary" size="compact">
            <x-slot:icon>
                <x-heroicon-o-calendar class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Today" :value="$stats['today']" color="success" size="compact">
            <x-slot:icon>
                <x-heroicon-o-clock class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Pending Approval" :value="$stats['pending']" color="warning" size="compact">
            <x-slot:icon>
                <x-heroicon-o-clock class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>
    </div>

    <!-- Filters -->
    <x-ui.card class="mb-6">
        <x-ui.card-body>
            <div class="flex flex-col gap-4">
                <!-- Search -->
                <div class="w-full">
                    <x-form.search-input 
                        wire:model.live.debounce.300ms="search"
                        placeholder="Search bookings..."
                        class="w-full"
                    />
                </div>

                <!-- Date Range & Status Filters -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <!-- Date Range Filter -->
                    <div class="flex-1 overflow-x-auto">
                        <div class="flex rounded-lg border border-primary-200 overflow-hidden min-w-max sm:min-w-0">
                            <button 
                                wire:click="$set('dateRange', 'upcoming')"
                                class="flex-1 px-3 py-2 text-sm font-medium whitespace-nowrap {{ $dateRange === 'upcoming' ? 'bg-primary-600 text-white' : 'bg-white text-primary-600 hover:bg-primary-50' }}"
                            >Upcoming</button>
                            <button 
                                wire:click="$set('dateRange', 'today')"
                                class="flex-1 px-3 py-2 text-sm font-medium whitespace-nowrap border-l border-primary-200 {{ $dateRange === 'today' ? 'bg-primary-600 text-white' : 'bg-white text-primary-600 hover:bg-primary-50' }}"
                            >Today</button>
                            <button 
                                wire:click="$set('dateRange', 'week')"
                                class="flex-1 px-3 py-2 text-sm font-medium whitespace-nowrap border-l border-primary-200 {{ $dateRange === 'week' ? 'bg-primary-600 text-white' : 'bg-white text-primary-600 hover:bg-primary-50' }}"
                            >This Week</button>
                            <button 
                                wire:click="$set('dateRange', 'past')"
                                class="flex-1 px-3 py-2 text-sm font-medium whitespace-nowrap border-l border-primary-200 {{ $dateRange === 'past' ? 'bg-primary-600 text-white' : 'bg-white text-primary-600 hover:bg-primary-50' }}"
                            >Past</button>
                            <button 
                                wire:click="$set('dateRange', 'all')"
                                class="flex-1 px-3 py-2 text-sm font-medium whitespace-nowrap border-l border-primary-200 {{ $dateRange === 'all' ? 'bg-primary-600 text-white' : 'bg-white text-primary-600 hover:bg-primary-50' }}"
                            >All</button>
                        </div>
                    </div>

                    <!-- Status Filter & Clear Filters (Desktop) -->
                    <div class="hidden sm:flex items-center gap-4">
                        <div class="w-44">
                            <x-ui.select 
                                wire:model.live="status"
                                size="md"
                                class="w-full"
                            >
                                <option value="">All Statuses</option>
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="cancelled">Cancelled</option>
                            </x-ui.select>
                        </div>
                        <x-ui.clear-filters-button 
                            wire:click="clearFilters" 
                            :show="$this->hasActiveFilters" 
                        />
                    </div>
                </div>

                <!-- Mobile: Status Filter & Clear Button (full width row) -->
                <div class="flex items-center gap-4 sm:hidden">
                    <div class="flex-1">
                        <x-ui.select 
                            wire:model.live="status"
                            size="md"
                            class="w-full"
                        >
                            <option value="">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="cancelled">Cancelled</option>
                        </x-ui.select>
                    </div>
                    <x-ui.clear-filters-button-mobile 
                        wire:click="clearFilters" 
                        :show="$this->hasActiveFilters" 
                    />
                </div>
            </div>
        </x-ui.card-body>
    </x-ui.card>

    <!-- Bookings List -->
    <x-ui.card>
        @if($groupedBookings->isEmpty())
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <x-heroicon-o-calendar class="w-8 h-8 text-primary-400" />
                </div>
                <h3 class="text-lg font-semibold text-primary-900 mb-1">No bookings found</h3>
                <p class="text-primary-500 mb-4">
                    @if($search || $status)
                        Try adjusting your filters
                    @else
                        You haven't made any bookings yet
                    @endif
                </p>
                <a href="{{ route('bookings.create') }}" class="btn btn-primary btn-md" wire:navigate>
                    Create Your First Booking
                </a>
            </div>
        @else
            <div class="divide-y divide-primary-200">
                @foreach($groupedBookings as $item)
                    @if($item['type'] === 'single')
                        {{-- Single Booking --}}
                        @php $booking = $item['booking']; @endphp
                        <div 
                            wire:click="viewBooking({{ $booking->id }})"
                            class="group p-4 hover:bg-primary-50 cursor-pointer transition-all duration-200 hover:pl-5"
                        >
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex items-start gap-4 min-w-0 flex-1">
                                    <!-- Date Badge -->
                                    <div class="flex-shrink-0 w-14 h-14 bg-primary-100 rounded-lg flex flex-col items-center justify-center">
                                        <span class="text-xs font-medium text-primary-500 uppercase">{{ $booking->start_time->format('M') }}</span>
                                        <span class="text-xl font-bold text-primary-900">{{ $booking->start_time->format('j') }}</span>
                                    </div>

                                    <!-- Booking Info -->
                                    <div class="min-w-0 flex-1">
                                        <h3 class="font-semibold text-primary-900 truncate mb-1">{{ $booking->title }}</h3>
                                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-primary-600">
                                            <span class="flex items-center gap-1">
                                                <x-heroicon-o-building-office class="w-4 h-4" />
                                                {{ $booking->room?->name }}
                                            </span>
                                            <span class="flex items-center gap-1">
                                                <x-heroicon-o-clock class="w-4 h-4" />
                                                {{ $booking->start_time->format('g:i A') }} - {{ $booking->end_time->format('g:i A') }}
                                            </span>
                                            @if($booking->courseSection)
                                                <span class="flex items-center gap-1">
                                                    <x-heroicon-o-book-open class="w-4 h-4" />
                                                    {{ $booking->courseSection->course->code }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Status & Actions -->
                                <div class="flex items-center gap-3">
                                    <x-ui.badge variant="{{ $booking->status->color() }}" icon="{{ $booking->status->icon() }}">
                                        {{ $booking->status->label() }}
                                    </x-ui.badge>
                                    <x-heroicon-o-chevron-right class="w-5 h-5 text-primary-400 transition-transform duration-200 group-hover:translate-x-1" />
                                </div>
                            </div>
                        </div>
                    @else
                        {{-- Recurring Series --}}
                        @php 
                            $series = $item['series'];
                            $isExpanded = $this->isSeriesExpanded($series->id);
                        @endphp
                        <div class="bg-gradient-to-r from-primary-50/50 to-transparent">
                            {{-- Series Header --}}
                            <div 
                                wire:click="toggleSeries({{ $series->id }})"
                                class="group p-4 cursor-pointer transition-all duration-200 hover:bg-primary-50"
                            >
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex items-start gap-4 min-w-0 flex-1">
                                        <!-- Recurring Icon Badge -->
                                        <div class="flex-shrink-0 w-14 h-14 bg-primary-200 rounded-lg flex flex-col items-center justify-center">
                                            <x-heroicon-o-arrow-path class="w-6 h-6 text-primary-700" />
                                        </div>

                                        <!-- Series Info -->
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-2 mb-1 flex-wrap">
                                                <h3 class="font-semibold text-primary-900 truncate">{{ $series->title }}</h3>
                                                <x-ui.badge variant="info" size="sm">
                                                    {{ $item['count'] }} {{ Str::plural('booking', $item['count']) }}
                                                </x-ui.badge>
                                                @if($series->status === 'active')
                                                    <x-ui.badge variant="success" size="sm">Active Series</x-ui.badge>
                                                @elseif($series->status === 'cancelled')
                                                    <x-ui.badge variant="danger" size="sm">Cancelled</x-ui.badge>
                                                @endif
                                            </div>
                                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-primary-600">
                                                <span class="flex items-center gap-1">
                                                    <x-heroicon-o-building-office class="w-4 h-4" />
                                                    {{ $series->room?->name }}
                                                </span>
                                                <span class="flex items-center gap-1">
                                                    <x-heroicon-o-calendar class="w-4 h-4" />
                                                    {{ $series->frequency->label() }}
                                                </span>
                                                <span class="flex items-center gap-1">
                                                    <x-heroicon-o-clock class="w-4 h-4" />
                                                    {{ \Carbon\Carbon::parse($series->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($series->end_time)->format('g:i A') }}
                                                </span>
                                                @if($item['next_date'])
                                                    <span class="flex items-center gap-1 text-primary-500">
                                                        Next: {{ $item['next_date'] }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Expand/Collapse -->
                                    <div class="flex items-center gap-3">
                                        @if($item['upcoming_count'] > 0 && $series->status === 'active')
                                            <button 
                                                wire:click.stop="confirmCancelSeries({{ $series->id }})"
                                                class="text-xs text-red-600 hover:text-red-700 hover:underline"
                                            >
                                                Cancel Series
                                            </button>
                                        @endif
                                        <x-heroicon-o-chevron-down class="w-5 h-5 text-primary-400 transition-transform duration-200 {{ $isExpanded ? 'rotate-180' : '' }}" />
                                    </div>
                                </div>
                            </div>

                            {{-- Expanded Bookings (Lazy Loaded) --}}
                            @if($isExpanded)
                                <div 
                                    class="border-t border-primary-100 bg-white"
                                    x-data="seriesBookings({{ $series->id }}, {{ $item['count'] }})"
                                    x-init="loadBookings()"
                                >
                                    {{-- Loading State --}}
                                    <template x-if="loading">
                                        <div class="p-4 flex items-center justify-center gap-2 text-primary-500">
                                            <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            <span class="text-sm">Loading bookings...</span>
                                        </div>
                                    </template>

                                    {{-- Bookings List --}}
                                    <template x-if="!loading">
                                        <div>
                                            <template x-for="(booking, index) in visibleBookings" :key="booking.id">
                                                <div 
                                                    @click="$wire.viewBooking(booking.id)"
                                                    class="group pl-8 pr-4 py-3 hover:bg-primary-50 cursor-pointer transition-all duration-200 border-b border-primary-50 last:border-b-0"
                                                >
                                                    <div class="flex items-center justify-between gap-4">
                                                        <div class="flex items-center gap-3 min-w-0 flex-1">
                                                            <!-- Small Date -->
                                                            <div class="flex-shrink-0 w-10 h-10 bg-primary-100 rounded flex flex-col items-center justify-center">
                                                                <span class="text-[10px] font-medium text-primary-500 uppercase" x-text="booking.month"></span>
                                                                <span class="text-sm font-bold text-primary-900" x-text="booking.day"></span>
                                                            </div>
                                                            <div class="min-w-0">
                                                                <p class="text-sm font-medium text-primary-800" x-text="booking.date_formatted"></p>
                                                                <p class="text-xs text-primary-500">
                                                                    <span x-text="booking.start_formatted"></span> - <span x-text="booking.end_formatted"></span>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center gap-2">
                                                            <span 
                                                                class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium"
                                                                :class="{
                                                                    'bg-green-100 text-green-800': booking.status_color === 'success',
                                                                    'bg-yellow-100 text-yellow-800': booking.status_color === 'warning',
                                                                    'bg-red-100 text-red-800': booking.status_color === 'danger',
                                                                    'bg-gray-100 text-gray-800': !['success', 'warning', 'danger'].includes(booking.status_color)
                                                                }"
                                                                x-text="booking.status_label"
                                                            ></span>
                                                            <svg class="w-4 h-4 text-primary-400 transition-transform duration-200 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>

                                            {{-- Show More / Show Less Button --}}
                                            <template x-if="bookings.length > limit">
                                                <div class="px-4 py-3 bg-primary-50/50 border-t border-primary-100">
                                                    <button 
                                                        @click.stop="showAll = !showAll"
                                                        class="w-full flex items-center justify-center gap-2 text-sm font-medium text-primary-600 hover:text-primary-800 transition-colors"
                                                    >
                                                        <template x-if="!showAll">
                                                            <span class="flex items-center gap-1">
                                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                                                </svg>
                                                                Show <span x-text="bookings.length - limit"></span> more bookings
                                                            </span>
                                                        </template>
                                                        <template x-if="showAll">
                                                            <span class="flex items-center gap-1">
                                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5" />
                                                                </svg>
                                                                Show less
                                                            </span>
                                                        </template>
                                                    </button>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>

            <x-ui.table-footer :paginator="$groupedBookings" :perPage="$perPage" />
        @endif
    </x-ui.card>


    <!-- Booking Detail Modal -->
    @if($selectedBooking)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-data x-on:keydown.escape.window="$wire.closeModal()">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div wire:click="closeModal" class="fixed inset-0 bg-black/50 transition-opacity"></div>

            <div class="relative bg-white rounded-xl shadow-xl max-w-lg w-full mx-auto z-10 max-h-[90vh] flex flex-col text-left">
                <div class="p-6 overflow-y-auto">
                    <div class="flex items-start justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-semibold text-primary-900">{{ $selectedBooking['title'] }}</h3>
                            <p class="text-sm text-primary-500">{{ $selectedBooking['date'] }}</p>
                        </div>
                        <button wire:click="closeModal" class="text-primary-400 hover:text-primary-600 transition-colors">
                            <x-heroicon-o-x-mark class="w-6 h-6" />
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <x-heroicon-o-clock class="w-4 h-4 text-primary-600" />
                            </div>
                            <div>
                                <p class="text-xs font-medium text-primary-500 mb-0.5">Time</p>
                                <p class="text-sm font-medium text-primary-900">{{ $selectedBooking['start'] }} - {{ $selectedBooking['end'] }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <x-heroicon-o-building-office class="w-4 h-4 text-primary-600" />
                            </div>
                            <div>
                                <p class="text-xs font-medium text-primary-500 mb-0.5">Room</p>
                                <p class="text-sm font-medium text-primary-900">{{ $selectedBooking['room'] ?? 'N/A' }}</p>
                                @if($selectedBooking['building'])
                                    <p class="text-xs text-primary-500">{{ $selectedBooking['building'] }}</p>
                                @endif
                            </div>
                        </div>

                        @if($selectedBooking['course'])
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <x-heroicon-o-book-open class="w-4 h-4 text-primary-600" />
                            </div>
                            <div>
                                <p class="text-xs font-medium text-primary-500 mb-0.5">Course</p>
                                <p class="text-sm font-medium text-primary-900">{{ $selectedBooking['course'] }} - {{ $selectedBooking['section'] }}</p>
                            </div>
                        </div>
                        @endif

                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <x-heroicon-o-check-circle class="w-4 h-4 text-primary-600" />
                            </div>
                            <div>
                                <p class="text-xs font-medium text-primary-500 mb-0.5">Status</p>
                                <x-ui.badge 
                                    variant="{{ $selectedBooking['status'] === 'confirmed' ? 'success' : ($selectedBooking['status'] === 'pending' ? 'warning' : 'danger') }}"
                                    icon="{{ $selectedBooking['status'] === 'confirmed' ? 'check' : ($selectedBooking['status'] === 'pending' ? 'clock' : 'x') }}"
                                >
                                    {{ ucfirst($selectedBooking['status']) }}
                                </x-ui.badge>
                            </div>
                        </div>

                        @if($selectedBooking['is_recurring'])
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <x-heroicon-o-arrow-path class="w-4 h-4 text-primary-600" />
                            </div>
                            <div>
                                <p class="text-xs font-medium text-primary-500 mb-0.5">Type</p>
                                <p class="text-sm font-medium text-primary-900">Part of Recurring Series</p>
                            </div>
                        </div>
                        @endif

                        @if($selectedBooking['notes'])
                        <div class="col-span-1 sm:col-span-2 pt-4 border-t border-primary-100 mt-2">
                            <p class="text-xs font-medium text-primary-500 mb-2">Notes</p>
                            <div class="bg-primary-50 rounded-lg p-3 text-sm text-primary-700">
                                {{ $selectedBooking['notes'] }}
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="mt-6 flex gap-3">
                        @if($selectedBooking['can_cancel'])
                            <button 
                                wire:click="confirmCancel({{ $selectedBooking['id'] }})"
                                class="btn btn-danger btn-md flex-1"
                            >
                                Cancel This Booking
                            </button>
                        @endif
                        <button wire:click="closeModal" class="btn btn-outline btn-md flex-1">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Cancel Single Booking Modal -->
    @if($showCancelModal)
    <div class="fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-data x-on:keydown.escape.window="$wire.closeCancelModal()">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div wire:click="closeCancelModal" class="fixed inset-0 bg-black/50 transition-opacity"></div>

            <div class="relative bg-white rounded-xl shadow-xl max-w-sm w-full mx-auto z-10 p-6">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <x-heroicon-o-exclamation-triangle class="w-6 h-6 text-red-600" />
                </div>
                <h3 class="text-lg font-semibold text-primary-900 mb-2">Cancel Booking?</h3>
                <p class="text-sm text-primary-600 mb-6">Are you sure you want to cancel this booking? This action cannot be undone.</p>
                <div class="flex gap-3">
                    <button wire:click="closeCancelModal" class="btn btn-outline btn-md flex-1">Keep Booking</button>
                    <button wire:click="cancelBooking" class="btn btn-danger btn-md flex-1">Yes, Cancel</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Cancel Series Modal -->
    @if($showCancelSeriesModal)
    <div class="fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-data x-on:keydown.escape.window="$wire.closeCancelSeriesModal()">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div wire:click="closeCancelSeriesModal" class="fixed inset-0 bg-black/50 transition-opacity"></div>

            <div class="relative bg-white rounded-xl shadow-xl max-w-sm w-full mx-auto z-10 p-6">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <x-heroicon-o-exclamation-triangle class="w-6 h-6 text-red-600" />
                </div>
                <h3 class="text-lg font-semibold text-primary-900 mb-2">Cancel Entire Series?</h3>
                <p class="text-sm text-primary-600 mb-6">This will cancel all future bookings in this recurring series. Past bookings will not be affected. This action cannot be undone.</p>
                <div class="flex gap-3">
                    <button wire:click="closeCancelSeriesModal" class="btn btn-outline btn-md flex-1">Keep Series</button>
                    <button wire:click="cancelSeries" class="btn btn-danger btn-md flex-1">Cancel All</button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@script
<script>
    Alpine.data('seriesBookings', (seriesId, totalCount) => ({
        bookings: [],
        loading: true,
        showAll: false,
        limit: 5,
        
        get visibleBookings() {
            return this.showAll ? this.bookings : this.bookings.slice(0, this.limit);
        },
        
        async loadBookings() {
            this.loading = true;
            try {
                const result = await $wire.getSeriesBookings(seriesId);
                this.bookings = result;
            } catch (error) {
                console.error('Failed to load bookings:', error);
            } finally {
                this.loading = false;
            }
        }
    }));
</script>
@endscript
