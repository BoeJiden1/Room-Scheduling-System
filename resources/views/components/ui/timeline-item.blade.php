@props([
    'icon' => null,
    'color' => 'primary',     // primary, success, warning, danger, info
    'title' => null,
    'time' => null,
    'last' => false,
])

@php
    $colors = [
        'primary' => 'bg-primary-600',
        'success' => 'bg-green-500',
        'warning' => 'bg-amber-500',
        'danger' => 'bg-red-500',
        'info' => 'bg-blue-500',
    ];
    $dotColor = $colors[$color] ?? $colors['primary'];
    
    $iconBgColors = [
        'primary' => 'bg-primary-100 text-primary-600',
        'success' => 'bg-green-100 text-green-600',
        'warning' => 'bg-amber-100 text-amber-600',
        'danger' => 'bg-red-100 text-red-600',
        'info' => 'bg-blue-100 text-blue-600',
    ];
    $iconBgColor = $iconBgColors[$color] ?? $iconBgColors['primary'];
@endphp

<div class="relative pl-8 pb-8 {{ $last ? 'pb-0' : '' }}">
    <!-- Line -->
    @unless($last)
    <div class="absolute left-[11px] top-6 bottom-0 w-0.5 bg-primary-200"></div>
    @endunless
    
    <!-- Dot/Icon -->
    @if($icon)
        <div class="absolute left-0 top-0 w-6 h-6 rounded-full {{ $iconBgColor }} flex items-center justify-center">
            <x-dynamic-component :component="'heroicon-o-' . $icon" class="w-3.5 h-3.5" />
        </div>
    @else
        <div class="absolute left-[7px] top-1.5 w-3 h-3 rounded-full {{ $dotColor }} ring-4 ring-white"></div>
    @endif
    
    <!-- Content -->
    <div class="min-w-0">
        @if($title || $time)
        <div class="flex items-center gap-2 mb-1">
            @if($title)
                <h4 class="text-sm font-medium text-primary-900">{{ $title }}</h4>
            @endif
            @if($time)
                <span class="text-xs text-primary-400">{{ $time }}</span>
            @endif
        </div>
        @endif
        
        <div class="text-sm text-primary-600">
            {{ $slot }}
        </div>
    </div>
</div>
