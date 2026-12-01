{{-- 
    User Avatar with name/email
    Shows avatar with optional user info beside it
--}}
@props([
    'user',                 // User model or object with name, email, avatar
    'size' => 'md',
    'showName' => true,
    'showEmail' => false,
    'showRole' => false,
])

@php
    $initials = $user?->initials ?? 'U';
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center gap-3']) }}>
    <x-ui.avatar 
        :src="$user->avatar_url ?? null" 
        :initials="$initials" 
        :size="$size" 
        :alt="$user->full_name ?? 'User'"
    />
    
    @if($showName || $showEmail || $showRole)
        <div class="min-w-0">
            @if($showName)
                <p class="text-sm font-medium text-primary-900 truncate">
                    {{ $user->full_name ?? 'Unknown User' }}
                </p>
            @endif
            @if($showEmail && isset($user->email))
                <p class="text-xs text-primary-500 truncate">
                    {{ $user->email }}
                </p>
            @endif
            @if($showRole && isset($user->role))
                <x-user.role-badge :role="$user->role" class="mt-1" />
            @endif
        </div>
    @endif
</div>
