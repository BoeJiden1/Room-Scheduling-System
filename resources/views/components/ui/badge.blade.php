@props([
    'variant' => 'primary', // primary, secondary, success, warning, danger, info
    'size' => 'md',         // sm, md, lg
    'solid' => false,
    'icon' => null,         // Icon name: check, clock, x, info, warning, etc.
])

@php
    $classes = 'badge badge-' . $variant . ' badge-' . $size;
    if ($solid) $classes .= ' badge-solid';
    
    $iconSize = match($size) {
        'sm' => 'w-3 h-3',
        'lg' => 'w-4.5 h-4.5',
        default => 'w-3.5 h-3.5',
    };
@endphp

<span {{ $attributes->merge(['class' => $classes . ' inline-flex items-center gap-1']) }}>
    @if($icon)
        @switch($icon)
            @case('check')
                <x-heroicon-s-check class="{{ $iconSize }}" />
                @break
            @case('clock')
                <x-heroicon-s-clock class="{{ $iconSize }}" />
                @break
            @case('x')
                <x-heroicon-s-x-mark class="{{ $iconSize }}" />
                @break
            @case('info')
                <x-heroicon-s-information-circle class="{{ $iconSize }}" />
                @break
            @case('warning')
                <x-heroicon-s-exclamation-triangle class="{{ $iconSize }}" />
                @break
            @case('shield')
                <x-heroicon-s-shield-check class="{{ $iconSize }}" />
                @break
            @case('user')
                <x-heroicon-s-user class="{{ $iconSize }}" />
                @break
            @case('active')
                <x-heroicon-s-check-circle class="{{ $iconSize }}" />
                @break
            @case('inactive')
                <x-heroicon-s-x-circle class="{{ $iconSize }}" />
                @break
        @endswitch
    @endif
    {{ $slot }}
</span>
