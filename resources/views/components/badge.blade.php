@props([
    'name',
    'isUseIcon' => false,
])

<div class="flex">
    <span
        {{ $attributes->merge(['class' => 'rounded-full border border-badge-outline-blue text-badge-blue font-medium flex gap-1']) }}
    >
        @if ($isUseIcon)
            <x-icon-test-checklist class="m-auto" />
        @endif

        {{ $name }}
    </span>
</div>
