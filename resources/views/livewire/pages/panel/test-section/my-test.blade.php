<?php

use App\Services\MyTests\MyTestServices;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component {
    public function boot()
    {
        $this->testService = new MyTestServices();
    }

    public function mount()
    {
        $this->myTests = $this->testService->getAllTests();
    }
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Tes Anda</h2>
    <div class="px-8">
        {{-- tab --}}
        <div class="flex font-inter">
            <div class="relative">
                <x-icon-search
                    class="absolute bottom-[10px] left-[13px] h-[18px] w-[18px]"
                />
                <input
                    type="text"
                    class="mr-[113px] h-[38px] w-[239px] border-[#E5E7EB] pl-[35px] text-[15px] font-medium outline-0 focus:ring-0"
                    placeholder="Cari Tes"
                    style="border-width: 0 0 1px"
                />
            </div>
            <div class="flex h-[38px] w-[272px] gap-x-[10px] border-b">
                <button class="flex-1 text-[16px] font-medium text-[#1982D2]">
                    <x-icon-clipboard-signature
                        class="inline-block h-[20px] w-[20px] text-[#1982D2]"
                    />
                    Tersedia
                </button>

                <button class="flex-1 text-[16px] font-medium">
                    <x-icon-check-square
                        class="inline-block h-[20px] w-[20px]"
                    />
                    Selesai
                </button>
            </div>
        </div>
        {{-- content --}}
        <div
            class="mt-[41px] flex h-auto w-full flex-wrap gap-x-[30px] gap-y-6 font-inter"
        >
            {{-- card --}}
            <div
                class="max-w-[calc(33.333%-30px)] overflow-hidden rounded-lg border bg-white"
            >
                <img
                    src="https://picsum.photos/316/200"
                    alt=""
                    class="w-[316px]"
                />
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
                        <div
                            class="ml-[16px] h-[1px] flex-1 bg-slate-400"
                        ></div>
                    </div>
                    <div
                        class="flex h-[48px] w-full items-center justify-between"
                    >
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
                        <div
                            class="h-[28px] w-[63px] rounded-xl border-2 border-[#60A5FA] p-1"
                        >
                            <p
                                class="text-center text-xs font-medium text-[#2563EB]"
                            >
                                Shift 1
                            </p>
                        </div>
                    </div>
                    <div class="h-[1px] w-full bg-[#E5E7EB]"></div>
                    <button
                        class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white"
                    >
                        Mulai Tes
                    </button>
                </div>
            </div>
            <div
                class="max-w-[calc(33.333%-30px)] overflow-hidden rounded-lg border bg-white"
            >
                <img
                    src="https://picsum.photos/316/200"
                    alt=""
                    class="w-[316px]"
                />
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
                        <div
                            class="ml-[16px] h-[1px] flex-1 bg-slate-400"
                        ></div>
                    </div>
                    <div
                        class="flex h-[48px] w-full items-center justify-between"
                    >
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
                        <div
                            class="h-[28px] w-[63px] rounded-xl border-2 border-[#60A5FA] p-1"
                        >
                            <p
                                class="text-center text-xs font-medium text-[#2563EB]"
                            >
                                Shift 1
                            </p>
                        </div>
                    </div>
                    <div class="h-[1px] w-full bg-[#E5E7EB]"></div>
                    <button
                        class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white"
                    >
                        Mulai Tes
                    </button>
                </div>
            </div>
            <div
                class="max-w-[calc(33.333%-30px)] overflow-hidden rounded-lg border bg-white"
            >
                <img
                    src="https://picsum.photos/316/200"
                    alt=""
                    class="w-[316px]"
                />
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
                        <div
                            class="ml-[16px] h-[1px] flex-1 bg-slate-400"
                        ></div>
                    </div>
                    <div
                        class="flex h-[48px] w-full items-center justify-between"
                    >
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
                        <div
                            class="h-[28px] w-[63px] rounded-xl border-2 border-[#60A5FA] p-1"
                        >
                            <p
                                class="text-center text-xs font-medium text-[#2563EB]"
                            >
                                Shift 1
                            </p>
                        </div>
                    </div>
                    <div class="h-[1px] w-full bg-[#E5E7EB]"></div>
                    <button
                        class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white"
                    >
                        Mulai Tes
                    </button>
                </div>
            </div>
            <div
                class="max-w-[calc(33.333%-30px)] overflow-hidden rounded-lg border bg-white"
            >
                <img
                    src="https://picsum.photos/316/200"
                    alt=""
                    class="w-[316px]"
                />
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
                        <div
                            class="ml-[16px] h-[1px] flex-1 bg-slate-400"
                        ></div>
                    </div>
                    <div
                        class="flex h-[48px] w-full items-center justify-between"
                    >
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
                        <div
                            class="h-[28px] w-[63px] rounded-xl border-2 border-[#60A5FA] p-1"
                        >
                            <p
                                class="text-center text-xs font-medium text-[#2563EB]"
                            >
                                Shift 1
                            </p>
                        </div>
                    </div>
                    <div class="h-[1px] w-full bg-[#E5E7EB]"></div>
                    <button
                        class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white"
                    >
                        Mulai Tes
                    </button>
                </div>
            </div>
            <div
                class="max-w-[calc(33.333%-30px)] overflow-hidden rounded-lg border bg-white"
            >
                <img
                    src="https://picsum.photos/316/200"
                    alt=""
                    class="w-[316px]"
                />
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
                        <div
                            class="ml-[16px] h-[1px] flex-1 bg-slate-400"
                        ></div>
                    </div>
                    <div
                        class="flex h-[48px] w-full items-center justify-between"
                    >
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
                        <div
                            class="h-[28px] w-[63px] rounded-xl border-2 border-[#60A5FA] p-1"
                        >
                            <p
                                class="text-center text-xs font-medium text-[#2563EB]"
                            >
                                Shift 1
                            </p>
                        </div>
                    </div>
                    <div class="h-[1px] w-full bg-[#E5E7EB]"></div>
                    <button
                        class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white"
                    >
                        Mulai Tes
                    </button>
                </div>
            </div>
            <div
                class="max-w-[calc(33.333%-30px)] overflow-hidden rounded-lg border bg-white"
            >
                <img
                    src="https://picsum.photos/316/200"
                    alt=""
                    class="w-[316px]"
                />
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
                        <div
                            class="ml-[16px] h-[1px] flex-1 bg-slate-400"
                        ></div>
                    </div>
                    <div
                        class="flex h-[48px] w-full items-center justify-between"
                    >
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
                        <div
                            class="h-[28px] w-[63px] rounded-xl border-2 border-[#60A5FA] p-1"
                        >
                            <p
                                class="text-center text-xs font-medium text-[#2563EB]"
                            >
                                Shift 1
                            </p>
                        </div>
                    </div>
                    <div class="h-[1px] w-full bg-[#E5E7EB]"></div>
                    <button
                        class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white"
                    >
                        Mulai Tes
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
