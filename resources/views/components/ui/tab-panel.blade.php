@props([
    'name',
])

<div
    id="tabpanel-{{ $name }}"
    role="tabpanel"
    aria-labelledby="tab-{{ $name }}"
    :hidden="activeTab !== '{{ $name }}'"
    x-show="activeTab === '{{ $name }}'"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 translate-y-1"
    x-transition:enter-end="opacity-100 translate-y-0"
    tabindex="0"
    {{ $attributes }}
>
    {{ $slot }}
</div>
