@props([
    'name',
    'label' => null,
    'icon' => null,
    'variant' => 'default',   // default, pills, underline
])

@php
    $panelId = 'tabpanel-' . $name;
    
    $baseClasses = 'flex items-center gap-2 font-medium transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 focus-visible:ring-offset-2';
    
    $variantClasses = match($variant) {
        'pills' => 'px-4 py-2 rounded-lg text-sm',
        'underline' => 'px-4 py-2.5 text-sm border-b-2 -mb-px',
        default => 'px-4 py-2 rounded-md text-sm',
    };
    
    $activeClasses = match($variant) {
        'pills' => 'bg-primary-600 text-white shadow-sm',
        'underline' => 'border-primary-600 text-primary-900',
        default => 'bg-white text-primary-900 shadow-sm',
    };
    
    $inactiveClasses = match($variant) {
        'pills' => 'text-primary-600 hover:bg-primary-100',
        'underline' => 'border-transparent text-primary-500 hover:text-primary-700 hover:border-primary-300',
        default => 'text-primary-600 hover:text-primary-900',
    };
@endphp

<button
    type="button"
    role="tab"
    id="tab-{{ $name }}"
    data-tab-name="{{ $name }}"
    x-init="registerTab('{{ $name }}')"
    @click="activeTab = '{{ $name }}'"
    :aria-selected="(activeTab === '{{ $name }}').toString()"
    :tabindex="activeTab === '{{ $name }}' ? 0 : -1"
    aria-controls="{{ $panelId }}"
    :class="activeTab === '{{ $name }}' ? '{{ $activeClasses }}' : '{{ $inactiveClasses }}'"
    class="{{ $baseClasses }} {{ $variantClasses }}"
    {{ $attributes }}
>
    @if($icon)
        <x-dynamic-component :component="'heroicon-o-' . $icon" class="w-4 h-4" aria-hidden="true" />
    @endif
    {{ $label ?? $slot }}
</button>
