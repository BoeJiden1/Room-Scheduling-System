@props([
    'required' => false,
    'for' => null,
])

<label 
    @if($for) for="{{ $for }}" @endif
    {{ $attributes->merge(['class' => 'label' . ($required ? ' label-required' : '')]) }}
>
    {{ $slot }}
</label>
