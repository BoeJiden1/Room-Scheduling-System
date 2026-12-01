{{-- Empty state component --}}
@props([
    'title' => 'No data found',
    'description' => null,
    'icon' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center py-12 text-center']) }}>
    @if($icon)
        <div class="mb-4 text-primary-300">
            {{ $icon }}
        </div>
    @else
        <div class="mb-4 text-primary-300">
            <x-heroicon-o-archive-box-x-mark class="w-16 h-16" />
        </div>
    @endif
    
    <h3 class="text-lg font-medium text-primary-700 mb-1">{{ $title }}</h3>
    
    @if($description)
        <p class="text-sm text-primary-500 mb-4">{{ $description }}</p>
    @endif
    
    @if($slot->isNotEmpty())
        <div class="mt-4">
            {{ $slot }}
        </div>
    @endif
</div>
