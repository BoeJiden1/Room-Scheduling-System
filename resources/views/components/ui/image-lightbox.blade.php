{{-- 
    Image Lightbox Component
    Click on image to view full size in a modal overlay
--}}
@props([
    'src',
    'alt' => '',
    'class' => '',
])

<div 
    x-data="{ open: false }" 
    {{ $attributes->merge(['class' => 'cursor-zoom-in']) }}
>
    {{-- Thumbnail/Preview --}}
    <div @click="open = true">
        {{ $slot }}
    </div>

    {{-- Lightbox Modal --}}
    <template x-teleport="body">
        <div 
            x-show="open" 
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="open = false"
            @keydown.escape.window="open = false"
            class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/80"
            x-cloak
        >
            {{-- Close Button --}}
            <button 
                @click="open = false" 
                class="absolute top-4 right-4 text-white hover:text-primary-200 transition-colors"
            >
                <x-heroicon-o-x-mark class="w-8 h-8" />
            </button>

            {{-- Full Size Image --}}
            <img 
                src="{{ $src }}" 
                alt="{{ $alt }}"
                @click.stop
                class="max-w-full max-h-[90vh] object-contain rounded-lg shadow-2xl"
            />
        </div>
    </template>
</div>
