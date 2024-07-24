<button
    {{ $attributes->merge([
        'type' => 'button',
        'class' => 'items-center gap-x-2 rounded-lg
                    border text-sm font-semibold
                    disabled:pointer-events-none disabled:opacity-50',
    ]) }}>
    {{ $slot }}
</button>
