<div>
    <div class="flex w-[316px] flex-col overflow-hidden rounded-lg border bg-white">
        <div class="h-[200px] w-full">
            <img
                src="/private/thumbnails/career-interest-test.jpg"
                alt="thumbnail test"
                class="h-full w-full object-cover"
            />
        </div>

        <div class="flex flex-1 flex-col gap-y-[16px] p-[20px]">
            <div class="flex justify-between">
                <h1 class="text-base font-semibold">Tes Intelegensi (IQ)</h1>
                <button>
                    <x-bookmark-svg
                        stroke="#1982D2"
                        {{-- fill="{{ $test->is_favorite ? '#1982D2' : 'none' }}" --}}
                        fill="none"
                        width="20px"
                        height="20px"
                        cursor="default"
                    />
                </button>
            </div>
            <p class="text-sm font-normal">
                Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang mencakup kemampuan
                verbal, numerik, dan spasial.
            </p>
            <div class="flex items-center">
                <p class="text-xs font-medium">Jadwal Tes</p>
                <div class="ml-[16px] h-[1px] flex-1 bg-slate-400"></div>
            </div>

            {{-- mytestcard --}}
            <div class="flex h-[48px] w-full items-center justify-between">
                {{-- date & time --}}
                <div class="">
                    <div class="mb-[8px] flex">
                        <x-icon-calendar-check-2 />
                        <p class="ms-[8px] text-sm font-medium">19 Agustus 2024</p>
                    </div>
                    <div class="flex">
                        <x-icon-clock-5 class="h-[16px] w-[16px]" />
                        <p class="ms-[8px] text-sm font-medium">09.00 - 10.00 WIB</p>
                    </div>
                </div>

                <x-badge name="Shift 1" class="px-3 py-1 text-xs" />
            </div>
            <div class="h-[1px] w-full bg-gray-200"></div>

            @if (true)
                <a href="/my-test/123/feedback" wire:navigate>
                    <x-buttons.primary-button
                        type="button"
                        :disabled="false"
                        class="h-[46px] w-full rounded-lg bg-[#F3D400] text-[15px] font-semibold hover:bg-[#F3D400]"
                    >
                        Berikan Feedback
                    </x-buttons.primary-button>
                </a>
            @else
                <div class="flex h-[46px] w-full items-center justify-center gap-x-[10px] *:text-[#D1D5DB]">
                    <x-icon-check />
                    <p>Berikan Feedback</p>
                </div>
            @endif
        </div>
    </div>
</div>
