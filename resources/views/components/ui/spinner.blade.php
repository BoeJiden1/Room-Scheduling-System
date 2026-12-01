@props([
    'size' => 'md', // sm, md, lg
])

@php
    $classes = 'spinner';
    if ($size !== 'md') $classes .= ' spinner-' . $size;
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}></div>
