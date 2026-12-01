<div>
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-primary-900">Profile</h1>
        <p class="text-primary-600">Manage your account settings</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Profile Information -->
            <x-ui.card>
                <x-ui.card-header>
                    <h2 class="card-title">Profile Information</h2>
                    <p class="card-subtitle">Update your account details</p>
                </x-ui.card-header>
                <x-ui.card-body>
                    <form wire:submit="updateProfile" class="space-y-6">
                        <!-- Avatar Upload - Centered at top -->
                        <div class="flex flex-col items-center pb-6 border-b border-primary-100">
                            <div class="relative group mb-4">
                                <x-ui.avatar 
                                    :src="$avatarPreview ?? $user->avatar_url" 
                                    :initials="$user->initials" 
                                    size="2xl"
                                    :alt="$user->full_name"
                                    class="ring-4 ring-primary-100"
                                />
                                <!-- Upload overlay -->
                                <label 
                                    for="avatar" 
                                    class="absolute inset-0 flex items-center justify-center bg-black/50 rounded-full opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer"
                                >
                                    <x-heroicon-o-camera class="w-8 h-8 text-white" />
                                </label>
                                <input 
                                    type="file" 
                                    wire:model="avatar" 
                                    id="avatar"
                                    accept="image/*"
                                    class="hidden"
                                />
                            </div>
                            <p class="text-sm text-primary-600 font-medium">{{ $user->full_name }}</p>
                            <p class="text-xs text-primary-400">Hover over photo to change</p>
                            
                            <div class="flex items-center gap-2 mt-3">
                                @if($user->avatar)
                                    <button type="button" wire:click="removeAvatar" class="btn btn-outline btn-sm text-red-600 border-red-200 hover:bg-red-50">
                                        <x-heroicon-o-trash class="w-4 h-4" />
                                        Remove
                                    </button>
                                @endif
                                <div wire:loading wire:target="avatar" class="flex items-center gap-2 text-sm text-primary-500">
                                    <span class="spinner spinner-sm"></span>
                                    Uploading...
                                </div>
                            </div>
                            @error('avatar')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Form Fields -->
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <x-ui.form-group label="First Name" for="first_name" required :error="$errors->first('first_name')">
                                    <x-ui.input 
                                        wire:model="first_name" 
                                        id="first_name"
                                        :error="$errors->has('first_name')"
                                    />
                                </x-ui.form-group>

                                <x-ui.form-group label="Middle Name" for="middle_name" :error="$errors->first('middle_name')">
                                    <x-ui.input 
                                        wire:model="middle_name" 
                                        id="middle_name"
                                        :error="$errors->has('middle_name')"
                                    />
                                </x-ui.form-group>

                                <x-ui.form-group label="Last Name" for="last_name" required :error="$errors->first('last_name')">
                                    <x-ui.input 
                                        wire:model="last_name" 
                                        id="last_name"
                                        :error="$errors->has('last_name')"
                                    />
                                </x-ui.form-group>
                            </div>

                            <x-ui.form-group label="Email Address" for="email">
                                <x-ui.input 
                                    type="email"
                                    wire:model="email" 
                                    id="email"
                                    disabled
                                />
                                <p class="helper-text">Email cannot be changed. Contact an administrator if needed.</p>
                            </x-ui.form-group>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <x-ui.form-group label="Phone Number" for="phone" :error="$errors->first('phone')">
                                    <x-ui.input 
                                        type="tel"
                                        wire:model="phone" 
                                        id="phone"
                                        placeholder="(123) 456-7890"
                                        :error="$errors->has('phone')"
                                    />
                                </x-ui.form-group>

                                <x-ui.form-group label="Department" for="department_id" :error="$errors->first('department_id')">
                                    <x-ui.searchable-select
                                        wire:model="department_id"
                                        :options="$departmentOptions"
                                        placeholder="Select Department"
                                        searchPlaceholder="Search departments..."
                                    />
                                </x-ui.form-group>
                            </div>
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="submit" class="btn btn-primary btn-md" wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="updateProfile">Save Changes</span>
                                <span wire:loading wire:target="updateProfile">
                                    <span class="spinner spinner-sm"></span>
                                    Saving...
                                </span>
                            </button>
                        </div>
                    </form>
                </x-ui.card-body>
            </x-ui.card>

            <!-- Change Password -->
            <x-ui.card>
                <x-ui.card-header>
                    <h2 class="card-title">Change Password</h2>
                    <p class="card-subtitle">Ensure your account uses a strong password</p>
                </x-ui.card-header>
                <x-ui.card-body>
                    <form wire:submit="updatePassword" class="space-y-4">
                        <x-ui.form-group label="Current Password" for="current_password" required :error="$errors->first('current_password')">
                            <x-ui.password-input 
                                wire:model="current_password" 
                                id="current_password"
                                :error="$errors->has('current_password')"
                            />
                        </x-ui.form-group>

                        <x-ui.form-group label="New Password" for="new_password" required :error="$errors->first('new_password')">
                            <x-ui.password-input 
                                wire:model="new_password" 
                                id="new_password"
                                :error="$errors->has('new_password')"
                            />
                        </x-ui.form-group>

                        <!-- Password Requirements -->
                        <p class="text-xs text-primary-500 -mt-3">
                            {{ \App\Rules\PasswordRules::requirements() }}
                        </p>

                        <x-ui.form-group label="Confirm New Password" for="new_password_confirmation" required :error="$errors->first('new_password_confirmation')">
                            <x-ui.password-input 
                                wire:model="new_password_confirmation" 
                                id="new_password_confirmation"
                                :error="$errors->has('new_password_confirmation')"
                            />
                        </x-ui.form-group>

                        <div class="flex justify-end pt-2">
                            <button type="submit" class="btn btn-primary btn-md" wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="updatePassword">Update Password</span>
                                <span wire:loading wire:target="updatePassword">
                                    <span class="spinner spinner-sm"></span>
                                    Updating...
                                </span>
                            </button>
                        </div>
                    </form>
                </x-ui.card-body>
            </x-ui.card>

            <!-- Admin: System Overview -->
            @if($isAdmin)
            <x-ui.card>
                <x-ui.card-header>
                    <h2 class="card-title">System Overview</h2>
                    <p class="card-subtitle">Quick view of system statistics</p>
                </x-ui.card-header>
                <x-ui.card-body>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        <div class="bg-primary-50 rounded-lg p-4 text-center transition-all duration-200 hover:shadow-md hover:-translate-y-1 cursor-default">
                            <p class="text-2xl font-bold text-primary-900">{{ $adminStats['total_users'] }}</p>
                            <p class="text-sm text-primary-600">Total Users</p>
                        </div>
                        <div class="bg-primary-50 rounded-lg p-4 text-center transition-all duration-200 hover:shadow-md hover:-translate-y-1 cursor-default">
                            <p class="text-2xl font-bold text-primary-900">{{ $adminStats['total_instructors'] }}</p>
                            <p class="text-sm text-primary-600">Instructors</p>
                        </div>
                        <div class="bg-primary-50 rounded-lg p-4 text-center transition-all duration-200 hover:shadow-md hover:-translate-y-1 cursor-default">
                            <p class="text-2xl font-bold text-primary-900">{{ $adminStats['total_rooms'] }}</p>
                            <p class="text-sm text-primary-600">Active Rooms</p>
                        </div>
                        <div class="bg-primary-50 rounded-lg p-4 text-center transition-all duration-200 hover:shadow-md hover:-translate-y-1 cursor-default">
                            <p class="text-2xl font-bold text-primary-900">{{ $adminStats['total_buildings'] }}</p>
                            <p class="text-sm text-primary-600">Buildings</p>
                        </div>
                        <div class="bg-yellow-50 rounded-lg p-4 text-center transition-all duration-200 hover:shadow-md hover:-translate-y-1 cursor-default">
                            <p class="text-2xl font-bold text-yellow-700">{{ $adminStats['pending_bookings'] }}</p>
                            <p class="text-sm text-yellow-600">Pending Approval</p>
                        </div>
                        <div class="bg-green-50 rounded-lg p-4 text-center transition-all duration-200 hover:shadow-md hover:-translate-y-1 cursor-default">
                            <p class="text-2xl font-bold text-green-700">{{ $adminStats['today_bookings'] }}</p>
                            <p class="text-sm text-green-600">Today's Bookings</p>
                        </div>
                    </div>
                </x-ui.card-body>
            </x-ui.card>
            @endif

            <!-- Instructor: My Courses -->
            @if(!$isAdmin && count($instructorData['course_sections'] ?? []) > 0)
            <x-ui.card>
                <x-ui.card-header>
                    <h2 class="card-title">My Course Sections</h2>
                    <p class="card-subtitle">Current term assignments</p>
                </x-ui.card-header>
                <div class="divide-y divide-primary-100">
                    @foreach($instructorData['course_sections'] as $section)
                        <div class="p-4 flex items-center justify-between transition-all duration-200 hover:bg-primary-50 hover:pl-5">
                            <div>
                                <p class="font-medium text-primary-900">{{ $section->course->code }} - {{ $section->section_code }}</p>
                                <p class="text-sm text-primary-500">{{ $section->course->name }}</p>
                            </div>
                            <x-ui.badge variant="secondary">{{ $section->term->name }}</x-ui.badge>
                        </div>
                    @endforeach
                </div>
            </x-ui.card>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- User Card -->
            <x-ui.card>
                <x-ui.card-body>
                    <div class="text-center">
                        <x-ui.avatar 
                            :src="$user->avatar_url" 
                            :initials="$user->initials" 
                            size="xl"
                            :alt="$user->full_name"
                            class="mx-auto mb-4"
                        />
                        <h3 class="font-semibold text-primary-900">{{ $user->full_name }}</h3>
                        <p class="text-sm text-primary-500">{{ $user->email }}</p>
                        <x-ui.badge variant="{{ $isAdmin ? 'primary' : 'secondary' }}" class="mt-2">
                            {{ $isAdmin ? 'Administrator' : 'Instructor' }}
                        </x-ui.badge>
                    </div>

                    <div class="divider"></div>

                    <div class="space-y-3 text-sm">
                        @if($user->department)
                            <div class="flex items-center gap-2 text-primary-600">
                                <x-heroicon-o-building-office-2 class="w-4 h-4" />
                                {{ $user->department->name }}
                            </div>
                        @endif
                        @if($user->phone)
                            <div class="flex items-center gap-2 text-primary-600">
                                <x-heroicon-o-phone class="w-4 h-4" />
                                {{ $user->phone }}
                            </div>
                        @endif
                        <div class="flex items-center gap-2 text-primary-600">
                            <x-heroicon-o-calendar class="w-4 h-4" />
                            Joined {{ $user->created_at->format('M Y') }}
                        </div>
                    </div>
                </x-ui.card-body>
            </x-ui.card>

            <!-- Booking Statistics -->
            <x-ui.card>
                <x-ui.card-header>
                    <h2 class="card-title">{{ $isAdmin ? 'My Booking Stats' : 'Booking Statistics' }}</h2>
                </x-ui.card-header>
                <x-ui.card-body>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-primary-600">Total Bookings</span>
                            <span class="font-semibold text-primary-900">{{ $stats['total_bookings'] }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-primary-600">Upcoming</span>
                            <span class="font-semibold text-primary-900">{{ $stats['upcoming_bookings'] }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-primary-600">This Month</span>
                            <span class="font-semibold text-primary-900">{{ $stats['this_month'] }}</span>
                        </div>
                        @if(!$isAdmin)
                            <div class="divider !my-2"></div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-yellow-600">Pending Approval</span>
                                <span class="font-semibold text-yellow-700">{{ $instructorData['pending_bookings'] ?? 0 }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-red-600">Cancelled</span>
                                <span class="font-semibold text-red-700">{{ $instructorData['cancelled_bookings'] ?? 0 }}</span>
                            </div>
                        @endif
                    </div>
                </x-ui.card-body>
            </x-ui.card>

            <!-- Recent Activity -->
            <x-ui.card>
                <x-ui.card-header>
                    <h2 class="card-title">Recent Bookings</h2>
                </x-ui.card-header>
                @if($recentBookings->isEmpty())
                    <x-ui.card-body>
                        <p class="text-sm text-primary-500 text-center py-4">No bookings yet</p>
                    </x-ui.card-body>
                @else
                    <div class="divide-y divide-primary-100">
                        @foreach($recentBookings as $booking)
                            <div class="px-4 py-3 transition-all duration-200 hover:bg-primary-50 hover:pl-5 cursor-pointer">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0 flex-1">
                                        <p class="font-medium text-primary-900 text-sm truncate">{{ $booking->title }}</p>
                                        <p class="text-xs text-primary-500">
                                            {{ $booking->room?->name }} • {{ $booking->start_time->format('M j, g:i A') }}
                                        </p>
                                    </div>
                                    <x-ui.badge 
                                        variant="{{ $booking->status->color() }}" 
                                        size="sm"
                                    >
                                        {{ $booking->status->label() }}
                                    </x-ui.badge>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <x-ui.card-footer>
                        <a href="{{ route('bookings.index') }}" class="text-sm text-primary-600 hover:text-primary-800" wire:navigate>
                            View all bookings →
                        </a>
                    </x-ui.card-footer>
                @endif
            </x-ui.card>

            <!-- Quick Actions -->
            <x-ui.card>
                <x-ui.card-header>
                    <h2 class="card-title">Quick Actions</h2>
                </x-ui.card-header>
                <x-ui.card-body>
                    <div class="space-y-2">
                        <a href="{{ route('bookings.create') }}" class="btn btn-outline btn-md w-full justify-start" wire:navigate>
                            <x-heroicon-o-plus class="w-5 h-5" />
                            New Booking
                        </a>
                        <a href="{{ route('rooms.index') }}" class="btn btn-outline btn-md w-full justify-start" wire:navigate>
                            <x-heroicon-o-building-office class="w-5 h-5" />
                            Browse Rooms
                        </a>
                        <a href="{{ route('schedule') }}" class="btn btn-outline btn-md w-full justify-start" wire:navigate>
                            <x-heroicon-o-calendar class="w-5 h-5" />
                            View Schedule
                        </a>
                    </div>
                </x-ui.card-body>
            </x-ui.card>
        </div>
    </div>
</div>
