@props([
    'position' => 'left',     // left, right
    'type' => 'text',         // text, icon, button
])

@php
    $baseClasses = 'inline-flex items-center justify-center border border-primary-300 bg-primary-50 text-primary-600';
    
    $positionClasses = match($position) {
        'left' => 'rounded-l-lg border-r-0',
        'right' => 'rounded-r-lg border-l-0',
        default => '',
    };
    
    $typeClasses = match($type) {
        'icon' => 'px-3',
        'button' => 'px-0 bg-transparent border-0',
        default => 'px-3',
    };
@endphp

<span {{ $attributes->merge(['class' => "{$baseClasses} {$positionClasses} {$typeClasses}"]) }}>
    {{ $slot }}
</span>
