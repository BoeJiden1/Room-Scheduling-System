@props([
    'items' => [],
    'separator' => 'chevron',  // chevron, slash, arrow
])

@php
    $separatorIcons = [
        'chevron' => 'heroicon-o-chevron-right',
        'slash' => null,
        'arrow' => 'heroicon-o-arrow-right',
    ];
@endphp

<nav aria-label="Breadcrumb" {{ $attributes }}>
    <ol class="flex items-center flex-wrap gap-1 text-sm">
        @foreach($items as $index => $item)
            @php
                $isLast = $index === count($items) - 1;
                $label = is_array($item) ? ($item['label'] ?? $item['title'] ?? '') : $item;
                $href = is_array($item) ? ($item['href'] ?? $item['url'] ?? null) : null;
                $icon = is_array($item) ? ($item['icon'] ?? null) : null;
            @endphp
            
            <li class="flex items-center">
                @if($href && !$isLast)
                    <a href="{{ $href }}" class="flex items-center gap-1.5 text-primary-500 hover:text-primary-700 transition-colors">
                        @if($icon)
                            <x-dynamic-component :component="'heroicon-o-' . $icon" class="w-4 h-4" />
                        @endif
                        {{ $label }}
                    </a>
                @else
                    <span class="flex items-center gap-1.5 {{ $isLast ? 'text-primary-900 font-medium' : 'text-primary-500' }}">
                        @if($icon)
                            <x-dynamic-component :component="'heroicon-o-' . $icon" class="w-4 h-4" />
                        @endif
                        {{ $label }}
                    </span>
                @endif
                
                @if(!$isLast)
                    @if($separator === 'slash')
                        <span class="mx-2 text-primary-300">/</span>
                    @else
                        <x-dynamic-component :component="$separatorIcons[$separator] ?? 'heroicon-o-chevron-right'" class="w-4 h-4 mx-1.5 text-primary-300" />
                    @endif
                @endif
            </li>
        @endforeach
    </ol>
</nav>
