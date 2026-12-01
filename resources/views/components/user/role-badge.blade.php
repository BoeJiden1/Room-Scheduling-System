{{-- 
    User Role Badge
    Automatically styles based on user role from the UserRole enum
--}}
@props([
    'role', // UserRole enum or string: admin, instructor
])

@php
    use App\Enums\UserRole;
    
    $roleValue = $role instanceof UserRole ? $role->value : $role;
    
    $variant = match($roleValue) {
        'admin' => 'primary',
        'instructor' => 'info',
        default => 'secondary',
    };
    
    $icon = match($roleValue) {
        'admin' => 'shield',
        'instructor' => 'user',
        default => null,
    };
    
    $label = $role instanceof UserRole ? $role->label() : ucfirst($roleValue);
@endphp

<x-ui.badge :variant="$variant" :icon="$icon" {{ $attributes }}>
    {{ $label }}
</x-ui.badge>
