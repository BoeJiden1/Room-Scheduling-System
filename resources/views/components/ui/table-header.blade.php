{{--
    Sortable Table Header Component
    
    Usage:
    <x-ui.table-header 
        sortable 
        field="name" 
        :sortField="$sortField" 
        :sortDirection="$sortDirection"
        wire:click="sort('name')"
    >
        Name
    </x-ui.table-header>
    
    Or non-sortable:
    <x-ui.table-header>Actions</x-ui.table-header>
    
    With default state (shows neutral icon even when active):
    <x-ui.table-header 
        sortable 
        field="name" 
        :sortField="$sortField" 
        :sortDirection="$sortDirection"
        :isDefault="!$this->hasActiveFilters"
        wire:click="sort('name')"
    >
        Name
    </x-ui.table-header>
--}}
@props([
    'sortable' => false,
    'field' => null,
    'sortField' => null,
    'sortDirection' => 'asc',
    'align' => 'left', // left, center, right
    'isDefault' => false, // When true, shows neutral icon even if this field is active
])

@php
    $isActive = $sortable && $field && $sortField === $field;
    // Show neutral icon if isDefault is true, even when this column is the sorted one
    $direction = ($isActive && !$isDefault) ? $sortDirection : null;
    
    $alignClass = match($align) {
        'center' => 'text-center',
        'right' => 'text-right',
        default => 'text-left',
    };
    
    $baseClasses = "table-header {$alignClass}";
    if ($sortable) {
        $baseClasses .= ' table-header-sortable';
    }
    if ($isActive && !$isDefault) {
        $baseClasses .= ' table-header-active';
    }
@endphp

<th {{ $attributes->merge(['class' => $baseClasses]) }}>
@if($sortable)
<button type="button" class="table-sort-btn">
    <span class="table-sort-label">{{ $slot }}</span>
    <span class="table-sort-icons">
        @if($direction === 'asc')
        <x-heroicon-s-arrow-up class="table-sort-icon table-sort-icon-active" />
        @elseif($direction === 'desc')
        <x-heroicon-s-arrow-down class="table-sort-icon table-sort-icon-active" />
        @else
        <x-heroicon-s-chevron-up-down class="table-sort-icon table-sort-icon-neutral" />
        @endif
    </span>
</button>
@else
{{ $slot }}
@endif
</th>
