<button {{ $attributes->merge(['type' => 'submit', 'class' => 'w-full items-center gap-x-2 rounded-lg
    border border-transparent bg-blue-ui px-4 py-[14px] text-sm font-semibold hover:bg-blue-600
    disabled:pointer-events-none disabled:opacity-50']) }}>
    {{ $slot }}
</button>
