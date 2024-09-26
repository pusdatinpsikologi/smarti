@props([
    'name',
])

<span
    {{ $attributes->merge(['class' => 'rounded-full border border-badge-outline-blue text-badge-blue font-medium']) }}
>
    {{ $name }}
</span>
