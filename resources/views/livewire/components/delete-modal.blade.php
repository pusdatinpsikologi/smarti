<div class="w-full h-full bg-black/30 backdrop-blur-md fixed top-0 left-0 z-50 flex justify-center items-center">
    <div
        class="w-[400px] min-h-[307px] bg-white rounded-2xl flex flex-col justify-center items-center p-10 gap-y-5 relative">
        <x-icon-x class="absolute top-5 right-5 cursor-pointer" wire:click="delete(true)" />
        <x-icon-rounded-warning-icon />
        <div class="text-center">
            <h1 class="text-[#1F2937] font-bold text-2xl mb-[10px]">Hapus {{ $this->title }}</h1>
            <p class="text-[#6B7280] font-medium text-base">Anda yakin ingin menghapus {{ $this->title }} <br>
                ‘{{ $this->message }}’</p>
        </div>
        <div class="">
            <button class="px-2 py-2 bg-white border rounded-lg mr-4 font-semibold text-[15px] shadow-sm"
                wire:click='delete(false)'>Hapus</button>
            <button class="px-2 py-2 bg-[#6B7280] text-white  rounded-lg font-semibold text-[15px]"
                wire:click="delete(true)">Batal</button>
        </div>
    </div>
</div>
