<div>
    <!-- Page Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">New Booking</h1>
            <p class="text-primary-600">Create a new room booking</p>
        </div>
        <a href="{{ route('schedule') }}" class="btn btn-outline btn-md" wire:navigate>
            <x-heroicon-o-arrow-uturn-left class="w-5 h-5" />
            Back to Schedule
        </a>
    </div>

    <!-- Booking Form -->
    <form wire:submit="save">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Form -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Information -->
                <x-ui.card>
                    <x-ui.card-header>
                        <h2 class="card-title">Booking Details</h2>
                    </x-ui.card-header>
                    <x-ui.card-body>
                        <div class="space-y-4">
                            <!-- User Selection (Admin Only) -->
                            @if($isAdmin)
                            <x-ui.form-group label="Book for User" for="user_id" :error="$errors->first('user_id')" helper="Select a user to create booking on their behalf">
                                <x-ui.searchable-select 
                                    wire:model="user_id" 
                                    :options="array_merge([['value' => '', 'label' => 'Myself', 'description' => 'Create booking for yourself']], $userOptions)"
                                    placeholder="Select a user"
                                    search-placeholder="Search users..."
                                    :error="$errors->has('user_id')"
                                />
                            </x-ui.form-group>
                            @endif

                            <!-- Title -->
                            <x-ui.form-group label="Booking Title" for="title" required :error="$errors->first('title')">
                                <x-ui.input 
                                    wire:model="title" 
                                    id="title" 
                                    placeholder="e.g., Team Meeting, CS101 Lecture"
                                    :error="$errors->has('title')"
                                />
                            </x-ui.form-group>

                            <!-- Building Selection -->
                            <x-ui.form-group label="Building" for="building_id" :error="$errors->first('building_id')">
                                <x-ui.searchable-select 
                                    wire:model.live="building_id" 
                                    :options="array_merge([['value' => '', 'label' => 'All Buildings', 'description' => 'Show rooms from all buildings']], $buildingOptions)"
                                    placeholder="Select a building"
                                    search-placeholder="Search buildings..."
                                    :error="$errors->has('building_id')"
                                />
                            </x-ui.form-group>

                            <!-- Room Selection -->
                            <x-ui.form-group label="Room" for="room_id" required :error="$errors->first('room_id')">
                                <x-ui.searchable-select 
                                    wire:model.live="room_id" 
                                    :options="$roomOptions"
                                    placeholder="{{ $building_id ? 'Select a room' : 'Select a building first or choose from all rooms' }}"
                                    search-placeholder="Search rooms..."
                                    :error="$errors->has('room_id')"
                                    empty-message="{{ $building_id ? 'No rooms found in this building' : 'No rooms available' }}"
                                />
                            </x-ui.form-group>

                            <!-- Course Section (Optional) -->
                            @if($courseSections->isNotEmpty())
                            <x-ui.form-group label="Course Section" for="course_section_id" :error="$errors->first('course_section_id')" helper="Optional - Link this booking to a course">
                                <x-ui.searchable-select 
                                    wire:model="course_section_id" 
                                    :options="array_merge([['value' => '', 'label' => 'No course (general booking)', 'description' => '']], $courseSectionOptions)"
                                    placeholder="Select a course section"
                                    search-placeholder="Search courses..."
                                    :error="$errors->has('course_section_id')"
                                />
                            </x-ui.form-group>
                            @endif
                        </div>
                    </x-ui.card-body>
                </x-ui.card>

                <!-- Date & Time -->
                <x-ui.card>
                    <x-ui.card-header>
                        <h2 class="card-title">Date & Time</h2>
                    </x-ui.card-header>
                    <x-ui.card-body>
                        <div class="space-y-4">
                            <!-- Date -->
                            <x-ui.form-group label="Date" for="date" required :error="$errors->first('date')">
                                <x-ui.datepicker 
                                    wire:model.live="date" 
                                    id="date"
                                    placeholder="Select date"
                                    :error="$errors->has('date')"
                                />
                            </x-ui.form-group>

                            <!-- Time Range -->
                            <div class="grid grid-cols-2 gap-4">
                                <x-ui.form-group label="Start Time" for="start_time" required :error="$errors->first('start_time')">
                                    <x-ui.timepicker 
                                        wire:model.live="start_time" 
                                        id="start_time"
                                        placeholder="Start time"
                                        :error="$errors->has('start_time')"
                                    />
                                </x-ui.form-group>

                                <x-ui.form-group label="End Time" for="end_time" required :error="$errors->first('end_time')">
                                    <x-ui.timepicker 
                                        wire:model.live="end_time" 
                                        id="end_time"
                                        placeholder="End time"
                                        :error="$errors->has('end_time')"
                                    />
                                </x-ui.form-group>
                            </div>

                            <!-- Conflict Warning -->
                            @if($conflictMessage)
                                <x-ui.alert variant="warning">
                                    <x-heroicon-o-exclamation-triangle class="w-5 h-5" />
                                    {{ $conflictMessage }}
                                </x-ui.alert>
                            @endif
                        </div>
                    </x-ui.card-body>
                </x-ui.card>

                <!-- Recurring Options -->
                <x-ui.card>
                    <x-ui.card-header>
                        <div class="flex items-center justify-between">
                            <h2 class="card-title">Recurring Booking</h2>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input 
                                    type="checkbox" 
                                    wire:model.live="isRecurring"
                                    class="w-4 h-4 rounded border-primary-300 text-primary-600 focus:ring-primary-500"
                                >
                                <span class="text-sm text-primary-600">Enable recurring</span>
                            </label>
                        </div>
                    </x-ui.card-header>
                    @if($isRecurring)
                    <x-ui.card-body>
                        <div class="space-y-4">
                            <!-- End Date -->
                            <x-ui.form-group label="Repeat Until" for="end_date" required :error="$errors->first('end_date')">
                                <x-ui.datepicker 
                                    wire:model="end_date" 
                                    id="end_date"
                                    placeholder="Select end date"
                                    :error="$errors->has('end_date')"
                                />
                            </x-ui.form-group>

                            <!-- Frequency -->
                            <x-ui.form-group label="Frequency" for="frequency" required :error="$errors->first('frequency')">
                                <x-ui.select 
                                    wire:model.live="frequency" 
                                    id="frequency"
                                    :error="$errors->has('frequency')"
                                >
                                    <option value="daily">Daily</option>
                                    <option value="weekly">Weekly</option>
                                </x-ui.select>
                            </x-ui.form-group>

                            <!-- Days of Week (for weekly) -->
                            @if($frequency === 'weekly')
                            <x-ui.form-group label="Repeat On" :error="$errors->first('repeat_on')">
                                <div class="flex flex-wrap gap-2">
                                    @foreach(['1' => 'Mon', '2' => 'Tue', '3' => 'Wed', '4' => 'Thu', '5' => 'Fri', '6' => 'Sat', '7' => 'Sun'] as $value => $label)
                                        <label class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg border cursor-pointer transition-colors {{ in_array($value, $repeat_on) ? 'bg-primary-100 border-primary-500 text-primary-700' : 'border-primary-200 hover:bg-primary-50' }}">
                                            <input 
                                                type="checkbox" 
                                                wire:model.live="repeat_on"
                                                value="{{ $value }}"
                                                class="sr-only"
                                            >
                                            <span class="text-sm font-medium">{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </x-ui.form-group>
                            @endif
                        </div>
                    </x-ui.card-body>
                    @endif
                </x-ui.card>

                <!-- Notes -->
                <x-ui.card>
                    <x-ui.card-header>
                        <h2 class="card-title">Additional Notes</h2>
                    </x-ui.card-header>
                    <x-ui.card-body>
                        <x-ui.form-group :error="$errors->first('notes')">
                            <x-ui.textarea 
                                wire:model="notes" 
                                id="notes"
                                placeholder="Any special requirements or notes..."
                                rows="3"
                                :error="$errors->has('notes')"
                            />
                        </x-ui.form-group>
                    </x-ui.card-body>
                </x-ui.card>
            </div>

            <!-- Sidebar -->
            <div class="lg:sticky lg:top-24 space-y-6 self-start">
                <!-- Room Preview -->
                @if($room_id)
                    @php $selectedRoom = $rooms->find($room_id); @endphp
                    @if($selectedRoom)
                    <x-ui.card class="overflow-hidden">
                        @if($selectedRoom->image_url)
                            <x-ui.image-lightbox :src="$selectedRoom->image_url" :alt="$selectedRoom->name">
                                <div class="h-32 overflow-hidden">
                                    <img src="{{ $selectedRoom->image_url }}" alt="{{ $selectedRoom->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                </div>
                            </x-ui.image-lightbox>
                        @endif
                        <x-ui.card-header>
                            <h2 class="card-title">Selected Room</h2>
                        </x-ui.card-header>
                        <x-ui.card-body>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-lg font-semibold text-primary-900">{{ $selectedRoom->name }}</p>
                                    @if($selectedRoom->building)
                                        <p class="text-sm text-primary-500">{{ $selectedRoom->building->name }}</p>
                                    @endif
                                </div>
                                
                                <div class="flex items-center gap-4 text-sm">
                                    <div class="flex items-center gap-1.5 text-primary-600">
                                        <x-heroicon-o-user-group class="w-4 h-4" />
                                        <span>{{ $selectedRoom->capacity }} seats</span>
                                    </div>
                                    @if($selectedRoom->type)
                                    <x-ui.badge variant="primary">{{ $selectedRoom->type }}</x-ui.badge>
                                    @endif
                                </div>

                                @if($selectedRoom->description)
                                    <p class="text-sm text-primary-600">{{ $selectedRoom->description }}</p>
                                @endif

                                @if($selectedRoom->resource_tags)
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($selectedRoom->resource_tags as $tag)
                                            <x-ui.badge variant="secondary" size="sm">{{ $tag }}</x-ui.badge>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </x-ui.card-body>
                    </x-ui.card>
                    @endif
                @endif

                <!-- Booking Summary -->
                <x-ui.card>
                    <x-ui.card-header>
                        <h2 class="card-title">Booking Summary</h2>
                    </x-ui.card-header>
                    <x-ui.card-body>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-primary-500">Date</span>
                                <span class="font-medium text-primary-900">
                                    {{ $date ? \Carbon\Carbon::parse($date)->format('M j, Y') : '-' }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-primary-500">Time</span>
                                <span class="font-medium text-primary-900">
                                    @if($start_time && $end_time)
                                        {{ \Carbon\Carbon::parse($start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($end_time)->format('g:i A') }}
                                    @else
                                        -
                                    @endif
                                </span>
                            </div>
                            @if($isRecurring)
                            <div class="flex justify-between">
                                <span class="text-primary-500">Recurring</span>
                                <span class="font-medium text-primary-900">{{ ucfirst($frequency) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-primary-500">Until</span>
                                <span class="font-medium text-primary-900">
                                    {{ $end_date ? \Carbon\Carbon::parse($end_date)->format('M j, Y') : '-' }}
                                </span>
                            </div>
                            @endif
                            <div class="flex justify-between">
                                <span class="text-primary-500">Status</span>
                                <x-ui.badge variant="{{ $isAdmin ? 'success' : 'warning' }}">
                                    {{ $isAdmin ? 'Auto-confirmed' : 'Pending approval' }}
                                </x-ui.badge>
                            </div>
                        </div>
                    </x-ui.card-body>
                    <x-ui.card-footer>
                        <div class="flex gap-3">
                            <button 
                                type="submit" 
                                class="btn btn-primary btn-md flex-1"
                                wire:loading.attr="disabled"
                                @if($conflictMessage) disabled @endif
                            >
                                <span wire:loading.remove wire:target="save">Create Booking</span>
                                <span wire:loading wire:target="save">
                                    <span class="spinner spinner-sm"></span>
                                    Creating...
                                </span>
                            </button>
                        </div>
                    </x-ui.card-footer>
                </x-ui.card>
            </div>
        </div>
    </form>
</div>
