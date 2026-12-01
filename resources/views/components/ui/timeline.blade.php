@props([
    'variant' => 'default',   // default, compact
])

<div {{ $attributes->merge(['class' => 'relative']) }}>
    {{ $slot }}
</div>
