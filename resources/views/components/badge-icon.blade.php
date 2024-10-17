@props([
    'text',
    'icon',
    'classNames',
])
@php
    $classNames = collect($classNames ?? []);
@endphp

<span
    {{ $attributes->merge(['class' => 'rounded-full  text-xs pr-4 pl-3 py-2 font-medium w-fit flex items-center gap-x-2' . ' ' . $classNames->get('container')]) }}
>
    <x-dynamic-component
        :component="'icon-' . $icon"
        {{ $attributes->merge(['class' => 'h-[12px] w-[12px]' . ' ' . $classNames->get('icon')]) }}
    />
    {{ $text }}
</span>
