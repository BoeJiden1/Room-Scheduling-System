@props([
    'variant' => 'primary', // primary, secondary, outline, ghost, danger, success
    'size' => 'md',         // xs, sm, md, lg, xl
    'type' => 'button',
    'href' => null,
    'icon' => false,        // true for icon-only button
    'disabled' => false,
    'loading' => false,
])

@php
    $classes = 'btn btn-' . $variant . ' btn-' . $size . ' btn-ripple';
    if ($icon) $classes .= ' btn-icon';
    
    $tag = $href ? 'a' : 'button';
@endphp

@if($href)
    <a 
        href="{{ $href }}" 
        {{ $attributes->merge(['class' => $classes]) }}
        @if($disabled) aria-disabled="true" tabindex="-1" @endif
    >
        @if($loading)
            <span class="spinner spinner-sm"></span>
        @endif
        {{ $slot }}
    </a>
@else
    <button 
        type="{{ $type }}" 
        {{ $attributes->merge(['class' => $classes]) }}
        @disabled($disabled || $loading)
    >
        @if($loading)
            <span class="spinner spinner-sm"></span>
        @endif
        {{ $slot }}
    </button>
@endif
