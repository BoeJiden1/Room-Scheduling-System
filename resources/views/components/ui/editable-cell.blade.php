{{--
    Editable Cell Component
    
    Click or double-click to edit a cell inline.
    
    Usage:
    <x-ui.editable-cell 
        :value="$user->email"
        field="email"
        :id="$user->id"
        wire:change="updateField"
    />
    
    With select dropdown:
    <x-ui.editable-cell 
        :value="$user->role"
        field="role"
        :id="$user->id"
        type="select"
        :options="['admin' => 'Admin', 'instructor' => 'Instructor']"
        wire:change="updateField"
    />
    
    With custom display (badge):
    <x-ui.editable-cell 
        :value="$user->status"
        field="status"
        :id="$user->id"
        type="select"
        :options="['active' => 'Active', 'inactive' => 'Inactive']"
        wire:change="updateField"
    >
        <x-ui.badge variant="success">Active</x-ui.badge>
    </x-ui.editable-cell>
    
    Non-editable (display only):
    <x-ui.editable-cell :value="$user->name" :editable="false" />
--}}
@props([
    'value' => '',
    'field' => null,
    'id' => null,
    'type' => 'text',           // text, email, select, number
    'options' => [],            // For select type
    'editable' => true,
    'trigger' => 'click',       // click, dblclick
    'placeholder' => '-',
    'maxLength' => null,
    'inputClass' => '',
])

@php
    $displayValue = $value ?: $placeholder;
    $triggerEvent = $trigger === 'dblclick' ? '@dblclick' : '@click';
    $wireChange = $attributes->wire('change')->value();
    $hasCustomDisplay = !$slot->isEmpty();
@endphp

@if($editable && $field && $id)
<div 
    x-data="{ 
        editing: false, 
        value: @js($value),
        originalValue: @js($value),
        startEdit() {
            this.editing = true;
            this.$nextTick(() => {
                const input = this.$refs.input;
                if (input) {
                    input.focus();
                    if (input.type === 'text' || input.type === 'email') {
                        input.select();
                    }
                }
            });
        },
        save() {
            if (this.value !== this.originalValue) {
                $wire.{{ $wireChange }}({{ $id }}, '{{ $field }}', this.value);
                this.originalValue = this.value;
            }
            this.editing = false;
        },
        cancel() {
            this.value = this.originalValue;
            this.editing = false;
        }
    }"
    wire:key="editable-{{ $field }}-{{ $id }}-{{ $value }}"
    class="editable-cell"
    {{ $attributes->whereDoesntStartWith('wire:') }}
>
    {{-- Display Mode --}}
    <span 
        x-show="!editing" 
        {{ $triggerEvent }}="startEdit()"
        class="editable-cell-display group cursor-pointer"
    >
        @if($hasCustomDisplay)
            <span class="editable-cell-value">{{ $slot }}</span>
        @else
            <span class="editable-cell-value">{{ $displayValue }}</span>
        @endif
    </span>

    {{-- Edit Mode --}}
    <div x-show="editing" x-cloak class="editable-cell-edit">
        @if($type === 'select')
            <select 
                x-ref="input"
                x-model="value"
                @blur="save()"
                @keydown.enter="save()"
                @keydown.escape="cancel()"
                class="editable-cell-input {{ $inputClass }}"
            >
                @foreach($options as $optionValue => $optionLabel)
                    <option value="{{ $optionValue }}">{{ $optionLabel }}</option>
                @endforeach
            </select>
        @else
            <input 
                x-ref="input"
                type="{{ $type }}"
                x-model="value"
                @blur="save()"
                @keydown.enter="save()"
                @keydown.escape="cancel()"
                @if($maxLength) maxlength="{{ $maxLength }}" @endif
                class="editable-cell-input {{ $inputClass }}"
                placeholder="{{ $placeholder }}"
            >
        @endif
    </div>
</div>
@else
{{-- Non-editable display --}}
<span {{ $attributes }}>{{ $displayValue }}</span>
@endif
