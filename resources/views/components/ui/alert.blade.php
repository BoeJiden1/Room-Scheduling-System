@props([
    'variant' => 'info',    // success, warning, danger, info
    'title' => null,
    'dismissible' => false,
])

<div 
    {{ $attributes->merge(['class' => 'alert alert-' . $variant]) }}
    @if($dismissible) x-data="{ show: true }" x-show="show" @endif
>
    <div class="alert-icon">
        @if($variant === 'success')
            <x-heroicon-o-check-circle />
        @elseif($variant === 'warning')
            <x-heroicon-o-exclamation-triangle />
        @elseif($variant === 'danger')
            <x-heroicon-o-exclamation-circle />
        @else
            <x-heroicon-o-information-circle />
        @endif
    </div>
    <div class="alert-content">
        @if($title)
            <p class="alert-title">{{ $title }}</p>
        @endif
        <p class="alert-description">{{ $slot }}</p>
    </div>
    @if($dismissible)
        <button @click="show = false" class="ml-auto text-current opacity-70 hover:opacity-100">
            <x-heroicon-o-x-mark class="w-5 h-5" />
        </button>
    @endif
</div>
