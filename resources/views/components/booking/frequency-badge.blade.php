{{-- 
    Booking Frequency Badge
    Automatically styles based on BookingFrequency enum
--}}
@props([
    'frequency', // BookingFrequency enum or string: daily, weekly
])

@php
    use App\Enums\BookingFrequency;
    
    $frequencyValue = $frequency instanceof BookingFrequency ? $frequency->value : $frequency;
    
    $variant = match($frequencyValue) {
        'daily' => 'info',
        'weekly' => 'primary',
        default => 'secondary',
    };
    
    $label = $frequency instanceof BookingFrequency ? $frequency->label() : ucfirst($frequencyValue);
@endphp

<x-ui.badge :variant="$variant" {{ $attributes }}>
    {{ $label }}
</x-ui.badge>
