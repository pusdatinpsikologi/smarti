@props([
    'classNames',
])

@php
    $classNames = collect($classNames ?? []);
@endphp

<thead {{ $attributes->merge(['class' => "{$classNames->get('thead', '')}"]) }}>
    <tr {{ $attributes->merge(['class' => "bg-[#D9ECFB] normal-case {$classNames->get('tr', '')}"]) }}>
        {{ $slot }}
    </tr>
</thead>
