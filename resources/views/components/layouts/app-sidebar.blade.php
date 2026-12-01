@php
    // Get breadcrumbs from the Livewire component if available
    $breadcrumbs = $breadcrumbs ?? [];
    $themeService = app(\App\Services\ThemeService::class);
    $defaultTheme = $themeService->getDefaultTheme();
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ \Illuminate\Support\Facades\Cookie::get('app_theme', $defaultTheme) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'RSS - Room Scheduling System' }}</title>
    <script>
        window.themeConfig = {!! $themeService->generateJsConfig() !!};
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-primary-50" x-data="{ sidebarOpen: false }" :class="{ 'overflow-hidden': sidebarOpen }">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <x-navigation.sidebar />

        <!-- Main Content -->
        <div class="flex-1 flex flex-col lg:ml-64 min-w-0">
            <!-- Top Header -->
            <x-navigation.header :breadcrumbs="$breadcrumbs" />

            <!-- Page Content -->
            <main class="flex-1 p-6 min-w-0">
                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div 
        x-show="sidebarOpen" 
        x-transition:enter="transition-opacity ease-linear duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/50 z-40 lg:hidden"
        @click="sidebarOpen = false"
    ></div>

    @livewireScripts
    <x-toaster-hub />
    @stack('scripts')
</body>
</html>
