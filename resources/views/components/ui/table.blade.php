{{--
    Table Component
    
    Usage:
    <x-ui.table hover striped>
        <thead>
            <tr>
                <x-ui.table-header sortable field="name" :sortField="$sortField" :sortDirection="$sortDirection" wire:click="sort('name')">
                    Name
                </x-ui.table-header>
                <x-ui.table-header sortable field="email" :sortField="$sortField" :sortDirection="$sortDirection" wire:click="sort('email')">
                    Email
                </x-ui.table-header>
                <x-ui.table-header>Actions</x-ui.table-header>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>John Doe</td>
                <td>john@example.com</td>
                <td>...</td>
            </tr>
        </tbody>
    </x-ui.table>
--}}
@props([
    'striped' => false,
    'hover' => false,
    'bordered' => false,
    'compact' => false,
])

@php
    $classes = 'table';
    if ($striped) $classes .= ' table-striped';
    if ($hover) $classes .= ' table-hover';
    if ($bordered) $classes .= ' table-bordered';
    if ($compact) $classes .= ' table-compact';
@endphp

<table {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</table>
