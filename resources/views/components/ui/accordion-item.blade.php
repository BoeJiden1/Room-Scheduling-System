@props([
    'id' => null,
    'title',
    'icon' => null,
    'defaultOpen' => false,
])

@php
    $itemId = $id ?? 'accordion-' . uniqid();
    $headerId = $itemId . '-header';
    $panelId = $itemId . '-panel';
@endphp

<div 
    x-init="@if($defaultOpen) activeItems.push('{{ $itemId }}') @endif"
    class="bg-white"
>
    <!-- Header -->
    <h3>
        <button
            type="button"
            id="{{ $headerId }}"
            @click="toggle('{{ $itemId }}')"
            :aria-expanded="isOpen('{{ $itemId }}').toString()"
            aria-controls="{{ $panelId }}"
            class="flex items-center justify-between w-full px-4 py-3 text-left text-primary-900 hover:bg-primary-50 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary-500"
        >
            <span class="flex items-center gap-3">
                @if($icon)
                    <x-dynamic-component :component="'heroicon-o-' . $icon" class="w-5 h-5 text-primary-500" aria-hidden="true" />
                @endif
                <span class="font-medium">{{ $title }}</span>
            </span>
            <x-heroicon-o-chevron-down 
                class="w-5 h-5 text-primary-400 transition-transform duration-200"
                x-bind:class="{ 'rotate-180': isOpen('{{ $itemId }}') }"
                aria-hidden="true"
            />
        </button>
    </h3>
    
    <!-- Content Panel -->
    <div
        id="{{ $panelId }}"
        role="region"
        aria-labelledby="{{ $headerId }}"
        x-show="isOpen('{{ $itemId }}')"
        x-collapse
        x-cloak
    >
        <div class="px-4 pb-4 text-sm text-primary-600">
            {{ $slot }}
        </div>
    </div>
</div>
