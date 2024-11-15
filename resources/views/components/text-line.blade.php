@props([
    'classNames',
    'text',
])
@php
    $classNames = collect($classNames ?? []);
@endphp

<div {{ $attributes->merge(['class' => 'flex w-full items-center gap-x-4 ' . $classNames->get('container')]) }}>
    <p
        {{ $attributes->merge(['class' => 'whitespace-nowrap text-[12px] font-medium text-[#1F2937] ' . $classNames->get('text')]) }}
    >
        {{ $text }}
    </p>
    <div {{ $attributes->merge(['class' => 'h-[1px] w-full bg-soft-grey ' . $classNames->get('border')]) }}></div>
</div>
