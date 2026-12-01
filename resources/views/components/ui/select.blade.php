@props([
    'size' => 'md',       // sm, md, lg
    'error' => false,
    'disabled' => false,
    'placeholder' => null,
    'options' => [],      // ['value' => 'Label'] or [['value' => '', 'label' => '']]
])

@php
    $classes = 'input select input-' . $size;
    if ($error) $classes .= ' input-error';
@endphp

<select 
    {{ $attributes->merge(['class' => $classes]) }}
    @disabled($disabled)
>
    @if($placeholder)
        <option value="" disabled selected>{{ $placeholder }}</option>
    @endif
    
    @if($slot->isNotEmpty())
        {{ $slot }}
    @else
        @foreach($options as $value => $label)
            @if(is_array($label))
                <option value="{{ $label['value'] }}">{{ $label['label'] }}</option>
            @else
                <option value="{{ $value }}">{{ $label }}</option>
            @endif
        @endforeach
    @endif
</select>
