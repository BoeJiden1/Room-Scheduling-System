@props([
    'id' => null,
    'name' => null,
    'label' => null,
    'description' => null,
    'size' => 'md',           // sm, md, lg
    'disabled' => false,
    'labelPosition' => 'right', // left, right
])

@php
    $inputId = $id ?? $name ?? 'toggle-' . uniqid();
    $descriptionId = $description ? $inputId . '-description' : null;
    
    $sizes = [
        'sm' => ['track' => 'w-8 h-4', 'thumb' => 'w-3 h-3', 'translate' => 'translate-x-4'],
        'md' => ['track' => 'w-11 h-6', 'thumb' => 'w-5 h-5', 'translate' => 'translate-x-5'],
        'lg' => ['track' => 'w-14 h-7', 'thumb' => 'w-6 h-6', 'translate' => 'translate-x-7'],
    ];
    $sizeClasses = $sizes[$size] ?? $sizes['md'];
@endphp

<div 
    x-data="{ checked: false }"
    x-init="checked = $refs.input.checked; $watch('checked', v => $refs.input.checked = v)"
    class="inline-flex items-center gap-3 {{ $disabled ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer' }} {{ $labelPosition === 'left' ? 'flex-row-reverse' : '' }}"
>
    <button
        type="button"
        role="switch"
        :aria-checked="checked.toString()"
        @if($label) aria-label="{{ $label }}" @endif
        @if($descriptionId) aria-describedby="{{ $descriptionId }}" @endif
        @click="if (!{{ $disabled ? 'true' : 'false' }}) { checked = !checked; $refs.input.dispatchEvent(new Event('change', { bubbles: true })) }"
        @keydown.space.prevent="if (!{{ $disabled ? 'true' : 'false' }}) { checked = !checked; $refs.input.dispatchEvent(new Event('change', { bubbles: true })) }"
        :class="{ 'bg-primary-600': checked, 'bg-primary-200': !checked }"
        class="{{ $sizeClasses['track'] }} relative rounded-full transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 focus-visible:ring-offset-2"
        @disabled($disabled)
    >
        <span 
            :class="{ '{{ $sizeClasses['translate'] }}': checked }"
            class="{{ $sizeClasses['thumb'] }} absolute top-0.5 left-0.5 bg-white rounded-full shadow-sm transition-transform"
            aria-hidden="true"
        ></span>
    </button>
    
    <!-- Hidden input for form submission -->
    <input 
        x-ref="input"
        type="checkbox" 
        id="{{ $inputId }}"
        @if($name) name="{{ $name }}" @endif
        class="sr-only"
        @disabled($disabled)
        @change="checked = $event.target.checked"
        {{ $attributes }}
    >
    
    @if($label || $description)
    <label for="{{ $inputId }}" class="flex flex-col {{ $disabled ? '' : 'cursor-pointer' }}">
        @if($label)
            <span class="text-sm font-medium text-primary-700">{{ $label }}</span>
        @endif
        @if($description)
            <span id="{{ $descriptionId }}" class="text-xs text-primary-500">{{ $description }}</span>
        @endif
    </label>
    @endif
</div>
