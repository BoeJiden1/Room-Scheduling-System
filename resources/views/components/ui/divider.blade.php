@props([
    'vertical' => false,
])

@if($vertical)
    <div {{ $attributes->merge(['class' => 'divider-vertical']) }}></div>
@else
    <div {{ $attributes->merge(['class' => 'divider']) }}></div>
@endif
