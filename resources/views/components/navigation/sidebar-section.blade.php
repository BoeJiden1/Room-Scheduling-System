@props([
    'title',
    'section',
])

<div class="pt-3">
    <button 
        @click="toggle('{{ $section }}')"
        class="flex items-center justify-between w-full px-3 py-2 text-xs font-semibold text-primary-400 uppercase tracking-wider hover:text-primary-600 transition-colors"
    >
        <span>{{ $title }}</span>
        <x-heroicon-o-chevron-down 
            class="w-4 h-4 transition-transform duration-200"
            ::class="isOpen('{{ $section }}') ? 'rotate-0' : '-rotate-90'"
        />
    </button>
    
    <div 
        x-show="isOpen('{{ $section }}')"
        x-collapse
        class="space-y-1 mt-1"
    >
        {{ $slot }}
    </div>
</div>
