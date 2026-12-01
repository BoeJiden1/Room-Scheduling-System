{{-- 
    Booking Status Badge
    Automatically styles based on booking status from the BookingStatus enum
--}}
@props([
    'status', // BookingStatus enum or string: pending, confirmed, cancelled
])

@php
    use App\Enums\BookingStatus;
    
    $statusValue = $status instanceof BookingStatus ? $status->value : $status;
    
    $variant = match($statusValue) {
        'confirmed' => 'success',
        'pending' => 'warning',
        'cancelled' => 'danger',
        default => 'secondary',
    };
    
    $icon = match($statusValue) {
        'confirmed' => 'check',
        'pending' => 'clock',
        'cancelled' => 'x',
        default => null,
    };
    
    $label = $status instanceof BookingStatus ? $status->label() : ucfirst($statusValue);
@endphp

<x-ui.badge :variant="$variant" :icon="$icon" {{ $attributes }}>
    {{ $label }}
</x-ui.badge>
