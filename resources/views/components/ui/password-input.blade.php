@props([
    'size' => 'md',       // sm, md, lg
    'error' => false,
    'disabled' => false,
])

@php
    $classes = 'input input-' . $size . ' pr-10';
    if ($error) $classes .= ' input-error';
@endphp

<div 
    x-data="{ show: false }"
    class="relative"
>
    <input 
        :type="show ? 'text' : 'password'"
        {{ $attributes->merge(['class' => $classes]) }}
        @disabled($disabled)
    >
    <button 
        type="button"
        @click="show = !show"
        class="absolute inset-y-0 right-0 flex items-center pr-3 text-primary-400 hover:text-primary-600 transition-colors"
        tabindex="-1"
    >
        {{-- Eye icon (show password) --}}
        <x-heroicon-o-eye 
            x-show="!show" 
            class="w-5 h-5"
        />
        {{-- Eye-slash icon (hide password) --}}
        <x-heroicon-o-eye-slash 
            x-show="show" 
            x-cloak
            class="w-5 h-5"
        />
    </button>
</div>
