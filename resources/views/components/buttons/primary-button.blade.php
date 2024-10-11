@props([
    'disabled' => false,
])

<button
    {{
        $attributes->merge([
            'type' => 'submit',
            'class' => 'items-center gap-x-2 rounded-lg border bg-blue-ui font-semibold hover:bg-blue-600 disabled:pointer-events-none disabled:opacity-50',
        ])
    }}
    @if ($disabled) disabled @endif
>
    {{ $slot }}
</button>
