@props([
    'href' => '#',
    'icon' => 'home',
    'active' => false,
    'badge' => null,
    'badgeVariant' => 'primary', // primary, success, warning, danger
])

@php
    $iconMap = [
        'home' => 'home',
        'plus' => 'plus',
        'calendar' => 'calendar',
        'bookmark' => 'bookmark',
        'door' => 'building-office',
        'building' => 'building-office-2',
        'office' => 'building-office',
        'academic' => 'academic-cap',
        'book' => 'book-open',
        'collection' => 'squares-2x2',
        'users' => 'user-group',
        'clipboard' => 'clipboard-document-list',
        'document' => 'document-text',
        'palette' => 'paint-brush',
    ];
    
    $heroiconName = $iconMap[$icon] ?? 'home';
@endphp

@php
    $badgeClasses = match($badgeVariant) {
        'success' => 'bg-green-100 text-green-700',
        'warning' => 'bg-amber-100 text-amber-700',
        'danger' => 'bg-red-100 text-red-700',
        default => 'bg-primary-100 text-primary-700',
    };
@endphp

<a 
    href="{{ $href }}" 
    class="group flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ $active ? 'bg-primary-100 text-primary-900' : 'text-primary-600 hover:bg-primary-50 hover:text-primary-900 hover:translate-x-1' }}"
    wire:navigate
>
    @switch($heroiconName)
        @case('home')
            <x-heroicon-o-home class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover:scale-110" />
            @break
        @case('plus')
            <x-heroicon-o-plus class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover:scale-110" />
            @break
        @case('calendar')
            <x-heroicon-o-calendar class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover:scale-110" />
            @break
        @case('bookmark')
            <x-heroicon-o-bookmark class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover:scale-110" />
            @break
        @case('building-office')
            <x-heroicon-o-building-office class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover:scale-110" />
            @break
        @case('building-office-2')
            <x-heroicon-o-building-office-2 class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover:scale-110" />
            @break
        @case('academic-cap')
            <x-heroicon-o-academic-cap class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover:scale-110" />
            @break
        @case('book-open')
            <x-heroicon-o-book-open class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover:scale-110" />
            @break
        @case('squares-2x2')
            <x-heroicon-o-squares-2x2 class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover:scale-110" />
            @break
        @case('user-group')
            <x-heroicon-o-user-group class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover:scale-110" />
            @break
        @case('clipboard-document-list')
            <x-heroicon-o-clipboard-document-list class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover:scale-110" />
            @break
        @case('document-text')
            <x-heroicon-o-document-text class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover:scale-110" />
            @break
        @case('paint-brush')
            <x-heroicon-o-paint-brush class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover:scale-110" />
            @break
        @default
            <x-heroicon-o-home class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover:scale-110" />
    @endswitch
    <span class="flex-1">{{ $slot }}</span>
    @if($badge !== null)
        <span class="px-2 py-0.5 text-xs font-semibold rounded-full {{ $badgeClasses }}">
            {{ $badge }}
        </span>
    @endif
</a>
