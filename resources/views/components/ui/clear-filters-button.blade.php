{{-- 
    Clear Filters Button
    A reusable icon button to clear/reset all filters
    
    Usage:
    <x-ui.clear-filters-button wire:click="clearFilters" :show="$hasActiveFilters" />
--}}
@props([
    'show' => true,  // Whether to show the button (typically bound to hasActiveFilters)
])

@if($show)
    <x-ui.tooltip text="Clear all filters" position="bottom">
        <button 
            type="button"
            {{ $attributes->merge([
                'class' => 'p-2 rounded-lg transition-all duration-200 text-primary-400 hover:text-primary-600 hover:bg-primary-100'
            ]) }}
        >
            <x-heroicon-o-x-circle class="w-5 h-5" />
        </button>
    </x-ui.tooltip>
@endif
