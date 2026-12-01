@props([
    'size' => 'md',       // sm, md, lg
    'error' => false,
    'disabled' => false,
    'rows' => 4,
])

@php
    $classes = 'input input-' . $size;
    if ($error) $classes .= ' input-error';
@endphp

<textarea 
    rows="{{ $rows }}"
    {{ $attributes->merge(['class' => $classes]) }}
    @disabled($disabled)
>{{ $slot }}</textarea>
