@props([
    'size' => 'md',           // sm, md, lg
    'variant' => 'outline',   // outline, primary, secondary
    'vertical' => false,
])

@php
    $orientationClass = $vertical ? 'flex-col' : 'flex-row';
    $roundingClass = $vertical ? '[&>*:first-child]:rounded-t-lg [&>*:first-child]:rounded-b-none [&>*:last-child]:rounded-b-lg [&>*:last-child]:rounded-t-none [&>*:not(:first-child):not(:last-child)]:rounded-none' 
                               : '[&>*:first-child]:rounded-l-lg [&>*:first-child]:rounded-r-none [&>*:last-child]:rounded-r-lg [&>*:last-child]:rounded-l-none [&>*:not(:first-child):not(:last-child)]:rounded-none';
    $borderClass = $vertical ? '[&>*:not(:first-child)]:-mt-px' : '[&>*:not(:first-child)]:-ml-px';
@endphp

<div 
    role="group"
    {{ $attributes->merge(['class' => "inline-flex {$orientationClass} {$roundingClass} {$borderClass}"]) }}
    data-size="{{ $size }}"
    data-variant="{{ $variant }}"
>
    {{ $slot }}
</div>
