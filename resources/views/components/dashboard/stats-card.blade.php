{{-- 
    Dashboard Stats Card - Alias for unified component
    @deprecated Use <x-ui.stats-card> instead
--}}
@props([
    'title',
    'value',
    'description' => null,
    'icon' => null,
    'trend' => null,
    'trendValue' => null,
    'color' => 'primary',
    'href' => null,
])

<x-ui.stats-card 
    :title="$title"
    :value="$value"
    :description="$description"
    :trend="$trend"
    :trendValue="$trendValue"
    :color="$color"
    :href="$href"
    {{ $attributes }}
>
    @if($icon)
        <x-slot:icon>{{ $icon }}</x-slot:icon>
    @endif
</x-ui.stats-card>
