{{-- 
    Stats Card - Unified Component
    Display a single statistic with icon, optional trend, and improved visuals
    
    Usage:
    <x-ui.stats-card 
        title="Total Users" 
        :value="$count" 
        color="primary"
        href="/admin/users"
    >
        <x-slot:icon>
            <svg>...</svg>
        </x-slot:icon>
    </x-ui.stats-card>
--}}
@props([
    'title',
    'value',
    'description' => null,
    'icon' => null,
    'trend' => null,        // 'up', 'down', or null
    'trendValue' => null,   // e.g., '+12%'
    'color' => 'primary',   // primary, success, warning, danger, info
    'href' => null,         // Optional link
    'size' => 'default',    // 'default', 'compact'
])

@php
    // Use theme-consistent colors - all variants use primary theme colors
    // with different opacity/shade levels for visual distinction
    $colorConfig = match($color) {
        'success' => [
            'icon' => 'stats-icon-success',
            'ring' => 'group-hover:ring-emerald-200',
        ],
        'warning' => [
            'icon' => 'stats-icon-warning',
            'ring' => 'group-hover:ring-amber-200',
        ],
        'danger' => [
            'icon' => 'stats-icon-danger',
            'ring' => 'group-hover:ring-rose-200',
        ],
        'info' => [
            'icon' => 'stats-icon-info',
            'ring' => 'group-hover:ring-blue-200',
        ],
        'purple' => [
            'icon' => 'stats-icon-purple',
            'ring' => 'group-hover:ring-purple-200',
        ],
        default => [
            'icon' => 'stats-icon-primary',
            'ring' => 'group-hover:ring-slate-200',
        ],
    };
    
    $tag = $href ? 'a' : 'div';
    $isCompact = $size === 'compact';
@endphp

<{{ $tag }} 
    @if($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => 'group block']) }}
>
    <div class="relative overflow-hidden bg-white rounded-2xl border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] transition-all duration-300 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] hover:-translate-y-1 {{ $colorConfig['ring'] }} hover:ring-2 ring-opacity-50 ring-offset-2">
        
        <div class="{{ $isCompact ? 'p-4' : 'p-6' }}">
            <div class="flex items-center justify-between">
                <div class="flex items-center {{ $isCompact ? 'gap-3' : 'gap-5' }}">
                    <!-- Icon -->
                    @if($icon)
                        <div class="stats-icon flex-shrink-0 {{ $isCompact ? 'p-2.5 w-10 h-10' : 'p-3.5 w-14 h-14' }} flex items-center justify-center rounded-2xl {{ $colorConfig['icon'] }} shadow-sm transition-transform duration-300 group-hover:scale-110 group-hover:rotate-3">
                            {{ $icon }}
                        </div>
                    @endif
                    
                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <p class="{{ $isCompact ? 'text-xs' : 'text-sm' }} font-medium text-slate-500 uppercase tracking-wider mb-0.5">{{ $title }}</p>
                        <p class="{{ $isCompact ? 'text-xl sm:text-2xl' : 'text-3xl sm:text-4xl' }} font-bold text-slate-900 tracking-tight break-words">
                            {{ is_numeric($value) ? number_format($value) : $value }}
                        </p>
                        
                        @if($description)
                            <p class="mt-1 text-xs text-slate-400 font-medium">{{ $description }}</p>
                        @endif
                    </div>
                </div>

                <!-- Trend (only for non-compact) -->
                @if(!$isCompact && $trend && $trendValue)
                    <div class="flex-shrink-0 flex flex-col items-end">
                        <div class="flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold {{ $trend === 'up' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                            @if($trend === 'up')
                                <x-heroicon-s-arrow-up class="w-3.5 h-3.5" />
                            @else
                                <x-heroicon-s-arrow-down class="w-3.5 h-3.5" />
                            @endif
                            <span>{{ $trendValue }}</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</{{ $tag }}>
