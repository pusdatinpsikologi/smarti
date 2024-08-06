<div class="max-w-[calc(33.333%-30px)] overflow-hidden rounded-lg border bg-white">
    <img src="https://picsum.photos/316/200" alt="" class="w-[316px]" />
    {{-- desc --}}
    <div class="flex flex-col gap-y-[16px] p-[20px]">
        <h1 class="text-base font-semibold">
            Tes Intelegensi (IQ)
        </h1>
        <p class="text-sm font-normal">
            Tes Intelegensi digunakan untuk penilaian tingkat
            kemampuan kognitif seseorang, yang mencakup kemampuan
            verbal, numerik, dan spasial.
        </p>
        <div class="flex items-center">
            <p class="text-xs font-medium">Jadwal Tes</p>
            <div class="ml-[16px] h-[1px] flex-1 bg-slate-400"></div>
        </div>
        <div class="flex h-[48px] w-full items-center justify-between">
            {{-- date & time --}}
            <div class="">
                <div class="mb-[8px] flex">
                    <x-icon-calendar-check-2 />
                    <p class="ms-[8px] text-sm font-medium">
                        19 Agustus 2024
                    </p>
                </div>
                <div class="flex">
                    <x-icon-clock-5 class="h-[16px] w-[16px]" />
                    <p class="ms-[8px] text-sm font-medium">
                        09.00 - 10.00 WIB
                    </p>
                </div>
            </div>
            <div class="h-[28px] w-[63px] rounded-xl border-2 border-[#60A5FA] p-1">
                <p class="text-center text-xs font-medium text-[#2563EB]">
                    Shift 1
                </p>
            </div>
        </div>
        <div class="h-[1px] w-full bg-[#E5E7EB]"></div>
        <button class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white">
            Mulai Tes
        </button>
    </div>
</div>
