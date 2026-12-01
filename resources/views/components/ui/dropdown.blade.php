{{-- Dropdown component using Alpine.js --}}
@props([
    'align' => 'left',      // left, right
    'width' => '48',        // Tailwind width class number
])

@php
    $alignmentClasses = $align === 'right' ? 'right-0' : 'left-0';
    $widthClass = 'w-' . $width;
@endphp

<div 
    x-data="{ open: false }" 
    @click.outside="open = false" 
    {{ $attributes->merge(['class' => 'relative inline-block']) }}
>
    {{-- Trigger --}}
    <div @click="open = !open">
        {{ $trigger }}
    </div>

    {{-- Menu --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="dropdown-menu {{ $alignmentClasses }} {{ $widthClass }} mt-2"
        x-cloak
    >
        {{ $slot }}
    </div>
</div>
