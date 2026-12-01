@props([
    'variant' => 'default', // default, bordered, elevated, flat, outlined
    'interactive' => false,
    'href' => null,
])

@php
    $classes = 'card';
    if ($variant !== 'default') $classes .= ' card-' . $variant;
    if ($interactive || $href) $classes .= ' card-interactive';
@endphp

@if($href)
<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
@else
<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
@endif
