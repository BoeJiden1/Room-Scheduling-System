{{-- 
    Clear Filters Button (Mobile)
    Full button with text for mobile views
    
    Usage:
    <x-ui.clear-filters-button-mobile wire:click="clearFilters" :show="$hasActiveFilters" />
--}}
@props([
    'show' => true,
])

@if($show)
    <button 
        type="button"
        {{ $attributes->merge([
            'class' => 'flex-1 btn btn-outline btn-sm'
        ]) }}
    >
        <x-heroicon-o-x-circle class="w-4 h-4" />
        Clear
    </button>
@endif
