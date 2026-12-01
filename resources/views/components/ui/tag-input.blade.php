@props([
    'tags' => [],
    'placeholder' => 'Add a tag...',
    'maxTags' => null,
    'allowDuplicates' => false,
    'disabled' => false,
])

<div 
    x-data="{
        tags: @js($tags),
        newTag: '',
        maxTags: {{ $maxTags ?? 'null' }},
        allowDuplicates: {{ $allowDuplicates ? 'true' : 'false' }},
        disabled: {{ $disabled ? 'true' : 'false' }},
        
        addTag() {
            const tag = this.newTag.trim();
            if (!tag) return;
            if (this.maxTags && this.tags.length >= this.maxTags) return;
            if (!this.allowDuplicates && this.tags.includes(tag)) return;
            
            this.tags.push(tag);
            this.newTag = '';
            this.$dispatch('tags-updated', { tags: this.tags });
        },
        
        removeTag(index) {
            if (this.disabled) return;
            this.tags.splice(index, 1);
            this.$dispatch('tags-updated', { tags: this.tags });
        },
        
        handleKeydown(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.addTag();
            } else if (e.key === 'Backspace' && !this.newTag && this.tags.length) {
                this.removeTag(this.tags.length - 1);
            }
        }
    }"
    {{ $attributes->merge(['class' => 'w-full']) }}
>
    <div class="flex flex-wrap gap-2 p-2 border border-primary-300 rounded-lg bg-white focus-within:border-primary-500 focus-within:ring-2 focus-within:ring-primary-500/20 transition-all {{ $disabled ? 'opacity-50 cursor-not-allowed bg-primary-50' : '' }}">
        <!-- Tags -->
        <template x-for="(tag, index) in tags" :key="index">
            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-primary-100 text-primary-700 text-sm rounded-md">
                <span x-text="tag"></span>
                <button 
                    type="button"
                    @click="removeTag(index)"
                    class="text-primary-400 hover:text-primary-600 focus:outline-none"
                    :disabled="disabled"
                    x-show="!disabled"
                >
                    <x-heroicon-o-x-mark class="w-3.5 h-3.5" />
                </button>
            </span>
        </template>
        
        <!-- Input -->
        <input
            type="text"
            x-model="newTag"
            @keydown="handleKeydown"
            @blur="addTag()"
            :placeholder="tags.length === 0 ? '{{ $placeholder }}' : ''"
            :disabled="disabled || (maxTags && tags.length >= maxTags)"
            class="flex-1 min-w-[120px] border-0 p-1 text-sm text-primary-900 placeholder-primary-400 focus:outline-none focus:ring-0 bg-transparent"
        >
    </div>
    
    @if($maxTags)
    <p class="mt-1 text-xs text-primary-500">
        <span x-text="tags.length"></span> / {{ $maxTags }} tags
    </p>
    @endif
</div>
