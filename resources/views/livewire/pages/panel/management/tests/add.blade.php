<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app')] class extends Component {
    public $breadcrumbs = [];
    public $image;
    public $description;

    // tab
    public $options = [];
    public $selectedOptions;

    // accordion
    public $subtestCategory = [];
    public $accordionCategory = [];

    // modal
    public $selectSubtestModal = false;
    public $addSubtestModal = false;
    public function mount()
    {
        $this->breadcrumbs = [
            (object) [
                'name' => 'Tes',
                'icon' => 'file-text',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Tambah Tes',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        for ($i = 1; $i <= 5; $i++) {
            $this->options[] = $i;
        }
        $this->selectedOptions = $this->options[0];
        $this->subtestCategory = [
            (object) [
                'title' => 'Reading Comprehension (RC)',
                'titleIn' => 'Reading Comprehension',
                'isSelected' => false,
            ],
            (object) [
                'title' => 'Induction (IC)',
                'titleIn' => 'Induction',
                'isSelected' => false,
            ],
            (object) [
                'title' => 'Working Memory (WM)',
                'titleIn' => 'Working Memory',
                'isSelected' => false,
            ],
        ];
        foreach ($this->subtestCategory as $key => $value) {
            $this->accordionCategory[] = false;
        }
    }
    public function openAccordion($index)
    {
        $this->accordionCategory[$index] = ! $this->accordionCategory[$index];
    }
    public function modalHandler($source, $secondSource = false)
    {
        if ($source) {
            $this->$source = ! $this->$source;
        }
        if ($secondSource) {
            $this->$secondSource = ! $this->$secondSource;
        }
    }

    public function selectSubtest($index)
    {
        if ($this->subtestCategory[$index]->isSelected) {
            return;
        }
        $this->subtestCategory[$index]->isSelected = true;
    }
    public function debug()
    {
        dd($this->description);
    }
}; ?>

<div class="flex h-screen w-full flex-col gap-y-10 overflow-y-auto pl-9 pr-[56px]">
    <div class="pt-9">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
        <h1 class="mt-3 text-3xl font-bold">Kategori Tes Baru</h1>
    </div>

    {{-- project name --}}
    <div class="w-full">
        <p class="mb-[10px]" wire:click="debug">Nama Tes</p>
        <input
            type="text"
            name=""
            id=""
            value="Tes Intelligence (IQ)"
            style="border-width: 0 0 1px"
            class="w-full border border-[#E4E4E4] bg-transparent text-[30px] font-bold text-blue-ui outline-0 focus:outline-0 focus:ring-0"
            placeholder="Test Name..."
        />
    </div>
    {{-- upload cover img --}}
    <div class="w-full">
        <p class="mb-[10px] text-[14px] font-semibold">Upload Cover Photo</p>
        <div class="">
            <livewire:components.image-uploader :image="$image" :withPreview="true" />
        </div>
    </div>
    {{-- test info --}}
    <div class="flex w-full flex-col gap-y-[15px]">
        {{-- description --}}
        <div class="h-fit">
            <p class="mb-[10px] text-[14px] font-semibold">Deskripsi Tes</p>
            <textarea
                name=""
                class="min-h-[120px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
                id=""
                cols="30"
                rows="10"
                wire:model="description"
            ></textarea>
        </div>
        {{-- tyoe --}}
        <div class="flex w-full gap-x-5 pb-5">
            <div class="flex-1" x-data="{ isDropdownOpen: false }">
                <p class="mb-[10px] text-[14px] font-semibold">Jenis Tes</p>

                <livewire:components.custom-selectbox
                    :selectedOption="$this->selectedOptions"
                    :options="$this->options"
                />
            </div>
            <div class="flex-1">
                <p class="mb-[10px] text-[14px] font-semibold">Jenis Tes</p>

                <input
                    type="text"
                    name=""
                    id=""
                    disabled
                    value="120 menit"
                    class="w-full select-none rounded-lg border border-gray-200 bg-[#F3F4F6] px-4 py-2.5 text-[#D1D5DB] shadow-text-input"
                />
                <p class="mt-[10px] text-xs text-[#1F2937]">
                    Durasi tes terakumulasi berdasarkan kalkulasi durasi subtes
                </p>
            </div>
            <div class="flex-1">
                <p class="mb-[10px] text-[14px] font-semibold">Jenis Tes</p>

                <input
                    onkeypress="return /[0-9]/i.test(event.key)"
                    type="text"
                    name=""
                    id=""
                    disabled
                    value="100"
                    class="w-full select-none rounded-lg border border-gray-200 bg-[#F3F4F6] px-4 py-2.5 text-[#D1D5DB] shadow-text-input"
                />
                <p class="mt-[10px] text-xs text-[#1F2937]">
                    Durasi tes terakumulasi berdasarkan kalkulasi durasi subtes
                </p>
            </div>
        </div>
        {{-- settings --}}
        <div class="flex w-full gap-x-5">
            <div class="flex flex-1 justify-between">
                <p class="text-[14px] font-semibold">Wajib aktifkan kamera</p>
                <label
                    for="group_camera"
                    class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-[#F3F4F6] p-[4px] has-[:checked]:bg-[#2563EB]"
                >
                    <label
                        for="group_camera"
                        class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                    >
                        <input
                            type="checkbox"
                            class="hidden"
                            name="group_camera"
                            id="group_camera"
                            wire:model.live="isSettingGroup"
                        />
                    </label>
                </label>
            </div>
            <div class="flex flex-1 justify-between">
                <div class="">
                    <p class="text-[14px] font-semibold">Penilaian Otomatis</p>
                    <p class="mt-[10px] text-xs text-[#1F2937]">
                        Poin pada tiap soal harus didefinisikan saat tes dibuat
                    </p>
                </div>
                <label
                    for="group_score"
                    class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-[#F3F4F6] p-[4px] has-[:checked]:bg-[#2563EB]"
                >
                    <label
                        for="group_score"
                        class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                    >
                        <input
                            type="checkbox"
                            class="hidden"
                            name="group_score"
                            id="group_score"
                            wire:model.live="isSettingGroup"
                        />
                    </label>
                </label>
            </div>
            <div class="flex flex-1 justify-between">
                <div class="">
                    <p class="text-[14px] font-semibold">Tampilkan Hasil Tes</p>
                    <p class="mt-[10px] text-xs text-[#1F2937]">
                        Hasil tes ditampilkan kepada peserta setelah tes selesai
                    </p>
                </div>
                <label
                    for="group_testResult"
                    class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-[#F3F4F6] p-[4px] has-[:checked]:bg-[#2563EB]"
                >
                    <label
                        for="group_testResult"
                        class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                    >
                        <input
                            type="checkbox"
                            class="hidden"
                            name="group_testResult"
                            id="group_testResult"
                            wire:model.live="isSettingGroup"
                        />
                    </label>
                </label>
            </div>
        </div>
    </div>
    {{-- tes category --}}
    <div class="w-full">
        <p class="text-lg font-semibold">Kategori Tes</p>
        <p class="mt-[10px] text-xs text-[#1F2937]">
            Pilih kategori tes yang tersedia dan masukan subtes pada setiap komponen yang ada di kategori tes ini
        </p>

        <div
            class="mt-[20px] h-fit w-full border border-[#ADDBFF] bg-[#D9ECFB] p-[30px]"
            x-data="{ isDropdownOpen: false }"
        >
            <p class="mb-[10px] text-[14px] font-semibold">Pilih Kategori</p>
            <livewire:components.custom-selectbox :selectedOption="$this->selectedOptions" :options="$this->options" />
            {{-- border --}}
            <div class="mb-[30px] mt-[35px] flex w-full items-center gap-x-4 text-blue-ui">
                <span class="h-[1px] w-full bg-blue-ui"></span>
                <p class="text-base font-medium">Subtes</p>
                <span class="h-[1px] w-full bg-blue-ui"></span>
            </div>
            {{-- accordion --}}
            <div class="flex w-full flex-col gap-y-[30px]">
                @foreach ($this->subtestCategory as $index => $item)
                    <div class="w-full">
                        {{-- titel --}}
                        <div class="flex w-full justify-between ps-[16px]">
                            <p
                                class="{{ $item->isSelected ? 'text-blue-ui' : 'text-[#6B7280]' }} text-[15px] font-medium"
                            >
                                {{ $item->title }}
                            </p>
                            @if ($item->isSelected)
                                <x-icon-chevron-right
                                    class="transition-300 h-[35px] w-[35px] cursor-pointer text-[#1F2937] {{ $this->accordionCategory[$index] ? 'rotate-90' : '' }}"
                                    wire:click="openAccordion('{{ $index }}')"
                                />
                            @else
                                <x-icon-plus
                                    class="transition-300 h-[35px] w-[35px] cursor-pointer text-[#1F2937]"
                                    wire:click="modalHandler('selectSubtestModal')"
                                />
                            @endif
                        </div>
                        {{-- detail --}}
                        <div
                            class="{{ $this->accordionCategory[$index] ? 'flex' : 'hidden' }} mt-5 min-h-[288px] w-full flex-col rounded-lg border border-white bg-[#E6F4FF] p-4"
                        >
                            <div class="flex w-full justify-between">
                                <div class="">
                                    <p class="text-xs">Alat Ukur</p>
                                    <p class="text-lg font-semibold">{{ $item->titleIn }}</p>
                                </div>
                                <div class="flex gap-x-[25px]">
                                    <x-icon-trash-2 class="h-6 w-6 text-[#DC2626]" />
                                    <x-icon-pencil-line class="h-6 w-6 text-[#1F2937]" />
                                </div>
                            </div>

                            <div class="mt-[30px] grid w-full grid-cols-4 gap-y-[30px]">
                                {{-- line 1 --}}
                                <div class="">
                                    <p class="text-xs">Tipe Soal</p>
                                    <p class="text-sm font-medium">Pilihan Ganda</p>
                                </div>
                                <div class="">
                                    <p class="text-xs">Jumlah Soal</p>
                                    <p class="text-sm font-medium">30 soal</p>
                                </div>
                                <div class="">
                                    <p class="text-xs">Point per Soal</p>
                                    <p class="text-sm font-medium">1 Poin</p>
                                </div>
                                <div class="">
                                    <p class="text-xs">Total Point</p>
                                    <p class="text-sm font-medium">20 Poin</p>
                                </div>
                                {{-- line 2 --}}
                                <div class="">
                                    <p class="text-xs">Waktu Pengerjaan Subtes</p>
                                    <p class="text-sm font-medium">25 menit</p>
                                </div>
                                <div class="">
                                    <p class="text-xs">Waktu Pengerjaan Soal</p>
                                    <p class="text-sm font-medium">0 menit</p>
                                </div>
                            </div>
                            <div class="flex flex-1 items-end">
                                <button
                                    type="button"
                                    class="rounded-lg bg-[#DBEAFE] px-[16px] py-[14px] text-[15px] font-semibold text-blue-ui"
                                >
                                    Detail Subtest
                                </button>
                            </div>
                        </div>
                        <div class="mt-5 h-[1px] w-full bg-[#ADDBFF]"></div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="mb-[182px]">
        <x-buttons.primary-button
            type="button"
            :disabled="true"
            class="mr-[10px] w-fit rounded-lg bg-blue-ui px-3 py-3 text-[15px] font-semibold text-white"
        >
            Simpan Tes Baru
        </x-buttons.primary-button>
        <x-buttons.primary-button
            type="button"
            :disabled="false"
            class="w-fit rounded-md border-none bg-transparent px-3 py-3 text-[15px] font-semibold text-[#6B7280] hover:bg-transparent"
        >
            Batal
        </x-buttons.primary-button>
    </div>

    {{-- modal select subtest --}}
    @if ($this->selectSubtestModal)
        <div
            class="fixed left-0 top-0 flex h-screen w-screen items-center justify-center bg-black/30 backdrop-blur-md"
            wire:click="modalHandler('selectSubtestModal')"
        >
            <div
                class="flex h-[90%] w-[80%] flex-col rounded-[20px] bg-white px-[30px] py-[30px]"
                onclick="event.stopPropagation()"
            >
                <div class="mb-[28px] flex w-full items-center justify-between">
                    <p class="font-quicksand text-2xl font-semibold text-[#1F2937]">Pilih Subtest</p>
                    <div class="flex h-fit gap-x-5">
                        <livewire:components.search placeholder="{{ __('Cari Subtes') }}" />
                        <x-buttons.primary-button
                            type="button"
                            :disabled="false"
                            class="mr-[10px] h-full w-fit whitespace-nowrap rounded-lg bg-blue-ui px-3 py-[9.5px] text-[15px] font-semibold text-white"
                            wire:click="modalHandler('addSubtestModal' , 'selectSubtestModal')"
                        >
                            Tambah Subtes
                        </x-buttons.primary-button>
                    </div>
                </div>
                <div class="thin-scrollbar flex w-full flex-1 flex-col gap-y-5 overflow-y-auto">
                    @foreach ($this->subtestCategory as $index => $item)
                        <div
                            class="{{ $item->isSelected ? 'bg-[#F7FBFF]' : 'bg-white' }} flex max-h-fit min-h-[280px] w-full shrink-0 gap-x-5 rounded-lg border p-5"
                        >
                            <div class="flex flex-1 flex-col gap-y-5">
                                <p class="font-quicksand text-lg font-semibold">
                                    <span class="text-blue-ui">Subtes{{ $index + 1 }}</span>
                                    : {{ $item->titleIn }}
                                </p>
                                <p class="w-[65%] text-sm text-[#6B7280]">
                                    Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang
                                    mencakup kemampuan verbal, numerik, dan spasial.
                                </p>
                                <div class="grid w-full grid-cols-4 gap-y-[20px]">
                                    {{-- line 1 --}}
                                    <div class="">
                                        <p class="text-xs">Tipe Soal</p>
                                        <p class="text-sm font-medium">Pilihan Ganda</p>
                                    </div>
                                    <div class="">
                                        <p class="text-xs">Jumlah Soal</p>
                                        <p class="text-sm font-medium">30 soal</p>
                                    </div>
                                    <div class="">
                                        <p class="text-xs">Point per Soal</p>
                                        <p class="text-sm font-medium">1 Poin</p>
                                    </div>
                                    <div class="">
                                        <p class="text-xs">Total Point</p>
                                        <p class="text-sm font-medium">20 Poin</p>
                                    </div>
                                    {{-- line 2 --}}
                                    <div class="">
                                        <p class="text-xs">Waktu Pengerjaan</p>
                                        <p class="text-sm font-medium">25 menit</p>
                                    </div>
                                    <div class="">
                                        <p class="text-xs">Waktu Pengerjaan</p>
                                        <p class="text-sm font-medium">0 menit</p>
                                    </div>
                                </div>
                            </div>
                            {{-- right --}}
                            <div class="flex h-full w-[300px] shrink-0 flex-col">
                                <div class="flex w-full justify-between">
                                    <p class="font-quicksand text-[15px] font-semibold text-[#1F2937]">Opsi Tes</p>
                                    <button
                                        class="rounded-lg border border-blue-ui px-3 py-1 text-[15px] font-medium text-blue-ui"
                                        wire:click="selectSubtest('{{ $index }}')"
                                    >
                                        Pilih
                                    </button>
                                </div>
                                <div class="flex flex-col justify-center">
                                    <div class="mt-5 flex gap-x-3 py-[5px]">
                                        <x-icon-check class="text-[#2563EB]" />
                                        <p class="text-xs text-[#1F2937]">Acak Soal Otomatis</p>
                                    </div>
                                    <div class="flex gap-x-3 py-[5px]">
                                        <x-icon-check class="text-[#2563EB]" />
                                        <p class="text-xs text-[#1F2937]">Kembali ke Partanyaan Sebelumnya</p>
                                    </div>
                                    <div class="flex gap-x-3 py-[5px]">
                                        <x-icon-check class="text-[#2563EB]" />
                                        <p class="text-xs text-[#1F2937]">Acak Jawaban Otomatis</p>
                                    </div>
                                    <div class="flex gap-x-3 py-[5px]">
                                        <x-icon-check class="text-[#2563EB]" />
                                        <p class="text-xs text-[#1F2937]">Batasi Waktu Pengerjaan</p>
                                    </div>
                                </div>
                                <div class="flex flex-1 items-end justify-end gap-x-[25px]">
                                    <x-icon-trash-2 class="h-6 w-6 cursor-pointer text-[#DC2626]" />
                                    <x-icon-pencil-line class="h-6 w-6 cursor-pointer text-[#1F2937]" />
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @if ($this->addSubtestModal)
        <div
            class="fixed left-0 top-0 flex h-screen w-screen items-center justify-center bg-black/30 backdrop-blur-md"
            wire:click="modalHandler('addSubtestModal')"
            x-data="{ isDropdownOpen: false }"
        >
            <div
                class="thin-scrollbar flex h-[90%] w-[80%] flex-col overflow-y-auto rounded-[20px] bg-white px-[30px] py-[30px]"
                onclick="event.stopPropagation()"
            >
                <p class="font-quicksand text-2xl font-semibold text-[#1F2937]">Buat Subtest</p>
                <p class="text-sm font-semibold text-[#1F2937]">Nama Subtest</p>
                <input
                    type="text"
                    name=""
                    id=""
                    class="mt-[10px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
                />
                <p class="mt-5 text-sm font-semibold text-[#1F2937]">Pilih Komponen</p>
                <livewire:components.custom-selectbox
                    :selectedOption="$this->selectedOptions"
                    :options="$this->options"
                />
                {{-- border --}}
                <div class="mb-[30px] mt-[35px] flex w-full items-center gap-x-4 text-[#6B7280]">
                    <span class="h-[1px] w-full bg-[#6B7280]"></span>
                    <p class="text-base font-medium">Pengaturan</p>
                    <span class="h-[1px] w-full bg-[#6B7280]"></span>
                </div>
                {{-- settings --}}
                <div class="mb-5 flex w-full gap-x-5">
                    <div class="flex flex-1 justify-between border-b pb-5">
                        <p class="text-[14px] font-semibold">Acak Jawaban Otomatis</p>
                        <label
                            for="group_random_answer"
                            class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-[#F3F4F6] p-[4px] has-[:checked]:bg-[#2563EB]"
                        >
                            <label
                                for="group_random_answer"
                                class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                            >
                                <input
                                    type="checkbox"
                                    class="hidden"
                                    name="group_random_answer"
                                    id="group_random_answer"
                                    wire:model.live="isSettingGroup"
                                />
                            </label>
                        </label>
                    </div>
                    <div class="flex flex-1 justify-between border-b pb-5">
                        <p class="text-[14px] font-semibold">Kembali ke pertanyaan sebelumnya</p>
                        <label
                            for="group_backToPreviousQuestion"
                            class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-[#F3F4F6] p-[4px] has-[:checked]:bg-[#2563EB]"
                        >
                            <label
                                for="group_backToPreviousQuestion"
                                class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                            >
                                <input
                                    type="checkbox"
                                    class="hidden"
                                    name="group_backToPreviousQuestion"
                                    id="group_backToPreviousQuestion"
                                    wire:model.live="isSettingGroup"
                                />
                            </label>
                        </label>
                    </div>
                </div>
                <div class="flex w-full gap-x-5">
                    <div class="flex flex-1 justify-between border-b pb-5">
                        <p class="text-[14px] font-semibold">Acak Soal Otomatis</p>
                        <label
                            for="group_random_question"
                            class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-[#F3F4F6] p-[4px] has-[:checked]:bg-[#2563EB]"
                        >
                            <label
                                for="group_random_question"
                                class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                            >
                                <input
                                    type="checkbox"
                                    class="hidden"
                                    name="group_random_question"
                                    id="group_random_question"
                                    wire:model.live="isSettingGroup"
                                />
                            </label>
                        </label>
                    </div>
                    <div class="flex flex-1 justify-between border-b pb-5">
                        <p class="text-[14px] font-semibold">Batasi Waktu Pengerjaan Subtes</p>
                        <label
                            for="group_subtest_duration"
                            class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-[#F3F4F6] p-[4px] has-[:checked]:bg-[#2563EB]"
                        >
                            <label
                                for="group_subtest_duration"
                                class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                            >
                                <input
                                    type="checkbox"
                                    class="hidden"
                                    name="group_subtest_duration"
                                    id="group_subtest_duration"
                                    wire:model.live="isSettingGroup"
                                />
                            </label>
                        </label>
                    </div>
                </div>
                <div class="mt-5 flex w-full gap-x-5 border-b pb-5">
                    <div class="grid w-1/2 grid-cols-3 gap-x-[10px] gap-y-5">
                        <div class="">
                            <p>Jumlah Soal</p>
                            <input
                                type="text"
                                name=""
                                id=""
                                class="mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
                            />
                        </div>
                        <div class="">
                            <p>Jumlah Soal</p>
                            <input
                                type="text"
                                name=""
                                id=""
                                class="mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
                            />
                        </div>
                        <div class="">
                            <p>Jumlah Soal</p>
                            <input
                                type="text"
                                name=""
                                id=""
                                class="mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
                            />
                        </div>
                        {{-- row 2 --}}
                        <div class="">
                            <p>Jumlah Soal</p>
                            <input
                                type="text"
                                name=""
                                id=""
                                class="mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
                            />
                        </div>
                        <div class="">
                            <p>Jumlah Soal</p>
                            <input
                                type="text"
                                name=""
                                id=""
                                class="mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
                            />
                        </div>
                        <div class="">
                            <p>Jumlah Soal</p>
                            <input
                                type="text"
                                name=""
                                id=""
                                class="mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
                            />
                        </div>
                    </div>
                    <div class="w-1/2">
                        <div class="">
                            <p>Jumlah Waktu Pengerjaan Subtes (menit)</p>
                            <input
                                type="text"
                                name=""
                                id=""
                                class="mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
                            />
                        </div>
                    </div>
                </div>
                <div class="mt-5">
                    <x-buttons.primary-button
                        type="button"
                        :disabled="false"
                        class="mr-[10px] w-fit rounded-lg bg-blue-ui px-3 py-3 text-[15px] font-semibold text-white"
                    >
                        Simpan Subtes
                    </x-buttons.primary-button>
                    <x-buttons.primary-button
                        type="button"
                        :disabled="false"
                        class="w-fit rounded-md border-none bg-transparent px-3 py-3 text-[15px] font-semibold text-[#6B7280] hover:bg-transparent"
                    >
                        Batal
                    </x-buttons.primary-button>
                </div>
            </div>
        </div>
    @endif
</div>
