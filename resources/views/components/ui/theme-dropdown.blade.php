@props(['position' => 'right'])

@php
    $themes = app(\App\Services\ThemeService::class)->getThemesArray();
    $defaultTheme = app(\App\Services\ThemeService::class)->getDefaultTheme();
@endphp

<div 
    x-data="{ 
        open: false,
        closeTimeout: null,
        currentTheme: window.themeUtils?.getTheme() || '{{ $defaultTheme }}',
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
        },
        setTheme(themeId) {
            if (window.themeUtils) {
                window.themeUtils.setTheme(themeId);
                this.currentTheme = themeId;
            }
            this.open = false;
        },
        cycleTheme() {
            if (window.themeUtils) {
                window.themeUtils.nextTheme();
            }
        }
    }"
    x-init="window.addEventListener('theme-changed', (e) => { currentTheme = e.detail.theme; })"
    class="relative"
    @mouseenter="openDropdown()"
    @mouseleave="closeDropdown()"
    @keydown.escape.window="open = false"
>
    <!-- Trigger Button -->
    <x-ui.tooltip text="Change Theme" position="bottom">
        <button 
            @click="toggle()"
            class="relative p-2 rounded-lg text-primary-600 hover:bg-primary-100 hover:text-primary-700 transition-all duration-200 group"
        >
            <x-heroicon-o-paint-brush class="w-5 h-5 transition-transform group-hover:rotate-12" />
            <!-- Active theme indicator dot -->
            <span class="absolute -top-0.5 -right-0.5 w-2.5 h-2.5 rounded-full border-2 border-white shadow-sm" :style="'background-color: ' + (window.themeUtils?.getAvailableThemes()?.find(t => t.id === currentTheme)?.color || '#706c93')"></span>
        </button>
    </x-ui.tooltip>

    <!-- Theme Dropdown -->
    <div 
        x-show="open" 
        x-cloak
        @click.away="open = false"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95 translate-y-1"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-1"
        class="absolute {{ $position === 'left' ? 'left-0' : 'right-0' }} mt-2 w-64 bg-white rounded-xl shadow-xl border border-primary-200 overflow-hidden z-50"
    >
        <!-- Header -->
        <div class="px-4 py-3 border-b border-primary-100 bg-gradient-to-r from-primary-50 to-primary-100/50">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-primary-700 uppercase tracking-wider">Theme</p>
                <x-ui.tooltip text="Next theme" position="bottom">
                    <button 
                        @click="cycleTheme()"
                        class="p-1 rounded-md text-primary-500 hover:text-primary-700 hover:bg-primary-200/50 transition-colors"
                    >
                        <x-heroicon-o-arrow-path class="w-4 h-4" />
                    </button>
                </x-ui.tooltip>
            </div>
        </div>

        <!-- Theme Grid -->
        <div class="max-h-[240px] overflow-y-auto scrollbar-thin p-3">
            <div class="grid grid-cols-4 gap-2">
                @foreach($themes as $theme)
                    <x-ui.tooltip text="{{ $theme['name'] }}" position="top">
                        <button 
                            @click="setTheme('{{ $theme['id'] }}')"
                            class="group relative flex flex-col items-center gap-1 p-2 rounded-lg transition-all duration-200 hover:bg-primary-50"
                            :class="currentTheme === '{{ $theme['id'] }}' ? 'bg-primary-100 ring-2 ring-primary-500 ring-offset-1' : ''"
                        >
                            <!-- Color Circle -->
                            <div 
                                class="w-9 h-9 rounded-full shadow-md ring-1 ring-black/5 transition-all duration-200 group-hover:scale-110 group-hover:shadow-lg flex items-center justify-center"
                                style="background-color: {{ $theme['color'] }}"
                            >
                                <!-- Checkmark for selected -->
                                <x-heroicon-s-check 
                                    x-show="currentTheme === '{{ $theme['id'] }}'"
                                    x-transition:enter="transition ease-out duration-150"
                                    x-transition:enter-start="opacity-0 scale-50"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    class="w-5 h-5 text-white drop-shadow"
                                />
                            </div>
                            <!-- Theme Name -->
                            <span class="text-[9px] font-medium text-primary-600 text-center leading-tight truncate w-full group-hover:text-primary-800">
                                {{ Str::before($theme['name'], ' ') }}
                            </span>
                        </button>
                    </x-ui.tooltip>
                @endforeach
            </div>
        </div>

        <!-- Footer -->
        <div class="px-4 py-2.5 border-t border-primary-100 bg-primary-50/50">
            <a 
                href="{{ route('settings.theme') }}" 
                class="text-xs text-primary-500 hover:text-primary-700 flex items-center justify-between transition-colors group"
            >
                <span>All theme options</span>
                <x-heroicon-o-chevron-right class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" />
            </a>
        </div>
    </div>
</div>
