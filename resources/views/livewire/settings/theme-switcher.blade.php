@php
    $themeService = app(\App\Services\ThemeService::class);
    $defaultTheme = $themeService->getDefaultTheme();
@endphp

<div 
    x-data="{ 
        currentTheme: window.themeUtils?.getTheme() || '{{ $defaultTheme }}',
        setTheme(themeId) {
            if (window.themeUtils) {
                window.themeUtils.setTheme(themeId);
                this.currentTheme = themeId;
            }
        }
    }"
    x-init="
        window.addEventListener('theme-changed', (e) => {
            currentTheme = e.detail.theme;
        });
    "
>
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-primary-900">Theme Switcher</h1>
        <p class="text-primary-600 mt-1">Customize the look and feel of your application</p>
    </div>

    <!-- Theme Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($themes as $theme)
            <button
                type="button"
                @click="setTheme('{{ $theme['id'] }}')"
                class="relative p-4 rounded-xl border-2 transition-all duration-200 text-left hover:shadow-lg"
                :class="currentTheme === '{{ $theme['id'] }}' 
                    ? 'border-primary-500 bg-primary-50 ring-2 ring-primary-500/20' 
                    : 'border-primary-200 bg-white hover:border-primary-300'"
            >
                <!-- Selected indicator -->
                <div 
                    x-show="currentTheme === '{{ $theme['id'] }}'"
                    class="absolute top-3 right-3"
                >
                    <x-heroicon-s-check-circle class="w-6 h-6 text-primary-600" />
                </div>

                <!-- Color preview -->
                <div class="flex items-center gap-3 mb-3">
                    <div 
                        class="w-12 h-12 rounded-lg shadow-inner flex items-center justify-center"
                        style="background-color: {{ $theme['color'] }}"
                    >
                        <x-heroicon-o-paint-brush class="w-6 h-6 text-white" />
                    </div>
                    <div>
                        <h3 class="font-semibold text-primary-900">{{ $theme['name'] }}</h3>
                        <p class="text-sm text-primary-500">{{ $theme['description'] ?? '' }}</p>
                    </div>
                </div>

                <!-- Color swatches preview -->
                <div class="flex gap-1">
                    @php
                        $swatches = $themeService->getThemeSwatches($theme['id']);
                    @endphp
                    @foreach($swatches as $swatch)
                        <div 
                            class="flex-1 h-6 first:rounded-l-md last:rounded-r-md"
                            style="background-color: {{ $swatch }}"
                        ></div>
                    @endforeach
                </div>
            </button>
        @endforeach
    </div>

    <!-- Quick Toggle Section -->
    <div class="mt-8 p-4 bg-white rounded-xl border border-primary-200">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-semibold text-primary-900">Quick Theme Toggle</h3>
                <p class="text-sm text-primary-500">Cycle through all available themes</p>
            </div>
            <button
                type="button"
                @click="window.themeUtils?.nextTheme()"
                class="btn btn-primary btn-md"
            >
                <x-heroicon-o-arrow-path class="w-5 h-5" />
                Next Theme
            </button>
        </div>
    </div>

    <!-- Info Card -->
    <div class="mt-6 p-4 bg-primary-50 rounded-xl border border-primary-200">
        <div class="flex gap-3">
            <x-heroicon-o-information-circle class="w-5 h-5 text-primary-600 flex-shrink-0 mt-0.5" />
            <div>
                <p class="text-sm text-primary-700">
                    Your theme preference is saved locally in your browser and will persist across sessions.
                </p>
            </div>
        </div>
    </div>
</div>
