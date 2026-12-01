@props(['breadcrumbs' => []])

@php
    $user = auth()->user();
    $themeSwitcherEnabled = config('app.theme_switcher_enabled', false);
@endphp

<header class="bg-white border-b border-primary-200 sticky top-0 z-30">
    <div class="flex items-center justify-between px-6 py-4">
        <!-- Left Side: Mobile Menu + Breadcrumbs -->
        <div class="flex items-center gap-4">
            <!-- Mobile Menu Button -->
            <button 
                @click="sidebarOpen = !sidebarOpen"
                class="lg:hidden p-2 rounded-lg text-primary-600 hover:bg-primary-100"
            >
                <x-heroicon-o-bars-3 class="w-6 h-6" />
            </button>

            <!-- Breadcrumbs -->
            <div class="hidden sm:block">
                <x-navigation.breadcrumbs :items="$breadcrumbs" />
            </div>
        </div>

        <!-- Right Side -->
        <div class="flex items-center gap-4">
            @if($themeSwitcherEnabled)
            <!-- Theme Switcher Dropdown -->
            <x-ui.theme-dropdown />
            @endif
            <!-- User Dropdown (Livewire for reactive updates) -->
            <livewire:navigation.user-dropdown />
        </div>
    </div>
</header>
