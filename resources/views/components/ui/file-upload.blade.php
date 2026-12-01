@props([
    'id' => null,
    'name' => null,
    'accept' => null,
    'multiple' => false,
    'maxSize' => null,        // Max file size in MB (for display only)
    'error' => false,
    'disabled' => false,
    'hint' => null,           // Custom hint text
    'compact' => false,       // Smaller version
])

@php
    $inputId = $id ?? $name ?? 'file-upload-' . uniqid();
    
    $defaultHint = $accept 
        ? 'Accepted: ' . str_replace(',', ', ', $accept)
        : 'PNG, JPG, PDF up to ' . ($maxSize ?? 10) . 'MB';
@endphp

<div 
    x-data="{
        files: [],
        isDragging: false,
        handleFiles(fileList) {
            this.files = Array.from(fileList);
        },
        removeFile(index) {
            this.files.splice(index, 1);
            this.$refs.input.value = '';
        },
        formatSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }
    }"
    {{ $attributes->only(['class', 'wire:model', 'wire:model.live'])->merge(['class' => 'w-full']) }}
>
    <!-- Drop Zone -->
    <label
        for="{{ $inputId }}"
        @dragover.prevent="isDragging = true"
        @dragleave.prevent="isDragging = false"
        @drop.prevent="isDragging = false; handleFiles($event.dataTransfer.files); $refs.input.files = $event.dataTransfer.files"
        :class="{
            'border-primary-500 bg-primary-50': isDragging,
            'border-primary-300 hover:border-primary-400 hover:bg-primary-50/50': !isDragging,
            'border-red-400 bg-red-50': {{ $error ? 'true' : 'false' }},
            'opacity-50 cursor-not-allowed': {{ $disabled ? 'true' : 'false' }},
            'cursor-pointer': !{{ $disabled ? 'true' : 'false' }}
        }"
        class="relative flex flex-col items-center justify-center w-full {{ $compact ? 'py-4 px-4' : 'py-8 px-6' }} border-2 border-dashed rounded-xl transition-all duration-200"
    >
        <!-- Upload Icon -->
        <div 
            class="{{ $compact ? 'w-10 h-10' : 'w-14 h-14' }} rounded-full bg-primary-100 flex items-center justify-center mb-3"
            :class="{ 'bg-primary-200': isDragging }"
        >
            <x-heroicon-o-cloud-arrow-up class="{{ $compact ? 'w-5 h-5' : 'w-7 h-7' }} text-primary-600" />
        </div>

        <!-- Text -->
        <div class="text-center">
            <p class="{{ $compact ? 'text-sm' : 'text-base' }} font-medium text-primary-700">
                <span class="text-primary-600 hover:text-primary-700">Click to upload</span>
                <span class="text-primary-500">or drag and drop</span>
            </p>
            <p class="mt-1 text-xs text-primary-400">
                {{ $hint ?? $defaultHint }}
            </p>
        </div>

        <!-- Hidden Input -->
        <input
            x-ref="input"
            type="file"
            id="{{ $inputId }}"
            name="{{ $name }}"
            class="sr-only"
            @if($accept) accept="{{ $accept }}" @endif
            @if($multiple) multiple @endif
            @disabled($disabled)
            @change="handleFiles($event.target.files)"
            {{ $attributes->except(['class', 'wire:model', 'wire:model.live']) }}
        >
    </label>

    <!-- File List -->
    <template x-if="files.length > 0">
        <ul class="mt-3 space-y-2">
            <template x-for="(file, index) in files" :key="index">
                <li class="flex items-center justify-between p-3 bg-primary-50 border border-primary-200 rounded-lg">
                    <div class="flex items-center gap-3 min-w-0">
                        <!-- File Icon -->
                        <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-primary-100 flex items-center justify-center">
                            <x-heroicon-o-document class="w-4 h-4 text-primary-600" />
                        </div>
                        <!-- File Info -->
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-primary-700 truncate" x-text="file.name"></p>
                            <p class="text-xs text-primary-400" x-text="formatSize(file.size)"></p>
                        </div>
                    </div>
                    <!-- Remove Button -->
                    <button
                        type="button"
                        @click="removeFile(index)"
                        class="flex-shrink-0 p-1.5 text-primary-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                    >
                        <x-heroicon-o-x-mark class="w-4 h-4" />
                    </button>
                </li>
            </template>
        </ul>
    </template>
</div>
