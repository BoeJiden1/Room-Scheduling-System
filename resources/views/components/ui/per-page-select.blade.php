@props([
    'options' => [10, 25, 50, 100],
    'selected' => 15,
    'wireModel' => 'perPage',
])

<div {{ $attributes->merge(['class' => 'flex items-center gap-2']) }}>
    <label for="per-page" class="text-sm text-primary-600 whitespace-nowrap">Per page:</label>
    <select 
        id="per-page"
        wire:model.live="{{ $wireModel }}"
        class="input input-sm select w-auto min-w-[70px]"
    >
        @foreach($options as $option)
            <option value="{{ $option }}" @selected($option == $selected)>{{ $option }}</option>
        @endforeach
    </select>
</div>
