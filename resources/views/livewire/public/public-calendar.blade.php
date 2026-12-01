<div class="min-h-screen bg-primary-50">
    <!-- Header -->
    <x-navigation.public-header subtitle="Room Schedule" />

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Page Header -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-primary-900">Room Schedule</h1>
                <p class="text-primary-600">View room availability and bookings</p>
            </div>
            <a href="/login" class="btn btn-primary btn-md">
                <x-heroicon-o-plus class="w-5 h-5" />
                Sign In to Book
            </a>
        </div>

        <!-- Calendar Controls -->
        <div class="card mb-6">
            <div class="card-body p-4 sm:p-6">
                <div class="flex flex-col gap-4">
                    <!-- Navigation & Title -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center justify-between sm:justify-start gap-2 w-full sm:w-auto">
                            <div class="flex items-center gap-2">
                                <x-ui.tooltip text="Previous {{ $view }}" position="bottom">
                                    <button wire:click="previousPeriod" class="btn btn-outline btn-sm btn-icon">
                                        <x-heroicon-o-chevron-left class="w-4 h-4" />
                                    </button>
                                </x-ui.tooltip>
                                <x-ui.tooltip text="Jump to today" position="bottom">
                                    <button wire:click="goToToday" class="btn btn-outline btn-sm">Today</button>
                                </x-ui.tooltip>
                                <x-ui.tooltip text="Next {{ $view }}" position="bottom">
                                    <button wire:click="nextPeriod" class="btn btn-outline btn-sm btn-icon">
                                        <x-heroicon-o-chevron-right class="w-4 h-4" />
                                    </button>
                                </x-ui.tooltip>
                            </div>
                            <h2 class="text-lg font-semibold text-primary-900 ml-2 sm:hidden">
                                @if($view === 'day')
                                    {{ $currentDate->format('M j') }}
                                @elseif($view === 'week')
                                    {{ $weekDays[0]->format('M j') }} - {{ $weekDays[6]->format('j') }}
                                @else
                                    {{ $currentDate->format('M Y') }}
                                @endif
                            </h2>
                        </div>
                        
                        <h2 class="hidden sm:block text-lg font-semibold text-primary-900">
                            @if($view === 'day')
                                {{ $currentDate->format('l, F j, Y') }}
                            @elseif($view === 'week')
                                {{ $weekDays[0]->format('M j') }} - {{ $weekDays[6]->format('M j, Y') }}
                            @else
                                {{ $currentDate->format('F Y') }}
                            @endif
                        </h2>
                    </div>

                    <!-- View Toggle & Filters -->
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <!-- Room Filter -->
                        <div class="w-full sm:w-56">
                            <x-ui.searchable-select 
                                wire:model.live="roomId"
                                :options="$roomOptions"
                                placeholder="All Rooms"
                                search-placeholder="Search rooms..."
                                size="sm"
                            />
                        </div>

                        <!-- View Toggle -->
                        <div class="flex rounded-lg border border-primary-200 overflow-hidden w-full sm:w-auto">
                            <x-ui.tooltip text="View single day schedule" position="bottom">
                                <button 
                                    wire:click="setView('day')" 
                                    class="flex-1 sm:flex-none px-3 py-1.5 text-sm font-medium {{ $view === 'day' ? 'bg-primary-600 text-white' : 'bg-white text-primary-600 hover:bg-primary-50' }}"
                                >Day</button>
                            </x-ui.tooltip>
                            <x-ui.tooltip text="View weekly schedule" position="bottom">
                                <button 
                                    wire:click="setView('week')" 
                                    class="flex-1 sm:flex-none px-3 py-1.5 text-sm font-medium border-x border-primary-200 {{ $view === 'week' ? 'bg-primary-600 text-white' : 'bg-white text-primary-600 hover:bg-primary-50' }}"
                                >Week</button>
                            </x-ui.tooltip>
                            <x-ui.tooltip text="View monthly overview" position="bottom">
                                <button 
                                    wire:click="setView('month')" 
                                    class="flex-1 sm:flex-none px-3 py-1.5 text-sm font-medium {{ $view === 'month' ? 'bg-primary-600 text-white' : 'bg-white text-primary-600 hover:bg-primary-50' }}"
                                >Month</button>
                            </x-ui.tooltip>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Week View -->
        @if($view === 'week')
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <div class="min-w-[800px]">
                    <!-- Header -->
                    <div class="grid grid-cols-8 border-b border-primary-200">
                        <div class="p-3 bg-primary-50 border-r border-primary-200"></div>
                        @foreach($weekDays as $day)
                            <div class="p-3 text-center border-r border-primary-200 last:border-r-0 {{ $day->isToday() ? 'bg-primary-100' : 'bg-primary-50' }}">
                                <p class="text-xs text-primary-500 uppercase">{{ $day->format('D') }}</p>
                                <p class="text-lg font-semibold {{ $day->isToday() ? 'text-primary-600' : 'text-primary-900' }}">{{ $day->format('j') }}</p>
                            </div>
                        @endforeach
                    </div>

                    <!-- Time Grid -->
                    <div class="relative">
                        @foreach($hours as $hour)
                            <div class="grid grid-cols-8 border-b border-primary-100 last:border-b-0" style="height: 60px;">
                                <div class="p-2 text-xs text-primary-500 border-r border-primary-200 bg-primary-50">
                                    {{ \Carbon\Carbon::createFromTime($hour)->format('g A') }}
                                </div>
                                @foreach($weekDays as $dayIndex => $day)
                                    <div class="border-r border-primary-100 last:border-r-0 relative {{ $day->isToday() ? 'bg-primary-50/50' : '' }}">
                                    </div>
                                @endforeach
                            </div>
                        @endforeach

                        <!-- Bookings Overlay -->
                        @foreach($bookings as $booking)
                            @php
                                $bookingDate = $booking->start_time->format('Y-m-d');
                                $dayIndex = collect($weekDays)->search(fn($d) => $d->format('Y-m-d') === $bookingDate);
                                if ($dayIndex === false) continue;
                                
                                $startHour = $booking->start_time->hour + ($booking->start_time->minute / 60);
                                $endHour = $booking->end_time->hour + ($booking->end_time->minute / 60);
                                $duration = $endHour - $startHour;
                                
                                $top = ($startHour - 7) * 60;
                                $height = $duration * 60;
                                $left = (($dayIndex + 1) / 8) * 100;
                                $width = (1 / 8) * 100;
                            @endphp
                            <x-ui.tooltip 
                                text="{{ $booking->title }} - {{ $booking->room?->name }}"
                                trigger-class="h-full w-full"
                                wrapper-class=""
                                class="absolute rounded-md p-1.5 text-xs cursor-pointer overflow-hidden transition-all hover:shadow-md bg-primary-500 text-white"
                                style="top: {{ $top }}px; height: {{ max($height, 25) }}px; left: calc({{ $left }}% + 2px); width: calc({{ $width }}% - 4px);"
                                wire:click="selectBooking({{ $booking->id }})"
                            >
                                <p class="font-medium truncate">{{ $booking->title }}</p>
                                @if($height > 30)
                                    <p class="truncate opacity-80">{{ $booking->room?->name }}</p>
                                @endif
                            </x-ui.tooltip>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Day View -->
        @if($view === 'day')
        <div class="card overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-primary-200">
                <!-- Time Column -->
                <div class="lg:col-span-1">
                    <div class="p-4 bg-primary-50 border-b border-primary-200">
                        <h3 class="font-semibold text-primary-900">{{ $currentDate->format('l') }}</h3>
                        <p class="text-2xl font-bold text-primary-600">{{ $currentDate->format('M j') }}</p>
                    </div>
                    <div class="divide-y divide-primary-100">
                        @foreach($hours as $hour)
                            <div class="p-3 text-sm text-primary-500">
                                {{ \Carbon\Carbon::createFromTime($hour)->format('g:00 A') }}
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Bookings Column -->
                <div class="lg:col-span-3 p-4">
                    <h3 class="font-semibold text-primary-900 mb-4">Bookings</h3>
                    @if($bookings->isEmpty())
                        <div class="text-center py-12">
                            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <x-heroicon-o-calendar class="w-8 h-8 text-primary-400" />
                            </div>
                            <p class="text-primary-600">No bookings for this day</p>
                            <p class="text-sm text-primary-500 mt-1">All rooms are available!</p>
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach($bookings as $booking)
                                <div 
                                    wire:click="selectBooking({{ $booking->id }})"
                                    class="flex items-center gap-4 p-4 rounded-lg cursor-pointer transition-all hover:shadow-md bg-primary-100 border-l-4 border-primary-500"
                                >
                                    <div class="flex-1">
                                        <p class="font-semibold text-primary-900">{{ $booking->title }}</p>
                                        <p class="text-sm text-primary-600">{{ $booking->room?->name }}</p>
                                        <p class="text-sm text-primary-500">
                                            {{ $booking->start_time->format('g:i A') }} - {{ $booking->end_time->format('g:i A') }}
                                        </p>
                                    </div>
                                    <x-ui.badge variant="success">Booked</x-ui.badge>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Month View -->
        @if($view === 'month')
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <div class="min-w-[800px]">
                    <!-- Month Header -->
                    <div class="grid grid-cols-7 border-b border-primary-200 bg-primary-50">
                        @foreach(['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $dayName)
                            <div class="p-3 text-center text-sm font-medium text-primary-600">{{ $dayName }}</div>
                        @endforeach
                    </div>

                    <!-- Month Grid -->
                    @php
                        $startOfMonth = $currentDate->copy()->startOfMonth();
                        $endOfMonth = $currentDate->copy()->endOfMonth();
                        $startOfCalendar = $startOfMonth->copy()->startOfWeek(Carbon\Carbon::SUNDAY);
                        $endOfCalendar = $endOfMonth->copy()->endOfWeek(Carbon\Carbon::SATURDAY);
                        $weeks = [];
                        $current = $startOfCalendar->copy();
                        while ($current <= $endOfCalendar) {
                            $week = [];
                            for ($i = 0; $i < 7; $i++) {
                                $week[] = $current->copy();
                                $current->addDay();
                            }
                            $weeks[] = $week;
                        }
                    @endphp

                    <div class="divide-y divide-primary-200">
                        @foreach($weeks as $week)
                            <div class="grid grid-cols-7 divide-x divide-primary-200">
                                @foreach($week as $day)
                                    @php
                                        $dateKey = $day->format('Y-m-d');
                                        $dayBookings = $bookingsByDate->get($dateKey, collect());
                                        $isCurrentMonth = $day->month === $currentDate->month;
                                        $isToday = $day->isToday();
                                    @endphp
                                    <div class="min-h-[100px] p-1 sm:p-2 {{ !$isCurrentMonth ? 'bg-primary-50/50' : '' }} {{ $isToday ? 'bg-primary-100' : '' }}">
                                        <p class="text-xs sm:text-sm font-medium mb-1 {{ $isToday ? 'text-primary-600' : ($isCurrentMonth ? 'text-primary-900' : 'text-primary-400') }}">
                                            {{ $day->format('j') }}
                                        </p>
                                        <div class="space-y-1">
                                            @foreach($dayBookings->take(3) as $booking)
                                                <x-ui.tooltip 
                                                    text="{{ $booking->start_time->format('g:i') }} {{ $booking->title }}"
                                                    trigger-class="truncate"
                                                    class="text-[10px] sm:text-xs p-1 rounded cursor-pointer w-full bg-primary-500 text-white"
                                                    wire:click="selectBooking({{ $booking->id }})"
                                                >
                                                    <span class="hidden sm:inline">{{ $booking->start_time->format('g:i') }}</span> {{ $booking->title }}
                                                </x-ui.tooltip>
                                            @endforeach
                                            @if($dayBookings->count() > 3)
                                                <x-ui.tooltip 
                                                    text="{{ $dayBookings->skip(3)->map(fn($b) => $b->start_time->format('g:i') . ' ' . $b->title)->join(', ') }}"
                                                    position="bottom"
                                                >
                                                    <p class="text-[10px] sm:text-xs text-primary-500 cursor-help">+{{ $dayBookings->count() - 3 }} more</p>
                                                </x-ui.tooltip>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif


        <!-- Legend -->
        <div class="mt-6 flex items-center gap-6 text-sm text-primary-600">
            <x-ui.tooltip text="Time slots that are already reserved" position="top">
                <div class="flex items-center gap-2 cursor-help">
                    <div class="w-4 h-4 rounded bg-primary-500"></div>
                    <span>Booked</span>
                </div>
            </x-ui.tooltip>
            <x-ui.tooltip text="Time slots open for booking" position="top">
                <div class="flex items-center gap-2 cursor-help">
                    <div class="w-4 h-4 rounded bg-white border border-primary-200"></div>
                    <span>Available</span>
                </div>
            </x-ui.tooltip>
        </div>

        <!-- CTA -->
        <div class="mt-8 text-center">
            <x-ui.card class="p-6 bg-gradient-to-br from-primary-50 to-primary-100 border-primary-200">
                <h3 class="text-lg font-bold text-primary-900 mb-2">Want to Book a Room?</h3>
                <p class="text-primary-600 text-sm mb-4">Sign in to your account to make reservations.</p>
                <a href="/login" class="btn btn-primary btn-sm">
                    Sign In to Book
                    <x-heroicon-o-arrow-right class="w-4 h-4" />
                </a>
            </x-ui.card>
        </div>
    </div>

    <!-- Booking Detail Modal -->
    @if($selectedBooking)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-data x-on:keydown.escape.window="$wire.closeBookingModal()">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div wire:click="closeBookingModal" class="fixed inset-0 bg-black/50 transition-opacity"></div>

            <div class="relative bg-white rounded-xl shadow-xl max-w-lg w-full mx-auto z-10 max-h-[90vh] flex flex-col text-left">
                <div class="p-4 sm:p-6 overflow-y-auto">
                    <div class="flex items-start justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-semibold text-primary-900">{{ $selectedBooking['title'] }}</h3>
                            <p class="text-sm text-primary-500">{{ $selectedBooking['start'] }} - {{ $selectedBooking['end'] }}</p>
                        </div>
                        <button wire:click="closeBookingModal" class="text-primary-400 hover:text-primary-600 transition-colors">
                            <x-heroicon-o-x-mark class="w-6 h-6" />
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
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
                                <x-ui.badge variant="success">Booked</x-ui.badge>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex gap-3">
                        <a href="/login" class="btn btn-sm btn-primary flex-1">Sign In to Book</a>
                        <button wire:click="closeBookingModal" class="btn btn-sm btn-outline flex-1">Close</button>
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
