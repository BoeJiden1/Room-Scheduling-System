@props([
    'value' => 0,
    'max' => 5,
    'size' => 'md',           // sm, md, lg
    'readonly' => false,
    'showValue' => false,
    'color' => 'amber',       // amber, primary
    'label' => null,          // Accessible label
])

@php
    $sizes = [
        'sm' => 'w-4 h-4',
        'md' => 'w-5 h-5',
        'lg' => 'w-6 h-6',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    
    $colors = [
        'amber' => ['filled' => 'text-amber-400', 'empty' => 'text-primary-200'],
        'primary' => ['filled' => 'text-primary-500', 'empty' => 'text-primary-200'],
    ];
    $colorClasses = $colors[$color] ?? $colors['amber'];
    
    $ratingId = 'rating-' . uniqid();
@endphp

<div 
    x-data="{ 
        rating: {{ $value }},
        hoverRating: 0,
        max: {{ $max }},
        readonly: {{ $readonly ? 'true' : 'false' }},
        focusedIndex: -1,
        
        setRating(value) {
            if (!this.readonly) {
                this.rating = value;
                this.$dispatch('rating-change', { value });
            }
        },
        
        handleKeydown(e, index) {
            if (this.readonly) return;
            
            switch(e.key) {
                case 'ArrowRight':
                case 'ArrowUp':
                    e.preventDefault();
                    this.setRating(Math.min(this.max, this.rating + 1));
                    break;
                case 'ArrowLeft':
                case 'ArrowDown':
                    e.preventDefault();
                    this.setRating(Math.max(1, this.rating - 1));
                    break;
                case 'Home':
                    e.preventDefault();
                    this.setRating(1);
                    break;
                case 'End':
                    e.preventDefault();
                    this.setRating(this.max);
                    break;
            }
        }
    }"
    role="radiogroup"
    aria-label="{{ $label ?? 'Rating' }}"
    :aria-valuenow="rating"
    aria-valuemin="1"
    aria-valuemax="{{ $max }}"
    class="inline-flex items-center gap-1"
    {{ $attributes }}
>
    @for($i = 1; $i <= $max; $i++)
    <button
        type="button"
        role="radio"
        :aria-checked="rating === {{ $i }}"
        aria-label="{{ $i }} star{{ $i > 1 ? 's' : '' }}"
        @click="setRating({{ $i }})"
        @keydown="handleKeydown($event, {{ $i }})"
        @mouseenter="hoverRating = {{ $i }}"
        @mouseleave="hoverRating = 0"
        @focus="focusedIndex = {{ $i }}"
        @blur="focusedIndex = -1"
        :tabindex="rating === {{ $i }} || (rating === 0 && {{ $i }} === 1) ? 0 : -1"
        :class="{
            '{{ $colorClasses['filled'] }}': (hoverRating || rating) >= {{ $i }},
            '{{ $colorClasses['empty'] }}': (hoverRating || rating) < {{ $i }},
            'cursor-pointer hover:scale-110': !readonly,
            'cursor-default': readonly,
            'ring-2 ring-primary-500 ring-offset-1': focusedIndex === {{ $i }}
        }"
        class="{{ $sizeClass }} transition-all focus:outline-none"
        @if($readonly) disabled aria-disabled="true" @endif
    >
        <svg 
            xmlns="http://www.w3.org/2000/svg" 
            viewBox="0 0 24 24" 
            fill="currentColor"
            class="w-full h-full"
            aria-hidden="true"
        >
            <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
        </svg>
    </button>
    @endfor
    
    @if($showValue)
    <span class="ml-2 text-sm font-medium text-primary-600" x-text="rating + '/' + max" aria-live="polite"></span>
    @endif
</div>
