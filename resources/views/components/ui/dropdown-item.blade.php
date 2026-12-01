@props([
    'href' => null,
    'danger' => false,
])

@php
    $classes = 'dropdown-item';
    if ($danger) $classes .= ' dropdown-item-danger';
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="button" {{ $attributes->merge(['class' => $classes . ' w-full text-left']) }}>
        {{ $slot }}
    </button>
@endif
