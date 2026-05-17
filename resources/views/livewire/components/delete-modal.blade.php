<div class="fixed left-0 top-0 z-20 flex h-full w-full items-center justify-center bg-black/40">
    <div
        class="relative flex min-h-[307px] w-[400px] flex-col items-center justify-center gap-y-5 rounded-2xl bg-white p-10">
        <div class="transition-300 absolute right-5 top-5 cursor-pointer rounded-full p-2 hover:bg-gray-200">
            <x-icon-x class="h-5 w-5" wire:click="delete(true)" />
        </div>
        <x-icon-rounded-warning-icon />
        <div class="text-center">
            <h1 class="mb-[10px] text-2xl font-bold text-[#1F2937]">{{ __('Hapus') }} {{ $this->title }}</h1>
            <p class="text-base font-medium text-secondary-gray">
                @if ($this->isproject)
                {{ __('Hapus Proyek akan menghapus seluruh tes yang sudah dipublikasi dan yang sudah dikerjakan oleh peserta. Apakah Anda yakin ingin menghapus Proyek ini?') }}
                @else
                {{ __('Apakah anda ingin menghapus') }}
                <br />
                {{ $this->message }} {{ __('Ini') }}?
                @endif

            </p>
        </div>
        <div class="">
            <button
                class="transition-300 mr-4 h-[38px] w-[71px] rounded-lg border bg-white px-2 py-2 text-[15px] font-semibold shadow-sm hover:bg-gray-100"
                wire:click="delete(false)">
                {{ __('Hapus') }}
            </button>
            <button
                class="transition-300 h-[38px] w-[61px] rounded-lg bg-secondary-gray px-2 py-2 text-[15px] font-semibold text-white hover:bg-gray-600"
                wire:click="delete(true)">
                {{ __('Batal') }}
            </button>
        </div>
    </div>
</div>
