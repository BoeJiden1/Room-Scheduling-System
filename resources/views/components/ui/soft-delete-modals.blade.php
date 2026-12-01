@props([
    'showRestoreModal' => false,
    'showForceDeleteModal' => false,
    'restoringName' => null,
    'forceDeleteName' => null,
    'canForceDelete' => false,
    'forceDeleteBlockMessage' => null,
    'modelLabel' => 'Item',
])

<!-- Restore Confirmation Modal -->
@if($showRestoreModal)
<div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-data x-on:keydown.escape.window="$wire.closeRestoreModals()">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div wire:click="closeRestoreModals" class="fixed inset-0 bg-black/50 transition-opacity"></div>

        <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full mx-auto z-10">
            <div class="p-6 text-center">
                <div class="w-16 h-16 bg-success-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <x-heroicon-o-arrow-uturn-left class="w-8 h-8 text-success-600" />
                </div>
                <h3 class="text-lg font-semibold text-primary-900 mb-2">Restore {{ $modelLabel }}</h3>
                <p class="text-primary-600 mb-6">
                    Are you sure you want to restore <span class="font-medium">{{ $restoringName }}</span>?
                    This will make it active again.
                </p>
                <div class="flex gap-3 justify-center">
                    <button wire:click="closeRestoreModals" class="btn btn-outline btn-md">Cancel</button>
                    <button wire:click="restoreModel" class="btn btn-success btn-md" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="restoreModel">Restore {{ $modelLabel }}</span>
                        <span wire:loading wire:target="restoreModel">
                            <span class="spinner spinner-sm"></span>
                            Restoring...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Force Delete Confirmation Modal -->
@if($showForceDeleteModal)
<div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-data x-on:keydown.escape.window="$wire.closeRestoreModals()">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div wire:click="closeRestoreModals" class="fixed inset-0 bg-black/50 transition-opacity"></div>

        <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full mx-auto z-10">
            <div class="p-6 text-center">
                <div class="w-16 h-16 {{ $canForceDelete ? 'bg-red-100' : 'bg-amber-100' }} rounded-full flex items-center justify-center mx-auto mb-4">
                    @if($canForceDelete)
                        <x-heroicon-o-exclamation-triangle class="w-8 h-8 text-red-600" />
                    @else
                        <x-heroicon-o-no-symbol class="w-8 h-8 text-amber-600" />
                    @endif
                </div>
                <h3 class="text-lg font-semibold text-primary-900 mb-2">
                    {{ $canForceDelete ? 'Permanently Delete' : 'Cannot Delete' }} {{ $modelLabel }}
                </h3>
                
                @if($canForceDelete)
                    <p class="text-primary-600 mb-6">
                        Are you sure you want to <span class="text-red-600 font-medium">permanently delete</span> 
                        <span class="font-medium">{{ $forceDeleteName }}</span>? 
                        <span class="text-red-600">This action cannot be undone.</span>
                    </p>
                    <div class="flex gap-3 justify-center">
                        <button wire:click="closeRestoreModals" class="btn btn-outline btn-md">Cancel</button>
                        <button wire:click="forceDeleteModel" class="btn btn-danger btn-md" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="forceDeleteModel">Delete Permanently</span>
                            <span wire:loading wire:target="forceDeleteModel">
                                <span class="spinner spinner-sm"></span>
                                Deleting...
                            </span>
                        </button>
                    </div>
                @else
                    <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 mb-6">
                        <p class="text-amber-800 text-sm">
                            {{ $forceDeleteBlockMessage }}
                        </p>
                    </div>
                    <p class="text-primary-500 text-sm mb-6">
                        You must remove or delete related records before permanently deleting this {{ strtolower($modelLabel) }}.
                    </p>
                    <button wire:click="closeRestoreModals" class="btn btn-outline btn-md">Close</button>
                @endif
            </div>
        </div>
    </div>
</div>
@endif
