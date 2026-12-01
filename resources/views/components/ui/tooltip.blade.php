{{-- Tooltip component using Alpine.js --}}
@props([
    'text' => '',
    'position' => 'top',    // top, bottom, left, right
    'triggerClass' => '',
    'wrapperClass' => 'relative inline-block',
])

<div 
    x-data="{ 
        show: false,
        position: '{{ $position }}',
        top: 0,
        left: 0,
        updatePosition() {
            if (!this.show) return;
            
            const trigger = this.$refs.trigger.getBoundingClientRect();
            const tooltip = this.$refs.tooltip.getBoundingClientRect();
            const gap = 8;
            
            let t = 0;
            let l = 0;
            
            switch(this.position) {
                case 'top':
                    t = trigger.top - tooltip.height - gap;
                    l = trigger.left + (trigger.width / 2) - (tooltip.width / 2);
                    break;
                case 'bottom':
                    t = trigger.bottom + gap;
                    l = trigger.left + (trigger.width / 2) - (tooltip.width / 2);
                    break;
                case 'left':
                    t = trigger.top + (trigger.height / 2) - (tooltip.height / 2);
                    l = trigger.left - tooltip.width - gap;
                    break;
                case 'right':
                    t = trigger.top + (trigger.height / 2) - (tooltip.height / 2);
                    l = trigger.right + gap;
                    break;
            }
            
            this.top = t;
            this.left = l;
        },
        showTooltip() {
            if (window.matchMedia('(hover: hover)').matches) {
                this.show = true;
                this.$nextTick(() => this.updatePosition());
            }
        },
        hideTooltip() {
            this.show = false;
        }
    }" 
    {{ $attributes->merge(['class' => $wrapperClass]) }}
    @scroll.window="show = false"
>
    <div 
        x-ref="trigger"
        @mouseenter="showTooltip()" 
        @mouseleave="hideTooltip()"
        @focus="showTooltip()"
        @blur="hideTooltip()"
        class="{{ $triggerClass }}"
    >
        {{ $slot }}
    </div>

    <template x-teleport="body">
        <div 
            x-ref="tooltip"
            x-show="show"
            x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="tooltip z-[9999] pointer-events-none max-w-xs !whitespace-pre-line !break-words text-left"
            x-bind:style="`position: fixed; top: ${top}px; left: ${left}px`"
            x-cloak
        >{{ $text }}</div>
    </template>
</div>
