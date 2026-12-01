{{--
    Standalone Toast/Notification Component
    
    Can be used in two ways:
    1. Inline notification (static)
    2. With Alpine.js toast manager (dynamic)
    
    Usage (Inline):
    <x-ui.toast type="success" title="Success!" message="Your changes have been saved." />
    
    Usage (Dynamic with Alpine):
    <x-ui.toast-container />
    Then dispatch: $dispatch('toast', { type: 'success', message: 'Saved!' })
--}}
@props([
    'type' => 'info',         // success, error, warning, info
    'title' => null,
    'message' => null,
    'dismissible' => true,
    'duration' => null,       // Auto-dismiss in ms (null = no auto-dismiss)
    'icon' => null,           // Custom icon override
])

@php
    $typeStyles = [
        'success' => [
            'border' => 'border-green-200',
            'iconBg' => 'bg-green-100 text-green-600',
            'progress' => 'bg-green-500',
        ],
        'error' => [
            'border' => 'border-red-200',
            'iconBg' => 'bg-red-100 text-red-600',
            'progress' => 'bg-red-500',
        ],
        'warning' => [
            'border' => 'border-amber-200',
            'iconBg' => 'bg-amber-100 text-amber-600',
            'progress' => 'bg-amber-500',
        ],
        'info' => [
            'border' => 'border-primary-200',
            'iconBg' => 'bg-primary-100 text-primary-600',
            'progress' => 'bg-primary-500',
        ],
    ];
    $styles = $typeStyles[$type] ?? $typeStyles['info'];
    
    $icons = [
        'success' => 'check-circle',
        'error' => 'exclamation-circle',
        'warning' => 'exclamation-triangle',
        'info' => 'information-circle',
    ];
    $iconName = $icon ?? $icons[$type] ?? 'information-circle';
@endphp

<div 
    x-data="{ 
        show: true,
        progress: 100,
        duration: {{ $duration ?? 'null' }},
        init() {
            if (this.duration) {
                const interval = 50;
                const decrement = (interval / this.duration) * 100;
                const timer = setInterval(() => {
                    this.progress -= decrement;
                    if (this.progress <= 0) {
                        clearInterval(timer);
                        this.dismiss();
                    }
                }, interval);
            }
        },
        dismiss() {
            this.show = false;
            setTimeout(() => this.$el.remove(), 300);
        }
    }"
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-2 scale-95"
    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
    x-transition:leave-end="opacity-0 translate-y-2 scale-95"
    role="alert"
    aria-live="assertive"
    {{ $attributes->merge(['class' => "bg-white border rounded-xl shadow-lg overflow-hidden {$styles['border']}"]) }}
>
    <div class="flex items-start gap-3 p-4">
        <!-- Icon -->
        <div class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center {{ $styles['iconBg'] }}">
            <x-dynamic-component :component="'heroicon-o-' . $iconName" class="w-5 h-5" />
        </div>
        
        <!-- Content -->
        <div class="flex-1 min-w-0 pt-0.5">
            @if($title)
                <p class="text-sm font-semibold text-primary-900">{{ $title }}</p>
            @endif
            @if($message)
                <p class="text-sm text-primary-600 {{ $title ? 'mt-1' : '' }}">{{ $message }}</p>
            @endif
            {{ $slot }}
        </div>
        
        <!-- Close Button -->
        @if($dismissible)
        <button 
            @click="dismiss()"
            class="flex-shrink-0 p-1 rounded-lg text-primary-400 hover:text-primary-600 hover:bg-primary-100 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500"
            aria-label="Dismiss"
        >
            <x-heroicon-o-x-mark class="w-4 h-4" />
        </button>
        @endif
    </div>
    
    <!-- Progress Bar (only if duration is set) -->
    @if($duration)
    <div class="h-1 w-full bg-primary-100">
        <div 
            class="h-full transition-all duration-100 ease-linear {{ $styles['progress'] }}"
            :style="'width: ' + progress + '%'"
        ></div>
    </div>
    @endif
</div>
