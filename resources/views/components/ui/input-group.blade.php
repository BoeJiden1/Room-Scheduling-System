@props([
    'size' => 'md',   // sm, md, lg
])

@php
    $sizeClasses = match($size) {
        'sm' => 'text-sm',
        'lg' => 'text-base',
        default => 'text-sm',
    };
@endphp

<div {{ $attributes->merge(['class' => "flex {$sizeClasses}"]) }}>
    {{ $slot }}
</div>
