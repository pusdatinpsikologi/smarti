@props([
    'name',
    'isUseIcon' => false,
    'iconPosition' => 'left',
])

<div class="flex items-center justify-center">
    <span
        {{ $attributes->merge(['class' => 'rounded-full border  font-medium flex gap-1']) }}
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
