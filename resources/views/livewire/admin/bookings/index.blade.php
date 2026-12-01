<div class="min-w-0">
    <!-- Page Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">All Bookings</h1>
            <p class="text-primary-600">Manage and review all room bookings</p>
        </div>
        <a href="{{ route('bookings.create') }}" class="btn btn-primary btn-md" wire:navigate>
            <x-heroicon-o-plus class="w-5 h-5" />
            New Booking
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <x-ui.stats-card title="Total Bookings" :value="$this->stats()['total']" color="primary" size="compact">
            <x-slot:icon>
                <x-heroicon-o-calendar class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Pending" :value="$this->stats()['pending']" color="warning" size="compact">
            <x-slot:icon>
                <x-heroicon-o-clock class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Confirmed" :value="$this->stats()['confirmed']" color="success" size="compact">
            <x-slot:icon>
                <x-heroicon-o-check-circle class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Today" :value="$this->stats()['today']" color="info" size="compact">
            <x-slot:icon>
                <x-heroicon-o-calendar-days class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>
    </div>

    <!-- Filters -->
    <x-ui.card class="mb-6">
        <x-ui.card-body>
            <div class="flex flex-col gap-4">
                <!-- Search and Date Range -->
                <div class="flex flex-col lg:flex-row lg:items-center gap-4">
                    <div class="flex-1">
                        <x-form.search-input 
                            wire:model.live.debounce.300ms="search"
                            placeholder="Search bookings, rooms, users..."
                            class="w-full"
                        />
                    </div>

                    <!-- Date Range Filter -->
                    <div class="w-full lg:w-auto overflow-x-auto -mx-1 px-1 shrink-0">
                        <div class="flex rounded-lg border border-primary-200 overflow-hidden min-w-max lg:w-auto">
                            <button 
                                wire:click="$set('dateRange', 'upcoming')"
                                class="flex-1 lg:flex-initial px-3 py-2 text-sm font-medium whitespace-nowrap {{ $dateRange === 'upcoming' ? 'bg-primary-600 text-white' : 'bg-white text-primary-600 hover:bg-primary-50' }}"
                            >Upcoming</button>
                            <button 
                                wire:click="$set('dateRange', 'today')"
                                class="flex-1 lg:flex-initial px-3 py-2 text-sm font-medium border-l border-primary-200 whitespace-nowrap {{ $dateRange === 'today' ? 'bg-primary-600 text-white' : 'bg-white text-primary-600 hover:bg-primary-50' }}"
                            >Today</button>
                            <button 
                                wire:click="$set('dateRange', 'week')"
                                class="flex-1 lg:flex-initial px-3 py-2 text-sm font-medium border-l border-primary-200 whitespace-nowrap {{ $dateRange === 'week' ? 'bg-primary-600 text-white' : 'bg-white text-primary-600 hover:bg-primary-50' }}"
                            >This Week</button>
                            <button 
                                wire:click="$set('dateRange', 'past')"
                                class="flex-1 lg:flex-initial px-3 py-2 text-sm font-medium border-l border-primary-200 whitespace-nowrap {{ $dateRange === 'past' ? 'bg-primary-600 text-white' : 'bg-white text-primary-600 hover:bg-primary-50' }}"
                            >Past</button>
                            <button 
                                wire:click="$set('dateRange', 'all')"
                                class="flex-1 lg:flex-initial px-3 py-2 text-sm font-medium border-l border-primary-200 whitespace-nowrap {{ $dateRange === 'all' ? 'bg-primary-600 text-white' : 'bg-white text-primary-600 hover:bg-primary-50' }}"
                            >All</button>
                        </div>
                    </div>
                </div>

                <!-- Additional Filters -->
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 flex-1">
                        <select wire:model.live="status" class="input input-md select w-full">
                            <option value="">All Statuses</option>
                            @foreach($statuses as $s)
                                <option value="{{ $s->value }}">{{ $s->label() }}</option>
                            @endforeach
                        </select>

                        <x-ui.searchable-select
                            wire:model.live="buildingId"
                            placeholder="All Buildings"
                            searchPlaceholder="Search buildings..."
                            :options="$this->buildings()->map(fn($b) => ['value' => $b->id, 'label' => $b->name, 'description' => $b->code])->prepend(['value' => '', 'label' => 'All Buildings'])->toArray()"
                        />

                        <x-ui.searchable-select
                            wire:model.live="userId"
                            placeholder="All Users"
                            searchPlaceholder="Search users..."
                            :options="$this->users()->map(fn($u) => ['value' => $u->id, 'label' => $u->full_name, 'description' => $u->email])->prepend(['value' => '', 'label' => 'All Users'])->toArray()"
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


    <!-- Bookings Table -->
    <x-ui.card class="overflow-hidden">
        @if($bookings->isEmpty())
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <x-heroicon-o-calendar class="w-8 h-8 text-primary-400" />
                </div>
                <h3 class="text-lg font-semibold text-primary-900 mb-1">No bookings found</h3>
                <p class="text-primary-500">Try adjusting your search or filters</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table min-w-[1000px]">
                    <thead>
                        <tr>
                            <x-ui.table-header class="w-[60px]">No.</x-ui.table-header>
                            <x-ui.table-header sortable field="title" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('title')" class="w-[220px]">
                                Booking
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="user" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('user')" class="w-[160px]">
                                User
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="room" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('room')" class="w-[150px]">
                                Room
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="date" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('date')" class="w-[180px]">
                                Date & Time
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="status" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault()" wire:click="sort('status')" class="w-[110px]">
                                Status
                            </x-ui.table-header>
                            <x-ui.table-header class="w-[100px]">Actions</x-ui.table-header>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $booking)
                            <tr class="hover:bg-primary-50">
                                <td class="text-center text-primary-500 text-sm">{{ $bookings->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-primary-100 rounded-lg flex flex-col items-center justify-center flex-shrink-0">
                                            <span class="text-[10px] font-medium text-primary-500 uppercase leading-none">{{ $booking->start_time->format('M') }}</span>
                                            <span class="text-sm font-bold text-primary-900 leading-none">{{ $booking->start_time->format('j') }}</span>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-medium text-primary-900 truncate max-w-[160px]">{{ $booking->title }}</p>
                                            @if($booking->courseSection)
                                                <p class="text-xs text-primary-500">{{ $booking->courseSection->course->code }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <x-ui.avatar 
                                            :src="$booking->user?->avatar_url" 
                                            :initials="$booking->user?->initials ?? 'U'" 
                                            size="sm"
                                            :alt="$booking->user?->full_name ?? 'User'"
                                        />
                                        <div class="min-w-0">
                                            <p class="text-sm font-medium text-primary-900 truncate max-w-[100px]">{{ $booking->user?->full_name ?? 'Unknown' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-primary-900 truncate max-w-[130px]">{{ $booking->room?->name ?? 'N/A' }}</p>
                                        <p class="text-xs text-primary-500">{{ $booking->room?->building?->code }}</p>
                                    </div>
                                </td>
                                <td>
                                    <div class="whitespace-nowrap">
                                        <p class="text-sm text-primary-900">{{ $booking->start_time->format('M j, Y') }}</p>
                                        <p class="text-xs text-primary-500">{{ $booking->start_time->format('g:i A') }} - {{ $booking->end_time->format('g:i A') }}</p>
                                    </div>
                                </td>
                                <td>
                                    <x-ui.badge variant="{{ $booking->status->color() }}" icon="{{ $booking->status->icon() }}">
                                        {{ $booking->status->label() }}
                                    </x-ui.badge>
                                </td>
                                <td>
                                    <div class="flex items-center gap-1">
                                        @if($showTrashed)
                                            {{-- Trashed view actions --}}
                                            <x-ui.tooltip text="Restore booking">
                                                <button 
                                                    wire:click="openRestoreModal({{ $booking->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon text-success-600 hover:bg-success-50"
                                                >
                                                    <x-heroicon-o-arrow-uturn-left class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                            <x-ui.tooltip text="Delete permanently">
                                                <button 
                                                    wire:click="openForceDeleteModal({{ $booking->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon text-red-600 hover:bg-red-50"
                                                >
                                                    <x-heroicon-o-exclamation-triangle class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                        @else
                                            {{-- Normal view actions --}}
                                            @if($booking->status->value === 'pending')
                                                <x-ui.tooltip text="Confirm booking">
                                                    <button 
                                                        wire:click="confirmBooking({{ $booking->id }})"
                                                        class="btn btn-ghost btn-sm btn-icon text-green-600 hover:bg-green-50"
                                                    >
                                                        <x-heroicon-o-check-circle class="w-4 h-4" />
                                                    </button>
                                                </x-ui.tooltip>
                                            @endif
                                            <x-ui.tooltip text="View details">
                                                <button 
                                                    wire:click="viewBooking({{ $booking->id }})"
                                                    class="btn btn-ghost btn-sm btn-icon"
                                                >
                                                    <x-heroicon-o-eye class="w-4 h-4" />
                                                </button>
                                            </x-ui.tooltip>
                                            @if($booking->status->value !== 'cancelled')
                                                <x-ui.tooltip text="Cancel booking">
                                                    <button 
                                                        wire:click="cancelBooking({{ $booking->id }})"
                                                        class="btn btn-ghost btn-sm btn-icon text-red-600 hover:bg-red-50"
                                                    >
                                                        <x-heroicon-o-x-mark class="w-4 h-4" />
                                                    </button>
                                                </x-ui.tooltip>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-ui.table-footer :paginator="$bookings" :perPage="$perPage" />
        @endif
    </x-ui.card>


    <!-- Booking Detail Modal -->
    @if($selectedBooking)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-data x-on:keydown.escape.window="$wire.closeModal()">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div wire:click="closeModal" class="fixed inset-0 bg-black/50 transition-opacity"></div>

            <div class="relative bg-white rounded-xl shadow-xl max-w-lg w-full mx-auto z-10 max-h-[90vh] flex flex-col">
                <div class="p-6 overflow-y-auto">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-primary-900">{{ $selectedBooking['title'] }}</h3>
                            <p class="text-sm text-primary-500">{{ $selectedBooking['date'] }}</p>
                        </div>
                        <button wire:click="closeModal" class="text-primary-400 hover:text-primary-600">
                            <x-heroicon-o-x-mark class="w-6 h-6" />
                        </button>
                    </div>

                    <div class="space-y-3">
                        <!-- User -->
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center">
                                <x-heroicon-o-user class="w-4 h-4 text-primary-600" />
                            </div>
                            <div>
                                <p class="text-xs text-primary-500">Booked By</p>
                                <p class="font-medium text-primary-900">{{ $selectedBooking['user'] }}</p>
                                <p class="text-xs text-primary-500">{{ $selectedBooking['user_email'] }}</p>
                            </div>
                        </div>

                        <!-- Time -->
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center">
                                <x-heroicon-o-clock class="w-4 h-4 text-primary-600" />
                            </div>
                            <div>
                                <p class="text-xs text-primary-500">Time</p>
                                <p class="font-medium text-primary-900">{{ $selectedBooking['start'] }} - {{ $selectedBooking['end'] }}</p>
                            </div>
                        </div>

                        <!-- Room -->
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center">
                                <x-heroicon-o-building-office class="w-4 h-4 text-primary-600" />
                            </div>
                            <div>
                                <p class="text-xs text-primary-500">Room</p>
                                <p class="font-medium text-primary-900">{{ $selectedBooking['room'] ?? 'N/A' }}</p>
                                @if($selectedBooking['building'])
                                    <p class="text-xs text-primary-500">{{ $selectedBooking['building'] }}</p>
                                @endif
                            </div>
                        </div>

                        @if($selectedBooking['course'])
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center">
                                <x-heroicon-o-book-open class="w-4 h-4 text-primary-600" />
                            </div>
                            <div>
                                <p class="text-xs text-primary-500">Course</p>
                                <p class="font-medium text-primary-900">{{ $selectedBooking['course'] }} - {{ $selectedBooking['section'] }}</p>
                            </div>
                        </div>
                        @endif

                        <!-- Status -->
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center">
                                <x-heroicon-o-check-circle class="w-4 h-4 text-primary-600" />
                            </div>
                            <div>
                                <p class="text-xs text-primary-500">Status</p>
                                <x-ui.badge 
                                    variant="{{ $selectedBooking['status_color'] }}"
                                    icon="{{ $selectedBooking['status'] === 'confirmed' ? 'check' : ($selectedBooking['status'] === 'pending' ? 'clock' : 'x') }}"
                                >
                                    {{ $selectedBooking['status_label'] }}
                                </x-ui.badge>
                            </div>
                        </div>

                        @if($selectedBooking['is_recurring'])
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center">
                                <x-heroicon-o-arrow-path class="w-4 h-4 text-primary-600" />
                            </div>
                            <div>
                                <p class="text-xs text-primary-500">Type</p>
                                <p class="font-medium text-primary-900">Recurring Booking</p>
                            </div>
                        </div>
                        @endif

                        <!-- Created Info -->
                        <div class="pt-3 border-t border-primary-200">
                            <p class="text-xs text-primary-500">
                                Created {{ $selectedBooking['created_at'] }}
                                @if($selectedBooking['created_by'])
                                    by {{ $selectedBooking['created_by'] }}
                                @endif
                            </p>
                        </div>

                        @if($selectedBooking['notes'])
                        <div class="pt-3 border-t border-primary-200">
                            <p class="text-xs text-primary-500 mb-1">Notes</p>
                            <p class="text-sm text-primary-700">{{ $selectedBooking['notes'] }}</p>
                        </div>
                        @endif
                    </div>

                    <div class="mt-6 flex gap-3">
                        @if($selectedBooking['can_modify'])
                            @if($selectedBooking['status'] === 'pending')
                                <button 
                                    wire:click="confirmBooking({{ $selectedBooking['id'] }})"
                                    class="btn btn-success btn-md flex-1"
                                >
                                    Confirm
                                </button>
                            @endif
                            <button 
                                wire:click="cancelBooking({{ $selectedBooking['id'] }})"
                                class="btn btn-danger btn-md flex-1"
                            >
                                Cancel Booking
                            </button>
                        @endif
                        <button wire:click="closeModal" class="btn btn-outline btn-md flex-1">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Status Update Confirmation Modal -->
    @if($showStatusModal)
    <div class="fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-data x-on:keydown.escape.window="$wire.closeStatusModal()">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div wire:click="closeStatusModal" class="fixed inset-0 bg-black/50 transition-opacity"></div>

            <div class="relative bg-white rounded-xl shadow-xl max-w-sm w-full mx-auto z-10 p-6">
                <div class="w-12 h-12 {{ $newStatus === 'confirmed' ? 'bg-green-100' : 'bg-red-100' }} rounded-full flex items-center justify-center mx-auto mb-4">
                    @if($newStatus === 'confirmed')
                        <x-heroicon-o-check-circle class="w-6 h-6 text-green-600" />
                    @else
                        <x-heroicon-o-exclamation-triangle class="w-6 h-6 text-red-600" />
                    @endif
                </div>
                <h3 class="text-lg font-semibold text-primary-900 mb-2">
                    {{ $newStatus === 'confirmed' ? 'Confirm Booking?' : 'Cancel Booking?' }}
                </h3>
                <p class="text-sm text-primary-600 mb-6">
                    @if($newStatus === 'confirmed')
                        Are you sure you want to confirm this booking? The user will be notified.
                    @else
                        Are you sure you want to cancel this booking? This action cannot be undone.
                    @endif
                </p>
                <div class="flex gap-3">
                    <button wire:click="closeStatusModal" class="btn btn-outline btn-md flex-1">Go Back</button>
                    <button 
                        wire:click="updateStatus" 
                        class="btn {{ $newStatus === 'confirmed' ? 'btn-success' : 'btn-danger' }} btn-md flex-1"
                        wire:loading.attr="disabled"
                    >
                        <span wire:loading.remove wire:target="updateStatus">
                            {{ $newStatus === 'confirmed' ? 'Yes, Confirm' : 'Yes, Cancel' }}
                        </span>
                        <span wire:loading wire:target="updateStatus">
                            <span class="spinner spinner-sm"></span>
                        </span>
                    </button>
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
        modelLabel="Booking"
    />
</div>
