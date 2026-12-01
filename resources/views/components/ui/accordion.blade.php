@props([
    'multiple' => false,      // Allow multiple items open
])

<div 
    x-data="{ 
        activeItems: [],
        multiple: {{ $multiple ? 'true' : 'false' }},
        toggle(id) {
            if (this.multiple) {
                const index = this.activeItems.indexOf(id);
                if (index === -1) {
                    this.activeItems.push(id);
                } else {
                    this.activeItems.splice(index, 1);
                }
            } else {
                this.activeItems = this.activeItems.includes(id) ? [] : [id];
            }
        },
        isOpen(id) {
            return this.activeItems.includes(id);
        }
    }"
    {{ $attributes->merge(['class' => 'divide-y divide-primary-200 border border-primary-200 rounded-xl overflow-hidden']) }}
>
    {{ $slot }}
</div>
