@php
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
<body class="min-h-screen bg-primary-50">
    {{ $slot }}
    @livewireScripts
    <x-toaster-hub />
</body>
</html>
