@php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin();
    $themeSwitcherEnabled = config('app.theme_switcher_enabled', false);
    
    // Get counts for badges
    $myBookingsCount = $user ? \App\Models\Booking::where('user_id', $user->id)
        ->where('start_time', '>=', now())
        ->count() : 0;
    
    $pendingBookingsCount = $isAdmin ? \App\Models\Booking::where('status', 'pending')->count() : 0;
@endphp

<aside 
    class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-primary-200 transform transition-transform duration-300 -translate-x-full lg:translate-x-0"
    :class="{ 'translate-x-0': sidebarOpen }"
    x-data="{ 
        openSections: JSON.parse(localStorage.getItem('sidebarSections') || '{}'),
        toggle(section) {
            this.openSections[section] = !this.openSections[section];
            localStorage.setItem('sidebarSections', JSON.stringify(this.openSections));
        },
        isOpen(section) {
            return this.openSections[section] ?? true;
        }
    }"
>
    <div class="flex flex-col h-full">
        <!-- Logo -->
        <div class="flex items-center gap-3 px-6 py-5 border-b border-primary-200">
            <div class="w-10 h-10 bg-primary-600 rounded-lg flex items-center justify-center">
                <x-heroicon-o-building-library class="w-6 h-6 text-white" />
            </div>
            <div>
                <span class="text-lg font-bold text-primary-900">RSS</span>
                <span class="text-xs text-primary-500 block">Room Scheduling</span>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            <!-- Dashboard (standalone) -->
            <x-navigation.sidebar-link href="/dashboard" icon="home" :active="request()->is('dashboard')">
                Dashboard
            </x-navigation.sidebar-link>

            <!-- Scheduling Section -->
            <x-navigation.sidebar-section title="Scheduling" section="scheduling">
                <x-navigation.sidebar-link href="/schedule" icon="calendar" :active="request()->is('schedule*')">
                    Calendar
                </x-navigation.sidebar-link>
                <x-navigation.sidebar-link href="/bookings" icon="bookmark" :active="request()->is('bookings')" :badge="$myBookingsCount > 0 ? $myBookingsCount : null">
                    My Bookings
                </x-navigation.sidebar-link>
                <x-navigation.sidebar-link href="/bookings/create" icon="plus" :active="request()->is('bookings/create')">
                    New Booking
                </x-navigation.sidebar-link>
            </x-navigation.sidebar-section>

            <!-- Resources Section -->
            <x-navigation.sidebar-section title="Resources" section="resources">
                <x-navigation.sidebar-link href="/buildings" icon="building" :active="request()->is('buildings')">
                    Buildings
                </x-navigation.sidebar-link>
                <x-navigation.sidebar-link href="/rooms" icon="door" :active="request()->is('rooms')">
                    Rooms
                </x-navigation.sidebar-link>
            </x-navigation.sidebar-section>

            @if($isAdmin)
                <!-- Administration Section -->
                <x-navigation.sidebar-section title="Administration" section="admin">
                    <x-navigation.sidebar-link href="/admin/users" icon="users" :active="request()->is('admin/users*')">
                        Users
                    </x-navigation.sidebar-link>
                    <x-navigation.sidebar-link href="/admin/bookings" icon="clipboard" :active="request()->is('admin/bookings*')" :badge="$pendingBookingsCount > 0 ? $pendingBookingsCount : null" badgeVariant="warning">
                        All Bookings
                    </x-navigation.sidebar-link>
                </x-navigation.sidebar-section>

                <!-- Academic Section -->
                <x-navigation.sidebar-section title="Academic" section="academic">
                    <x-navigation.sidebar-link href="/admin/terms" icon="academic" :active="request()->is('admin/terms*')">
                        Terms
                    </x-navigation.sidebar-link>
                    <x-navigation.sidebar-link href="/admin/departments" icon="office" :active="request()->is('admin/departments*')">
                        Departments
                    </x-navigation.sidebar-link>
                    <x-navigation.sidebar-link href="/admin/courses" icon="book" :active="request()->is('admin/courses*')">
                        Courses
                    </x-navigation.sidebar-link>
                    <x-navigation.sidebar-link href="/admin/sections" icon="collection" :active="request()->is('admin/sections*')">
                        Course Sections
                    </x-navigation.sidebar-link>
                </x-navigation.sidebar-section>

                <!-- Facilities Section -->
                <x-navigation.sidebar-section title="Facilities" section="facilities">
                    <x-navigation.sidebar-link href="/admin/buildings" icon="building" :active="request()->is('admin/buildings*')">
                        Manage Buildings
                    </x-navigation.sidebar-link>
                    <x-navigation.sidebar-link href="/admin/rooms" icon="door" :active="request()->is('admin/rooms*')">
                        Manage Rooms
                    </x-navigation.sidebar-link>
                </x-navigation.sidebar-section>

                <!-- System Section -->
                <x-navigation.sidebar-section title="System" section="system">
                    <x-navigation.sidebar-link href="/admin/audit-logs" icon="document" :active="request()->is('admin/audit-logs*')">
                        Audit Logs
                    </x-navigation.sidebar-link>
                    @if($themeSwitcherEnabled)
                        <x-navigation.sidebar-link href="/settings/theme" icon="palette" :active="request()->is('settings/theme')">
                            Theme Switcher
                        </x-navigation.sidebar-link>
                    @endif
                </x-navigation.sidebar-section>
            @endif

            @if($themeSwitcherEnabled && !$isAdmin)
                <!-- Settings Section (for non-admin users) -->
                <x-navigation.sidebar-section title="Settings" section="settings">
                    <x-navigation.sidebar-link href="/settings/theme" icon="palette" :active="request()->is('settings/theme')">
                        Theme Switcher
                    </x-navigation.sidebar-link>
                </x-navigation.sidebar-section>
            @endif
        </nav>

        <!-- User Info (Livewire for reactive updates) -->
        <livewire:navigation.sidebar-user-info />
    </div>
</aside>
