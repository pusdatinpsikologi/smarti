@props([
    'classNames',
])

@php
    $classNames = collect($classNames ?? []);
    $whitespace = ' ';
@endphp

<thead {{ $attributes->merge(['class' => '' . $whitespace . $classNames->get('thead', '')]) }}>
    <tr {{ $attributes->merge(['class' => 'bg-[#D9ECFB] normal-case' . $whitespace . $classNames->get('tr', '')]) }}>
        {{ $slot }}
    </tr>
</thead>
