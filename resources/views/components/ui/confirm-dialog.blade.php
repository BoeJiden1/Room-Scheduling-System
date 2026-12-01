{{-- Confirmation dialog using Alpine.js --}}
@props([
    'name' => 'confirm',
    'title' => 'Are you sure?',
    'description' => 'This action cannot be undone.',
    'confirmText' => 'Confirm',
    'cancelText' => 'Cancel',
    'variant' => 'danger',  // danger, warning, primary
])

<div
    x-data="{ 
        open: false,
        onConfirm: null,
    }"
    x-on:open-confirm.window="if ($event.detail.name === '{{ $name }}') { 
        open = true; 
        onConfirm = $event.detail.onConfirm || null;
    }"
    x-on:keydown.escape.window="open = false"
    x-show="open"
    x-cloak
    class="modal-overlay"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
>
    <div 
        class="modal-content max-w-md"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click.outside="open = false"
    >
        <div class="modal-body text-center py-6">
            <div class="mx-auto mb-4 w-12 h-12 rounded-full flex items-center justify-center
                @if($variant === 'danger') bg-danger/10 text-danger
                @elseif($variant === 'warning') bg-warning/10 text-warning
                @else bg-primary-100 text-primary-600
                @endif
            ">
                @if($variant === 'danger')
                    <x-heroicon-o-exclamation-triangle class="w-6 h-6" />
                @else
                    <x-heroicon-o-question-mark-circle class="w-6 h-6" />
                @endif
            </div>
            
            <h3 class="text-lg font-semibold text-primary-900 mb-2">{{ $title }}</h3>
            <p class="text-sm text-primary-600">{{ $description }}</p>
        </div>
        
        <div class="modal-footer justify-center">
            <x-ui.button variant="secondary" @click="open = false">
                {{ $cancelText }}
            </x-ui.button>
            <x-ui.button 
                :variant="$variant" 
                @click="if (onConfirm) onConfirm(); open = false"
            >
                {{ $confirmText }}
            </x-ui.button>
        </div>
    </div>
</div>
