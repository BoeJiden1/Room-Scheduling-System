{{-- 
    User Card
    Displays user information based on users table schema:
    - id, first_name, middle_name, last_name, email, password, role, status, phone, department, avatar
--}}
@props([
    'user',                 // User model
    'showContact' => true,
    'showStatus' => true,
    'actions' => true,
])

<x-ui.card {{ $attributes }}>
    <x-ui.card-body>
        <div class="flex items-start gap-4">
            <x-ui.avatar 
                :src="$user->avatar_url"
                :initials="$user->initials" 
                size="lg"
                :alt="$user->full_name"
            />
            
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                    <h3 class="text-lg font-semibold text-primary-900 truncate">
                        {{ $user->full_name }}
                    </h3>
                    <x-user.role-badge :role="$user->role" />
                    
                    @if($showStatus)
                        <x-ui.badge 
                            :variant="$user->status === 'active' ? 'success' : 'secondary'"
                            size="sm"
                        >
                            {{ ucfirst($user->status ?? 'active') }}
                        </x-ui.badge>
                    @endif
                </div>
                
                @if($user->department)
                    <p class="text-sm text-primary-500 mt-1">
                        {{ $user->department }}
                    </p>
                @endif
                
                @if($showContact)
                    <div class="mt-3 space-y-1">
                        <div class="flex items-center gap-2 text-sm text-primary-600">
                            <x-heroicon-o-envelope class="w-4 h-4" />
                            <a href="mailto:{{ $user->email }}" class="hover:text-primary-800 truncate">
                                {{ $user->email }}
                            </a>
                        </div>
                        
                        @if($user->phone)
                            <div class="flex items-center gap-2 text-sm text-primary-600">
                                <x-heroicon-o-phone class="w-4 h-4" />
                                <a href="tel:{{ $user->phone }}" class="hover:text-primary-800">
                                    {{ $user->phone }}
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </x-ui.card-body>
    
    @if($actions && $slot->isNotEmpty())
        <x-ui.card-footer class="flex justify-end gap-2">
            {{ $slot }}
        </x-ui.card-footer>
    @endif
</x-ui.card>
