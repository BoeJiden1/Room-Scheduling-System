@props([
    'label' => null,
    'checked' => false,
    'disabled' => false,
])

<label class="inline-flex items-center gap-2 cursor-pointer">
    <input 
        type="checkbox" 
        {{ $attributes->merge(['class' => 'w-4 h-4 rounded border-primary-300 text-primary-600 focus:ring-primary-500']) }}
        @checked($checked)
        @disabled($disabled)
    >
    @if($label)
        <span class="text-sm text-primary-700">{{ $label }}</span>
    @endif
    {{ $slot }}
</label>
