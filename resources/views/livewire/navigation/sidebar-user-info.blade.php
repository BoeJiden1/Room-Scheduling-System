<a href="{{ route('profile') }}" wire:navigate class="block px-4 py-4 border-t border-primary-200 hover:bg-primary-50 transition-colors duration-150">
    <div class="flex items-center gap-3">
        <x-ui.avatar 
            :src="$avatarUrl" 
            :initials="$initials ?? 'U'" 
            size="md"
            :alt="$fullName ?? 'User'"
        />
        <div class="flex-1 min-w-0">
            <p class="text-sm font-medium text-primary-900 truncate">{{ $fullName ?? 'User' }}</p>
            @if($role)
                <x-user.role-badge :role="$role" class="mt-1" />
            @else
                <span class="text-xs text-primary-500">Guest</span>
            @endif
        </div>
        <x-heroicon-m-chevron-right class="w-4 h-4 text-primary-400" />
    </div>
</a>
