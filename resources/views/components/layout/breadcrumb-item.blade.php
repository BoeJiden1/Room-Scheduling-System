{{-- 
    Breadcrumb Item
    Use inside page-header breadcrumb slot
--}}
@props([
    'href' => null,
    'active' => false,
])

<li class="flex items-center">
    @if(!$attributes->has('first'))
        <x-heroicon-o-chevron-right class="w-4 h-4 text-primary-300 mr-2" />
    @endif
    
    @if($href && !$active)
        <a href="{{ $href }}" class="text-primary-500 hover:text-primary-700">
            {{ $slot }}
        </a>
    @else
        <span class="{{ $active ? 'text-primary-900 font-medium' : 'text-primary-500' }}">
            {{ $slot }}
        </span>
    @endif
</li>
