@props([
    'src' => null,
    'alt' => '',
    'size' => 'md',         // xs, sm, md, lg, xl, 2xl, 3xl
    'initials' => null,
])

<div {{ $attributes->merge(['class' => 'avatar avatar-' . $size . ' shrink-0']) }}>
    @if($src)
        <img src="{{ $src }}" alt="{{ $alt }}" loading="lazy">
    @elseif($initials)
        {{ $initials }}
    @else
        {{ $slot }}
    @endif
</div>
