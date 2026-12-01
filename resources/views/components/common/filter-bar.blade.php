{{-- 
    Filter Bar
    Container for filter controls
--}}
@props([
    'searchable' => true,
    'searchPlaceholder' => 'Search...',
])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row gap-3 mb-4']) }}>
    @if($searchable)
        <div class="sm:w-64">
            <x-form.search-input :placeholder="$searchPlaceholder" wire:model.live.debounce.300ms="search" />
        </div>
    @endif
    
    <div class="flex flex-wrap items-center gap-2">
        {{ $slot }}
    </div>
    
    @isset($actions)
        <div class="sm:ml-auto flex items-center gap-2">
            {{ $actions }}
        </div>
    @endisset
</div>
