<div
    x-data="setupEditor(@entangle($attributes['wire:model']))"
    x-init="() => init($refs.editor)"
    wire:ignore
    {{ $attributes->whereDoesntStartWith('wire:model') }}
>
    <div class="rounded-lg border bg-white">
        <div class="mb-2 flex space-x-1 border-gray-100 p-2">
            <div x-data="{ isBold: false }">
                <button
                    :class="{'bg-gray-[#E5E7EB] text-white': isBold,'bg-white hover:bg-gray-200 rounded-xl': !isBold}"
                    @click="toggleBold(); isBold = !isBold"
                    class="p-1"
                >
                    <x-icon-bold-toolbar />
                </button>
            </div>
            <div x-data="{ isItalic: false }">
                <button
                    :class="{'bg-gray-[#E5E7EB] text-white': isItalic,'bg-white hover:bg-gray-200 rounded-xl': !isItalic}"
                    @click="toggleBold(); isItalic = !isItalic"
                    class="p-1"
                >
                    <x-icon-italic-toolbar />
                </button>
            </div>
        </div>

        <div x-ref="editor"></div>
    </div>
</div>
