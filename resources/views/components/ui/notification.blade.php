{{--
    Notification Component - For important messages requiring user attention/action
    
    Unlike toasts (brief, auto-dismiss), notifications are:
    - More prominent and persistent
    - Support action buttons
    - Can include custom content
    
    Usage:
    <x-ui.notification type="info" title="New Update Available">
        A new version is ready to install.
        <x-slot:actions>
            <button>Update Now</button>
            <button>Later</button>
        </x-slot:actions>
    </x-ui.notification>
--}}
@props([
    'type' => 'info',         // success, error, warning, info
    'title' => null,
    'dismissible' => true,
    'icon' => null,           // Custom icon override
])

@php
    $typeConfig = [
        'success' => [
            'bg' => 'bg-green-50',
            'border' => 'border-green-200',
            'iconBg' => 'bg-green-100',
            'iconColor' => 'text-green-600',
            'titleColor' => 'text-green-800',
            'textColor' => 'text-green-700',
            'actionColor' => 'text-green-700 hover:text-green-800 hover:bg-green-100',
            'primaryAction' => 'bg-green-600 hover:bg-green-700 text-white',
        ],
        'error' => [
            'bg' => 'bg-red-50',
            'border' => 'border-red-200',
            'iconBg' => 'bg-red-100',
            'iconColor' => 'text-red-600',
            'titleColor' => 'text-red-800',
            'textColor' => 'text-red-700',
            'actionColor' => 'text-red-700 hover:text-red-800 hover:bg-red-100',
            'primaryAction' => 'bg-red-600 hover:bg-red-700 text-white',
        ],
        'warning' => [
            'bg' => 'bg-amber-50',
            'border' => 'border-amber-200',
            'iconBg' => 'bg-amber-100',
            'iconColor' => 'text-amber-600',
            'titleColor' => 'text-amber-800',
            'textColor' => 'text-amber-700',
            'actionColor' => 'text-amber-700 hover:text-amber-800 hover:bg-amber-100',
            'primaryAction' => 'bg-amber-600 hover:bg-amber-700 text-white',
        ],
        'info' => [
            'bg' => 'bg-primary-50',
            'border' => 'border-primary-200',
            'iconBg' => 'bg-primary-100',
            'iconColor' => 'text-primary-600',
            'titleColor' => 'text-primary-800',
            'textColor' => 'text-primary-700',
            'actionColor' => 'text-primary-700 hover:text-primary-800 hover:bg-primary-100',
            'primaryAction' => 'bg-primary-600 hover:bg-primary-700 text-white',
        ],
    ];
    $config = $typeConfig[$type] ?? $typeConfig['info'];
    
    $icons = [
        'success' => 'check-circle',
        'error' => 'exclamation-circle',
        'warning' => 'exclamation-triangle',
        'info' => 'information-circle',
    ];
    $iconName = $icon ?? $icons[$type] ?? 'information-circle';
@endphp

<div 
    x-data="{ show: true }"
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    role="alert"
    aria-live="polite"
    {{ $attributes->merge(['class' => "rounded-xl border p-4 {$config['bg']} {$config['border']}"]) }}
>
    <div class="flex gap-4">
        <!-- Icon -->
        <div class="flex-shrink-0">
            <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $config['iconBg'] }} {{ $config['iconColor'] }}">
                <x-dynamic-component :component="'heroicon-o-' . $iconName" class="w-6 h-6" />
            </div>
        </div>
        
        <!-- Content -->
        <div class="flex-1 min-w-0">
            @if($title)
                <h4 class="text-sm font-semibold {{ $config['titleColor'] }}">{{ $title }}</h4>
            @endif
            
            <div class="text-sm {{ $config['textColor'] }} {{ $title ? 'mt-1' : '' }}">
                {{ $slot }}
            </div>
            
            <!-- Actions -->
            @if(isset($actions))
                <div class="mt-4 flex flex-wrap gap-3" x-data="{ primaryAction: '{{ $config['primaryAction'] }}', secondaryAction: '{{ $config['actionColor'] }}' }">
                    {{ $actions }}
                </div>
            @endif
        </div>
        
        <!-- Close Button -->
        @if($dismissible)
        <div class="flex-shrink-0">
            <button 
                @click="show = false"
                class="p-1.5 rounded-lg {{ $config['actionColor'] }} transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2"
                aria-label="Dismiss notification"
            >
                <x-heroicon-o-x-mark class="w-5 h-5" />
            </button>
        </div>
        @endif
    </div>
</div>
