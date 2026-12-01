@props([
    'subtitle' => 'Room Scheduling System',
])

<div 
    x-data="{ mobileMenuOpen: false }" 
    x-effect="document.body.classList.toggle('overflow-hidden', mobileMenuOpen)"
    @keydown.escape.window="mobileMenuOpen = false"
    class="sticky top-0 z-40"
>
    <nav class="bg-white border-b border-primary-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-primary-600 rounded-lg flex items-center justify-center">
                        <x-heroicon-o-building-library class="w-6 h-6 text-white" />
                    </div>
                    <div>
                        <span class="text-xl font-bold text-primary-900">RSS</span>
                        <span class="text-xs text-primary-500 block -mt-1">{{ $subtitle }}</span>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden sm:flex items-center gap-6">
                    <a href="/" class="text-primary-600 hover:text-primary-900 transition-colors {{ request()->is('/') ? 'text-primary-900 font-medium' : '' }}">
                        Home
                    </a>
                    <a href="/buildings/directory" class="text-primary-600 hover:text-primary-900 transition-colors {{ request()->is('buildings/directory') ? 'text-primary-900 font-medium' : '' }}">
                        Buildings
                    </a>
                    <a href="/rooms/directory" class="text-primary-600 hover:text-primary-900 transition-colors {{ request()->is('rooms/directory') ? 'text-primary-900 font-medium' : '' }}">
                        Rooms
                    </a>
                    <a href="/schedule/public" class="text-primary-600 hover:text-primary-900 transition-colors {{ request()->is('schedule/public') ? 'text-primary-900 font-medium' : '' }}">
                        Schedule
                    </a>
                </div>

                <!-- Right Side: Auth Button + Mobile Menu Toggle -->
                <div class="flex items-center gap-3">
                    <x-ui.button variant="primary" size="sm" href="/login">
                        Sign In
                    </x-ui.button>
                    
                    <!-- Mobile Menu Button (hidden on sm and up) -->
                    <div class="sm:hidden">
                        <x-ui.button 
                            variant="ghost" 
                            size="sm" 
                            icon 
                            @click="mobileMenuOpen = !mobileMenuOpen"
                        >
                            <x-heroicon-o-bars-3 x-show="!mobileMenuOpen" class="w-6 h-6" />
                            <x-heroicon-o-x-mark x-show="mobileMenuOpen" x-cloak class="w-6 h-6" />
                        </x-ui.button>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Sidebar Overlay -->
    <div 
        x-show="mobileMenuOpen" 
        x-transition:enter="transition-opacity ease-linear duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/50 z-40 sm:hidden"
        @click="mobileMenuOpen = false"
        x-cloak
    ></div>

    <!-- Mobile Sidebar -->
    <aside 
        x-show="mobileMenuOpen"
        x-transition:enter="transition ease-in-out duration-300 transform"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in-out duration-300 transform"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed inset-y-0 right-0 z-50 w-64 bg-white border-l border-primary-200 sm:hidden"
        x-cloak
    >
        <div class="flex flex-col h-full">
            <!-- Sidebar Header -->
            <div class="flex items-center justify-between px-4 py-4 border-b border-primary-200">
                <span class="text-lg font-semibold text-primary-900">Menu</span>
                <x-ui.button variant="ghost" size="sm" icon @click="mobileMenuOpen = false">
                    <x-heroicon-o-x-mark class="w-5 h-5" />
                </x-ui.button>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <x-navigation.sidebar-link href="/" icon="home" :active="request()->is('/')">
                    Home
                </x-navigation.sidebar-link>
                <x-navigation.sidebar-link href="/buildings/directory" icon="building" :active="request()->is('buildings/directory')">
                    Buildings
                </x-navigation.sidebar-link>
                <x-navigation.sidebar-link href="/rooms/directory" icon="door" :active="request()->is('rooms/directory')">
                    Rooms
                </x-navigation.sidebar-link>
                <x-navigation.sidebar-link href="/schedule/public" icon="calendar" :active="request()->is('schedule/public')">
                    Schedule
                </x-navigation.sidebar-link>
            </nav>

            <!-- Sign In Button -->
            <div class="px-4 py-4 border-t border-primary-200">
                <x-ui.button variant="primary" href="/login" class="w-full justify-center">
                    <x-heroicon-o-arrow-right-on-rectangle class="w-5 h-5" />
                    Sign In
                </x-ui.button>
            </div>
        </div>
    </aside>
</div>
