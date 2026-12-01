@props([
    'label' => null,
    'for' => null,
    'required' => false,
    'error' => null,
    'helper' => null,
    'errorDuration' => 5000, // Auto-hide error after 5 seconds (set to 0 to disable)
])

<div {{ $attributes->merge(['class' => 'mb-4']) }}>
    @if($label)
        <x-ui.label :for="$for" :required="$required">{{ $label }}</x-ui.label>
    @endif
    
    {{ $slot }}
    
    @if($error)
        <p 
            class="error-text"
            @if($errorDuration > 0)
            x-data="{ show: true }"
            x-show="show"
            x-init="setTimeout(() => show = false, {{ $errorDuration }})"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @endif
        >{{ $error }}</p>
    @elseif($helper)
        <p class="helper-text">{{ $helper }}</p>
    @endif
</div>
