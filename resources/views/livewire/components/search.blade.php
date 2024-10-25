@php
    $classNames = collect($classNames ?? []);
@endphp

<div class="{{ $classNames->get('container', '') }} relative h-fit w-fit">
    <x-icon-search class="{{ $classNames->get('icon', '') }} absolute bottom-[11px] left-[13px] h-[18px] w-[18px]" />
    <input
        type="search"
        class="{{ $classNames->get('input', '') }} h-[38px] w-[239px] border-gray-200 bg-transparent pl-[35px] text-[15px] font-medium outline-0 focus:ring-0"
        placeholder="{{ $placeholder }}"
        style="border-width: 0 0 1px"
        wire:model.live="query"
        wire:input.debounce.300ms="search"
    />
</div>
