@props([
    'active' => null,
    'variant' => 'default',   // default, pills, underline
])

@php
    $variantClasses = match($variant) {
        'pills' => 'gap-2',
        'underline' => 'border-b border-primary-200 gap-0',
        default => 'bg-primary-100 p-1 rounded-lg gap-1',
    };
    
    $tabsId = 'tabs-' . uniqid();
@endphp

<div 
    x-data="{ 
        activeTab: '{{ $active }}',
        tabs: [],
        
        registerTab(name) {
            if (!this.tabs.includes(name)) {
                this.tabs.push(name);
            }
        },
        
        focusTab(direction) {
            const currentIndex = this.tabs.indexOf(this.activeTab);
            let newIndex;
            
            if (direction === 'next') {
                newIndex = currentIndex + 1 >= this.tabs.length ? 0 : currentIndex + 1;
            } else if (direction === 'prev') {
                newIndex = currentIndex - 1 < 0 ? this.tabs.length - 1 : currentIndex - 1;
            } else if (direction === 'first') {
                newIndex = 0;
            } else if (direction === 'last') {
                newIndex = this.tabs.length - 1;
            }
            
            this.activeTab = this.tabs[newIndex];
            this.$nextTick(() => {
                const tabEl = document.querySelector(`[data-tab-name='${this.activeTab}']`);
                if (tabEl) tabEl.focus();
            });
        }
    }"
    {{ $attributes->merge(['class' => 'w-full']) }}
>
    <!-- Tab List -->
    <div 
        role="tablist"
        aria-label="Tabs"
        @keydown.arrow-right.prevent="focusTab('next')"
        @keydown.arrow-left.prevent="focusTab('prev')"
        @keydown.home.prevent="focusTab('first')"
        @keydown.end.prevent="focusTab('last')"
        class="flex {{ $variantClasses }}"
    >
        {{ $tabs }}
    </div>
    
    <!-- Tab Panels -->
    <div class="mt-4">
        {{ $slot }}
    </div>
</div>
