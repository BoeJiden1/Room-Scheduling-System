@props([
    'variant' => 'default', // default, simple
])

@php
    $bgClass = $variant === 'simple' ? 'bg-primary-900' : 'bg-primary-950';
@endphp

<footer {{ $attributes->merge(['class' => "$bgClass text-primary-300 py-8"]) }}>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center">
                    <x-heroicon-o-building-library class="w-5 h-5 text-white" />
                </div>
                <span class="text-lg font-semibold text-white">RSS</span>
            </div>
            <p class="text-sm">© {{ date('Y') }} Room Scheduling System. All rights reserved.</p>
        </div>
    </div>
</footer>
