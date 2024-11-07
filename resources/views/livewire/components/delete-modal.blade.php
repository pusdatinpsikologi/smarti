<div class="fixed left-0 top-0 z-50 flex h-full w-full items-center justify-center bg-black/30 backdrop-blur-md">
    <div
        class="relative flex min-h-[307px] w-[400px] flex-col items-center justify-center gap-y-5 rounded-2xl bg-white p-10"
    >
        <x-icon-x class="absolute right-5 top-5 cursor-pointer" wire:click="delete(true)" />
        <x-icon-rounded-warning-icon />
        <div class="text-center">
            <h1 class="mb-[10px] text-2xl font-bold text-[#1F2937]">Hapus {{ $this->title }}</h1>
            <p class="text-base font-medium text-secondary-gray">
                Anda yakin ingin menghapus
                <br />
                {{ $this->message }} Ini?
            </p>
        </div>
        <div class="">
            <button
                class="mr-4 rounded-lg border bg-white px-2 py-2 text-[15px] font-semibold shadow-sm"
                wire:click="delete(false)"
            >
                Hapus
            </button>
            <button
                class="rounded-lg bg-secondary-gray px-2 py-2 text-[15px] font-semibold text-white"
                wire:click="delete(true)"
            >
                Batal
            </button>
        </div>
    </div>
</div>
