@props([
    'value' => 0,
    'max' => 100,
    'size' => 'md',           // sm, md, lg
    'variant' => 'primary',   // primary, success, warning, danger, info
    'showLabel' => false,
    'label' => null,
    'striped' => false,
    'animated' => false,
])

@php
    $percentage = min(100, max(0, ($value / $max) * 100));
    
    $sizes = [
        'sm' => 'h-1.5',
        'md' => 'h-2.5',
        'lg' => 'h-4',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    
    $variants = [
        'primary' => 'bg-primary-600',
        'success' => 'bg-green-500',
        'warning' => 'bg-amber-500',
        'danger' => 'bg-red-500',
        'info' => 'bg-blue-500',
    ];
    $variantClass = $variants[$variant] ?? $variants['primary'];
    
    $stripedClass = $striped ? 'progress-striped' : '';
    $animatedClass = $animated ? 'progress-animated' : '';
@endphp

<div {{ $attributes->merge(['class' => 'w-full']) }}>
    @if($showLabel || $label)
    <div class="flex justify-between items-center mb-1">
        <span class="text-sm font-medium text-primary-700">{{ $label ?? 'Progress' }}</span>
        <span class="text-sm text-primary-500">{{ round($percentage) }}%</span>
    </div>
    @endif
    
    <div class="w-full bg-primary-200 rounded-full overflow-hidden {{ $sizeClass }}">
        <div 
            class="{{ $variantClass }} {{ $sizeClass }} {{ $stripedClass }} {{ $animatedClass }} rounded-full transition-all duration-500 ease-out"
            style="width: {{ $percentage }}%"
            role="progressbar"
            aria-valuenow="{{ $value }}"
            aria-valuemin="0"
            aria-valuemax="{{ $max }}"
        ></div>
    </div>
</div>
