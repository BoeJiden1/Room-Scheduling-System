@props([
    'type' => 'text',
    'size' => 'md',       // sm, md, lg
    'error' => false,
    'disabled' => false,
    'icon' => null,       // Heroicon name or slot
])

@php
    $classes = 'input input-' . $size;
    if ($error) $classes .= ' input-error';
@endphp

@if($icon)
    <div class="input-group">
        <span class="input-icon">
            {{ $icon }}
        </span>
        <input 
            type="{{ $type }}" 
            {{ $attributes->merge(['class' => $classes]) }}
            @disabled($disabled)
        >
    </div>
@else
    <input 
        type="{{ $type }}" 
        {{ $attributes->merge(['class' => $classes]) }}
        @disabled($disabled)
    >
@endif
