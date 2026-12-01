@props([
    'type' => 'text',       // text, title, avatar, custom
    'width' => null,        // Custom width (e.g., '80%', '200px')
    'height' => null,       // Custom height
])

@php
    $classes = 'skeleton';
    if ($type === 'text') $classes .= ' skeleton-text';
    elseif ($type === 'title') $classes .= ' skeleton-title';
    elseif ($type === 'avatar') $classes .= ' skeleton-avatar';
    
    $styles = [];
    if ($width) $styles[] = "width: {$width}";
    if ($height) $styles[] = "height: {$height}";
    $styleAttr = implode('; ', $styles);
@endphp

<div 
    {{ $attributes->merge(['class' => $classes]) }}
    @if($styleAttr) style="{{ $styleAttr }}" @endif
></div>
