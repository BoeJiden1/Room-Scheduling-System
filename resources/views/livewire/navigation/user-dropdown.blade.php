<div 
    x-data="{ 
        open: false,
        closeTimeout: null,
        openDropdown() {
            if (window.matchMedia('(hover: hover)').matches) {
                clearTimeout(this.closeTimeout);
                this.open = true;
            }
        },
        closeDropdown() {
            if (window.matchMedia('(hover: hover)').matches) {
                this.closeTimeout = setTimeout(() => {
                    this.open = false;
                }, 150);
            }
        },
        toggle() {
            this.open = !this.open;
        }
    }" 
    class="relative"
    @mouseenter="openDropdown()"
    @mouseleave="closeDropdown()"
    @keydown.escape.window="open = false"
>
    <button 
        @click="toggle()"
        class="flex items-center gap-2 p-2 rounded-lg hover:bg-primary-100 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
        aria-haspopup="true"
        :aria-expanded="open"
    >
        <x-ui.avatar 
            :src="$avatarUrl" 
            :initials="$initials ?? 'U'" 
            size="sm"
            :alt="$fullName ?? 'User'"
        />
        <span class="hidden sm:block text-sm font-medium text-primary-700">
            {{ $fullName ?? 'User' }}
        </span>
        <x-heroicon-o-chevron-down class="w-4 h-4 text-primary-500 transition-transform duration-200" ::class="open ? 'rotate-180' : ''" />
    </button>

    <!-- Dropdown Menu -->
    <div 
        x-show="open" 
        x-cloak
        @click.away="open = false"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-primary-200 py-2 z-50"
        role="menu"
    >
        <!-- User Info Header -->
        <div class="px-4 py-3 border-b border-primary-100">
            <div class="flex items-center gap-3">
                <x-ui.avatar 
                    :src="$avatarUrl" 
                    :initials="$initials ?? 'U'" 
                    size="md"
                    :alt="$fullName ?? 'User'"
                    class="ring-2 ring-primary-100"
                />
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-primary-900 truncate">{{ $fullName }}</p>
                    <p class="text-xs text-primary-500 truncate">{{ $email }}</p>
                    @if($role)
                    <x-user.role-badge :role="$role" class="mt-1" />
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        @if($upcomingBookings > 0)
        <div class="px-4 py-2 border-b border-primary-100">
            <a href="/bookings" wire:navigate class="flex items-center justify-between text-sm text-primary-600 hover:text-primary-900 transition-colors">
                <span class="flex items-center gap-2">
                    <x-heroicon-o-calendar class="w-4 h-4" />
                    Upcoming Bookings
                </span>
                <span class="bg-primary-100 text-primary-700 px-2 py-0.5 rounded-full text-xs font-medium">
                    {{ $upcomingBookings }}
                </span>
            </a>
        </div>
        @endif
        
        <!-- Menu Items -->
        <div class="py-1">
            <a 
                href="/profile" 
                wire:navigate
                class="flex items-center gap-3 px-4 py-2 text-sm text-primary-700 hover:bg-primary-50 transition-colors"
                role="menuitem"
            >
                <x-heroicon-o-user-circle class="w-5 h-5 text-primary-500" />
                <span>Profile Settings</span>
            </a>

            <a 
                href="/bookings" 
                wire:navigate
                class="flex items-center gap-3 px-4 py-2 text-sm text-primary-700 hover:bg-primary-50 transition-colors"
                role="menuitem"
            >
                <x-heroicon-o-calendar class="w-5 h-5 text-primary-500" />
                <span>My Bookings</span>
            </a>

            <a 
                href="/schedule" 
                wire:navigate
                class="flex items-center gap-3 px-4 py-2 text-sm text-primary-700 hover:bg-primary-50 transition-colors"
                role="menuitem"
            >
                <x-heroicon-o-clock class="w-5 h-5 text-primary-500" />
                <span>View Schedule</span>
            </a>
        </div>

        <!-- Sign Out -->
        <div class="border-t border-primary-100 pt-1 mt-1">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button 
                    type="submit" 
                    class="flex items-center gap-3 w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors"
                    role="menuitem"
                >
                    <x-heroicon-o-arrow-right-on-rectangle class="w-5 h-5" />
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </div>
</div>
