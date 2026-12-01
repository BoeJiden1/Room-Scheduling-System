{{-- 
    Search Input
    Pre-styled search input with icon
--}}
@props([
    'placeholder' => 'Search...',
    'size' => 'md',
])

<x-ui.input 
    type="search" 
    :placeholder="$placeholder"
    :size="$size"
    {{ $attributes }}
>
    <x-slot:icon>
        <x-heroicon-o-magnifying-glass class="w-5 h-5" />
    </x-slot:icon>
</x-ui.input>
