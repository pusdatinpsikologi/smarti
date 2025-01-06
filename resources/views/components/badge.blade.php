@props([
    'name',
    'isUseIcon' => false,
])

<div class="flex">
    <span
        {{ $attributes->merge(['class' => 'rounded-full border border-badge-outline-blue text-badge-blue font-medium flex gap-1']) }}
    >
        @if ($isUseIcon)
            {{ $slot }}
        @endif

        {{ html_entity_decode($name) }}
    </span>
</div>
