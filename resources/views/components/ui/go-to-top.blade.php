@props([
    'threshold' => 300,
])

<div
    x-data="{ 
        show: false,
        threshold: {{ $threshold }},
        checkScroll() {
            this.show = window.scrollY > this.threshold;
        }
    }"
    x-init="checkScroll()"
    x-on:scroll.window="checkScroll()"
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-4"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-4"
    x-cloak
    class="fixed bottom-6 right-6 z-40"
>
    <button
        x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        type="button"
        {{ $attributes->merge(['class' => 'group flex items-center justify-center w-12 h-12 bg-primary-600 hover:bg-primary-700 text-white rounded-full shadow-lg hover:shadow-xl transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2']) }}
        title="Go to top"
    >
        <x-heroicon-o-chevron-up class="w-5 h-5 transition-transform group-hover:-translate-y-0.5" />
    </button>
</div>
