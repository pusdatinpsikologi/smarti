<div class="fixed left-0 top-0 z-20 flex h-full w-full items-center justify-center bg-black/40">
    <div
        class="relative flex min-h-[307px] w-[400px] flex-col items-center justify-center gap-y-5 rounded-2xl bg-white p-10"
    >
        @if ($this->showExitButton)
            <div class="transition-300 absolute right-5 top-5 cursor-pointer rounded-full p-2 hover:bg-gray-200">
                <x-icon-x class="h-5 w-5" wire:click="confirm('close')" />
            </div>
        @endif

        <x-icon-rounded-warning-icon />
        <div class="text-center">
            <h1 class="mb-[10px] text-2xl font-bold text-[#1F2937]">{{ __('Konfirmasi') }}</h1>
            <p class="text-base font-medium text-secondary-gray">
                {{ $this->message }}
            </p>
        </div>
        <div class="flex gap-2">
            <button
                @class([
                    'transition-300 mr-4 h-[38px] rounded-lg border bg-white px-2 py-2 text-[15px] font-semibold shadow-sm hover:bg-gray-100',
                    'w-[61px]' => $positive_confirm_text === 'Ya',
                    'w-auto' => $positive_confirm_text !== 'Ya',
                ])
                wire:click="confirm(true)"
                wire:loading.attr="disabled"
            >
                {{ $positive_confirm_text }}
            </button>
            <button
                @class([
                    'transition-300 h-[38px] w-[61px] rounded-lg bg-secondary-gray px-2 py-2 text-[15px] font-semibold text-white hover:bg-gray-600',
                    'w-[61px]' => $negative_confirm_text === 'Batal',
                    'w-auto' => $negative_confirm_text !== 'Batal',
                ])
                wire:click="confirm(false)"
            >
                {{ $negative_confirm_text }}
            </button>
        </div>
    </div>
</div>
