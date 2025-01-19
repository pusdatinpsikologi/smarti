@props([
    'name',
    'isUseIcon' => false,
    'iconPosition' => 'left',
])

<div class="flex">
    <span
        {{ $attributes->merge(['class' => 'rounded-full border border-badge-outline-blue text-badge-blue font-medium flex gap-1']) }}
    >
        @if ($isUseIcon && $iconPosition === 'left')
            {{ $slot }}
        @endif

        {{ html_entity_decode($name) }}

        @if ($isUseIcon && $iconPosition === 'right')
            {{ $slot }}
        @endif
    </span>
</div>
