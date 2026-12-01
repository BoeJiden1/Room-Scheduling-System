@props([
    'title' => null,
    'subtitle' => null,
])

<div {{ $attributes->merge(['class' => 'card-header']) }}>
    @if($title || $subtitle)
        <div>
            @if($title)
                <h3 class="card-title">{{ $title }}</h3>
            @endif
            @if($subtitle)
                <p class="card-subtitle">{{ $subtitle }}</p>
            @endif
        </div>
    @endif
    {{ $slot }}
</div>
