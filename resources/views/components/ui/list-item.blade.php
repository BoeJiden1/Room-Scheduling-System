@props([
    'href' => null,
    'icon' => null,
    'title' => null,
    'description' => null,
    'trailing' => null,
])

@php
    $tag = $href ? 'a' : 'li';
    $baseClasses = 'flex items-center gap-3 px-4 py-3';
    $linkClasses = $href ? 'cursor-pointer hover:bg-primary-50 transition-colors' : '';
@endphp

<{{ $tag }} 
    @if($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => "{$baseClasses} {$linkClasses}"]) }}
>
    @if($icon)
    <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-primary-100 flex items-center justify-center">
        <x-dynamic-component :component="'heroicon-o-' . $icon" class="w-5 h-5 text-primary-600" />
    </div>
    @endif
    
    <div class="flex-1 min-w-0">
        @if($title)
        <p class="text-sm font-medium text-primary-900 truncate">{{ $title }}</p>
        @endif
        @if($description)
        <p class="text-sm text-primary-500 truncate">{{ $description }}</p>
        @endif
        @if(!$title && !$description)
        {{ $slot }}
        @endif
    </div>
    
    @if($trailing || isset($action))
    <div class="flex-shrink-0">
        {{ $trailing ?? $action ?? '' }}
    </div>
    @endif
</{{ $tag }}>
