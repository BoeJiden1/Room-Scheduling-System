{{--
    Notification Action Button
    
    Usage inside <x-ui.notification>:
    <x-slot:actions>
        <x-ui.notification-action primary>Update Now</x-ui.notification-action>
        <x-ui.notification-action>Remind Later</x-ui.notification-action>
    </x-slot:actions>
--}}
@props([
    'primary' => false,
    'href' => null,
    'type' => 'button',
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 px-3 py-1.5 text-sm font-medium rounded-lg transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2';
    
    // Primary gets filled style, secondary gets text style
    // Actual colors are inherited from parent notification via CSS variables or passed classes
    $variantClasses = $primary 
        ? 'bg-primary-600 hover:bg-primary-700 text-white focus-visible:ring-primary-500'
        : 'text-primary-700 hover:text-primary-800 hover:bg-primary-100 focus-visible:ring-primary-500';
@endphp

@if($href)
    <a 
        href="{{ $href }}"
        {{ $attributes->merge(['class' => "$baseClasses $variantClasses"]) }}
    >
        {{ $slot }}
    </a>
@else
    <button 
        type="{{ $type }}"
        {{ $attributes->merge(['class' => "$baseClasses $variantClasses"]) }}
    >
        {{ $slot }}
    </button>
@endif
