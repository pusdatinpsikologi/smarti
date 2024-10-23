@props(['title', 'description' => null, 'classNames'])
@php
    $classNames = collect($classNames ?? []);
@endphp

<div {{ $attributes->merge(['class' => 'w-full ' . $classNames->get('container')]) }}>
    <div class="mb-5">
        <p class="text-lg font-semibold">{{ $title }}</p>
        @if ($description)
            <p class="text-xs font-normal text-[#6B7280]">
                {{ $description }}
            </p>
        @endif
    </div>
    <div
        {{ $attributes->merge(['class' => 'flex w-full rounded-2xl border border-[#ADDBFF] bg-[#D9ECFB] p-6' . ' ' . ($classNames->get('card') ? $classNames->get('card') : 'flex-col')]) }}>
        {{ $slot }}
    </div>
</div>
