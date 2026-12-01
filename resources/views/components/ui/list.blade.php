@props([
    'variant' => 'default',   // default, bordered, divided
    'hoverable' => false,
])

@php
    $baseClasses = 'w-full';
    
    $variantClasses = match($variant) {
        'bordered' => 'border border-primary-200 rounded-xl overflow-hidden',
        'divided' => 'divide-y divide-primary-200',
        default => '',
    };
    
    $hoverableClass = $hoverable ? '[&>*]:hover:bg-primary-50 [&>*]:transition-colors' : '';
@endphp

<ul {{ $attributes->merge(['class' => "{$baseClasses} {$variantClasses} {$hoverableClass}"]) }}>
    {{ $slot }}
</ul>
