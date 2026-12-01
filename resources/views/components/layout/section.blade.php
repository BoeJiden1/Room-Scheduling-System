{{-- 
    Section Container
    Consistent section wrapper with optional title
--}}
@props([
    'title' => null,
    'description' => null,
    'padded' => true,
])

<section {{ $attributes->merge(['class' => $padded ? 'py-6' : '']) }}>
    @if($title)
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-primary-900">{{ $title }}</h2>
                @if($description)
                    <p class="text-sm text-primary-500">{{ $description }}</p>
                @endif
            </div>
            
            @isset($actions)
                <div class="flex items-center gap-2">
                    {{ $actions }}
                </div>
            @endisset
        </div>
    @endif
    
    {{ $slot }}
</section>
