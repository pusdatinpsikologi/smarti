<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    public $list_of_company;
    public $selected_company;

    public $companies = [
        'Google',
        'Apple',
        'Microsoft',
        'Amazon',
        'Facebook',
        'Tesla',
        'Netflix',
        'Samsung',
        'Intel',
        'IBM',
    ];
    public $projectData;
    public $selectBoxPhoneConfig;
    public $breadcrumbs = [];

    public $isSettingGroup;
    public $image;
    public $DropdownData;
    public $isModalDataOpen = false;

    // staff data
    public $staffLists = [];

    // test data
    public $selectedTest = null;
    public $testDisable = true;
    public $isTestDropdownOpen = false;
    public $modalDataReference;
    public $testModalData;
    public $availableTest = [];

    public function mount()
    {
        $this->projectData = (object) [];
        $this->projectData->test = new stdClass();
        $this->breadcrumbs = [
            (object) [
                'name' => 'Proyek',
                'icon' => 'briefcase',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Ubah Proyek',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
        $this->selectBoxPhoneConfig = (object) [
            'border' => 'right',
            'rounded' => false,
            'icon' => true,
        ];
        $this->staffLists = [
            'staff' => [
                'Microsoft' => [
                    (object) [
                        'peran' => 'Microsoft',
                        'akses' => 'Samsung',
                        'nama' => 'Apple',
                    ],
                    (object) [
                        'peran' => 'Microsoft',
                        'akses' => 'Samsung',
                        'nama' => 'Joko',
                    ],
                ],
            ],
        ];
        $this->modalDataReference = [
            (object) [
                'title' => 'Tes Intelligence (IQ)',
                'desc' =>
                    'Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang mencakup kemampuan verbal, numerik, dan spasial.',
                'totalQuestion' => '20',
                'duration' => '120',
            ],
            (object) [
                'title' => 'Tes Bakat Karir',
                'desc' =>
                    'Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang mencakup kemampuan verbal, numerik, dan spasial.',
                'totalQuestion' => '20',
                'duration' => '120',
            ],
        ];
        $this->testModalData = $this->modalDataReference;
        $this->availableTest[] = (object) [
            'title' => 'test',
            'desc' => 'test123',
            'date' => '17 Oktober',
            'duration' => '200',
            'totalQuestion' => '50',
            'shift' => '1',
            'type' => 'paid',
            'price' => '100000',
        ];
    }
    public function deleteModalHandler($data, $title)
    {
        $item = json_decode($data);
        // dd($item['nama']);
        $this->DropdownData = (object) [
            'title' => $title,
            'message' => $item->nama ?? $item->title,
            'data' => $item,
        ];
        $this->isModalDataOpen = true;
    }
    #[On('delete')]
    function delete(string $title, $data = null, bool $close = false)
    {
        // dd($data, $this->staffLists);
        if ($close) {
            $this->isModalDataOpen = false;
            return;
        }
        if ($title == 'Staff') {
            // dd($this->staffLists['staff'][$data['peran']], $data);
            $newData = [];
            foreach ($this->staffLists['staff'][$data['peran']] as $key => $item) {
                if ($item->nama == $data['nama']) {
                    continue;
                }
                $newData[] = $item;
            }
            $this->staffLists['staff'][$data['peran']] = $newData;
            // dd($newData, $this->staffLists['staff'][$data['peran']]);
        } elseif ($title === 'Tes') {
            $this->deleteTest($data['title']);
        }
        $this->isModalDataOpen = false;
    }
    #[On('search something')]
    function search(string $query)
    {
        $filteredQuery = strtoupper(str_replace(' ', '', $query));
        $matchingData = array_filter($this->modalDataReference, function ($item) use ($filteredQuery) {
            $filteredData = strtoupper(str_replace(' ', '', $item->title));
            return strpos($filteredData, $filteredQuery) !== false;
        });
        $this->testModalData = $matchingData;
        // dd($this->testModalData);
    }

    #[On('changeItem')]
    public function selectItemCheckBox($item, $group, $item_name, $mode)
    {
        if (! isset($this->projectData->$group) && $mode == 'array') {
            $this->projectData->$group = [];
        } elseif (! isset($this->projectData->$group)) {
            $this->projectData->$group = (object) [];
        }

        // Set $item_name dalam $group tertentu
        if ($mode == 'object') {
            $this->projectData->$group->$item_name = $item;
        }
        if ($mode == 'array') {
            $this->projectData->$group[$item_name] = $item;
        }

        // Debugging untuk melihat struktur dinamis
    }

    public function selectBoxInit($id)
    {
        $projectId = 'project-' . $id;
        return $this->projectData->target->$projectId ?? $this->companies[0];
    }
    public function addStaff()
    {
        if (! isset($this->projectData->staff)) {
            return; // atau bisa diinisialisasi sebagai object (stdClass) jika diperlukan
        }
        if (count($this->projectData->staff) < 3) {
            // dd(count($this->projectData->staff));
            return;
        }
        $peran = $this->projectData->staff['peran'];
        // dd($this->projectData->staff);
        if (! isset($this->staffLists['staff'][$peran])) {
            $this->staffLists['staff'][$peran] = [];
        }

        // Tambahkan staff baru ke dalam array peran
        $this->staffLists['staff'][$peran][] = (object) [
            'peran' => $this->projectData->staff['peran'],
            'akses' => $this->projectData->staff['akses'],
            'nama' => $this->projectData->staff['nama'],
        ];
    }

    public function savePhoto()
    {
        // $this->validate([
        //     'image' => 'image|max:1024', // Validasi file gambar maksimal 1MB
        // ]);

        dd($this->image);
    }
    // test function
    public function testModalHandler($close = false)
    {
        if ($close == true) {
            $this->isTestDropdownOpen = false;
            return;
        }
        $this->isTestDropdownOpen = true;
    }
    public function selectTest($test)
    {
        if (! $test) {
            $this->testModalHandler(true);
            return;
        }
        $data = json_decode($test);
        $this->selectedTest = $data;
        $this->testDisable = false;
        $this->projectData->test->title = $data->title;
        $this->projectData->test->desc = $data->desc;
        $this->projectData->test->duration = $data->duration;
        $this->projectData->test->totalQuestion = $data->totalQuestion;
        $this->testModalHandler(true);
    }
    public function addTest()
    {
        $title = $this->projectData->test->title ?? null;
        $desc = $this->projectData->test->desc ?? null;
        $duration = $this->projectData->test->duration ?? null;
        $totalQuestion = $this->projectData->test->totalQuestion ?? null;
        $date = $this->projectData->test->date ?? null;
        $shift = $this->projectData->test->shift ?? null;
        $type = $this->projectData->test->type ?? null;
        $price = $this->projectData->test->price ?? null;

        if (
            empty($title) ||
            empty($desc) ||
            empty($duration) ||
            empty($totalQuestion) ||
            empty($date) ||
            empty($shift) ||
            empty($type) ||
            empty($price)
        ) {
            dd('not yet g');
        }
        // check duplicate
        if (! empty($this->availableTest)) {
            $filteredQuery = strtoupper(str_replace(' ', '', $title));
            $matchingData = array_filter($this->availableTest, function ($item) use ($filteredQuery) {
                $filteredData = strtoupper(str_replace(' ', '', $item->title));
                return strpos($filteredData, $filteredQuery) !== false;
            });
            if ($matchingData) {
                return;
            }
        }
        $testData = (object) [
            'title' => $title,
            'desc' => $desc,
            'date' => $date,
            'duration' => $duration,
            'totalQuestion' => $totalQuestion,
            'shift' => $shift,
            'type' => $type,
            'price' => $price,
        ];
        $this->availableTest[] = $testData;
        $this->resetTestCard();
    }
    public function deleteTest($test)
    {
        $newData = array_filter($this->availableTest, function ($item) use ($test) {
            return $item->title != $test;
        });
        $this->availableTest = $newData;
    }
    public function resetTestCard()
    {
        $price = $this->projectData->test = (object) [];
        $this->testDisable = true;
        $this->selectedTest = null;
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/projects', navigate: true);
    }
}; ?>

<div class="flex h-screen w-full flex-col gap-y-10 overflow-y-auto pb-10 pl-8 pr-[38px] pt-10">
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

    {{-- project name --}}
    <div class="w-full">
        <p class="mb-[10px]">Nama Proyek</p>
        <input
            type="text"
            name=""
            id=""
            value="Proyek Initiate"
            style="border-width: 0 0 1px"
            class="w-full border border-[#E4E4E4] bg-transparent text-[30px] font-bold text-blue-ui outline-0 focus:outline-0 focus:ring-0"
            placeholder="Project Name..."
        />
    </div>
    {{-- Target --}}
    <x-cards.project-group-card
        :title="'Target'"
        :description="'Masukan detil perusahaan atau klien untuk proyek ini.'"
    >
        <div class="flex w-full gap-x-5">
            <div class="flex-1 shrink-0" x-data="{ isDropdownOpen: false }">
                <p class="mb-[10px]">Perusahaan</p>
                <livewire:components.projects-select-box
                    :itemSelected="$this->selectBoxInit(0)"
                    :array_selections="$this->companies"
                    :group_name="'target'"
                    :item_name="'perusahaan'"
                    :key="'target-select-box-0'"
                />
            </div>
            <div class="flex-1 shrink-0" x-data="{ isDropdownOpen: false }">
                <p class="mb-[10px]">PIC</p>
                <livewire:components.projects-select-box
                    :itemSelected="$this->selectBoxInit(0)"
                    :array_selections="$this->companies"
                    :group_name="'target'"
                    :item_name="'pic'"
                    :key="'target-select-box-1'"
                />
            </div>
            <div class="flex-1 shrink-0" x-data="{ isDropdownOpen: false }">
                <p class="mb-[10px]">Nomer Kontak</p>
                <div class="flex w-full">
                    <!-- Rounded pada sisi kiri -->
                    <div class="rounded-l-lg">
                        <livewire:components.projects-select-box
                            :itemSelected="$this->selectBoxInit(0)"
                            :array_selections="$this->companies"
                            :group_name="'target'"
                            :item_name="'phone'"
                            :key="'target-select-box-3'"
                            :config="$this->selectBoxPhoneConfig"
                        />
                    </div>

                    <!-- Rounded pada sisi kanan -->
                    <input
                        type="text"
                        name="phone"
                        id="phone"
                        onkeypress="return /[0-9]/i.test(event.key)"
                        class="w-full select-none rounded-r-lg border border-l-[0px] border-gray-200 bg-white px-4 py-2.5 text-gray-500 shadow-text-input outline-none ring-0 focus:border-gray-200 focus:outline-none focus:ring-0"
                    />
                </div>
            </div>
        </div>
    </x-cards.project-group-card>
    {{-- Staff --}}
    <x-cards.project-group-card
        :title="'Staff Bertugas'"
        :description="'Pilih staff yang akan bertugas pada proyek ini.'"
    >
        {{-- select box --}}
        <div class="flex w-full items-end gap-x-5">
            <div class="shrink-0 grow" x-data="{ isDropdownOpen: false }">
                <p class="mb-[10px]">Peran</p>
                <livewire:components.projects-select-box
                    :itemSelected="$this->selectBoxInit('0')"
                    :array_selections="$this->companies"
                    :group_name="'staff'"
                    :item_name="'peran'"
                    :key="'staff-select-box-0'"
                    :mode="'array'"
                />
            </div>
            <div class="shrink-0 grow" x-data="{ isDropdownOpen: false }">
                <p class="mb-[10px]">Akses</p>
                <livewire:components.projects-select-box
                    :itemSelected="$this->selectBoxInit('1')"
                    :array_selections="$this->companies"
                    :group_name="'staff'"
                    :item_name="'akses'"
                    :key="'staff-select-box-1'"
                    :mode="'array'"
                />
            </div>
            <div class="shrink-0 grow-[2]" x-data="{ isDropdownOpen: false }">
                <p class="mb-[10px]">Nama</p>
                <livewire:components.projects-select-box
                    :itemSelected="$this->selectBoxInit('2')"
                    :array_selections="$this->companies"
                    :group_name="'staff'"
                    :item_name="'nama'"
                    :key="'staff-select-box-2'"
                    :mode="'array'"
                />
            </div>
            <button
                class="flex h-[46px] w-[149px] shrink-0 items-center gap-x-[10px] rounded-lg border border-blue-ui bg-[#E9F5FF] px-3 py-2 text-[15px] text-sm font-semibold text-blue-ui"
                wire:click="addStaff"
            >
                <x-icon-plus class="text-[1982D2]" />
                Tambah Staff
            </button>
        </div>
        {{-- result --}}
        @if (! count($this->staffLists) == 0)
            <div class="mt-[15px] flex w-full flex-wrap overflow-hidden rounded-lg bg-white">
                @foreach ($this->staffLists['staff'] as $groupName => $group)
                    <div class="w-[50%] p-5">
                        <p class="mr-2 whitespace-nowrap">
                            {{ $groupName }}
                        </p>
                        <hr class="block w-full text-center" />
                        <div class="mt-5 flex w-full flex-col gap-y-[10px]">
                            @foreach ($group as $item)
                                <div class="flex w-full gap-x-[10px]">
                                    <x-icon-user class="h-4 w-4" />
                                    <p class="text-sm font-medium text-[#1F2937]">
                                        {{ $item->nama }}
                                    </p>
                                    <div
                                        class="flex items-center justify-center rounded-3xl bg-blue-ui px-[6px] py-[1px] text-center text-[10px] font-medium text-white"
                                    >
                                        {{ $item->akses }}
                                    </div>
                                    <div class="flex flex-1 items-center justify-end">
                                        <div
                                            wire:click="deleteModalHandler('{{ json_encode($item) }} ',  'Staff')"
                                            class="flex h-5 w-5 cursor-pointer items-center justify-center rounded-full border border-tertiary-red bg-white text-xs text-tertiary-red"
                                        >
                                            -
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </x-cards.project-group-card>

    {{-- test --}}
    <x-cards.project-group-card :title="'Buat Paket'">
        <p>Pilih Tes</p>
        <div class="mt-[15px] w-full overflow-y-visible rounded-lg border bg-white p-6">
            <div class="flex w-full justify-between">
                @if (is_null($this->selectedTest))
                    <p>Anda harus memilih tes terlebih dahulu</p>
                @else
                    <p>{{ $this->selectedTest->title }}</p>
                @endif
                <button
                    class="shrink-0 rounded-lg border border-blue-ui bg-white px-3 py-2 text-center font-inter text-[15px] font-[800] text-blue-ui"
                    wire:click="testModalHandler"
                >
                    Pilih Tes
                </button>
            </div>
            @if (! is_null($this->selectedTest))
                <div class="flex w-full">
                    <div class="mr-[60px] w-[410px] text-sm text-secondary-gray">
                        <p>{{ $this->selectedTest->desc }}</p>
                    </div>
                    <div class="mr-[100px] text-sm text-secondary-gray">
                        <p>Jumlah Soal</p>
                        <p class="font-medium text-[#1F2937]">{{ $this->selectedTest->totalQuestion }}</p>
                    </div>
                    <div class="text-sm text-secondary-gray">
                        <p>Durasi</p>
                        <p class="font-medium text-[#1F2937]">{{ $this->selectedTest->duration }}</p>
                    </div>
                </div>
            @endif

            <hr class="mb-[30px] mt-5" />
            {{-- select box --}}
            <div class="flex w-full flex-wrap gap-x-5">
                <div class="flex w-full gap-x-5">
                    {{-- 1 --}}
                    <div class="flex-1 shrink-0" x-data="{ isDropdownOpen: false }">
                        <p class="mb-[10px] text-[14px] font-semibold text-[#1F2937]">Tanggal</p>
                        <input
                            type="date"
                            name="date"
                            id="date"
                            {{ $this->testDisable ? 'disabled' : '' }}
                            class="{{ $this->testDisable ? 'bg-medium-gray' : 'bg-white' }} w-full flex-1 select-none rounded-lg border border-gray-200 px-4 py-2.5 text-gray-500 shadow-text-input outline-none ring-0"
                            style="{color:gray}"
                            wire:model="projectData.test.date"
                        />
                    </div>
                    {{-- 2 --}}
                    <div class="flex-1 shrink-0" x-data="{ isDropdownOpen: false }">
                        <p class="mb-[10px] text-[14px] font-semibold text-[#1F2937]">Jam Mulai</p>
                        <livewire:components.projects-select-box
                            :itemSelected="$this->selectBoxInit('0')"
                            :array_selections="$this->companies"
                            :group_name="'test'"
                            :item_name="'startHour'"
                            :key="'test-select-box-0'"
                            :disabled="$this->testDisable"
                        />
                    </div>
                    {{-- 3 --}}
                    <div class="flex-1 shrink-0" x-data="{ isDropdownOpen: false }">
                        <p class="mb-[10px] text-[14px] font-semibold text-[#1F2937]">Jam Selesai</p>
                        <livewire:components.projects-select-box
                            :itemSelected="$this->selectBoxInit('0')"
                            :array_selections="$this->companies"
                            :group_name="'test'"
                            :item_name="'endHour'"
                            :key="'test-select-box-1'"
                            :disabled="$this->testDisable"
                        />
                    </div>
                    {{-- 4 --}}
                    <div class="flex-1 shrink-0" x-data="{ isDropdownOpen: false }">
                        <p class="mb-[10px] text-[14px] font-semibold text-[#1F2937]">Shift</p>
                        <livewire:components.projects-select-box
                            :itemSelected="$this->selectBoxInit('0')"
                            :array_selections="$this->companies"
                            :group_name="'test'"
                            :item_name="'shift'"
                            :key="'test-select-box-2'"
                            :disabled="$this->testDisable"
                        />
                    </div>
                </div>
            </div>
            {{-- radio & text input --}}
            <div class="mt-[30px] flex w-full gap-x-[100px]">
                {{-- radio --}}
                <div class="{{ $this->testDisable ? 'opacity-20' : '' }} relative mt-[7.5px] inline-block w-fit">
                    @if ($this->testDisable)
                        <div class="absolute top-0 h-full w-full bg-transparent"></div>
                    @endif

                    <label for="free" class="flex items-center gap-x-4">
                        <input type="radio" name="type" id="free" value="free" wire:model="projectData.test.type" />
                        <p>Gratis</p>
                    </label>
                    <label for="paid" class="mt-[10px] flex items-center gap-x-4">
                        <input type="radio" name="type" id="paid" value="paid" wire:model="projectData.test.type" />
                        <p>Berbayar</p>
                    </label>
                </div>
                <label for="price" class="flex-1">
                    <p class="mb-[10px] text-[14px] font-semibold text-[#1F2937]">Harga</p>
                    <input
                        type="text"
                        name="price"
                        id="price"
                        onkeypress="return /[0-9]/i.test(event.key)"
                        {{ $this->testDisable ? 'disabled' : '' }}
                        placeholder="Rp 0"
                        class="texts-gray-500 {{ $this->testDisable ? 'bg-medium-gray text-medium-grey' : 'bg-white text-gray-500' }} w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
                        wire:model="projectData.test.price"
                    />
                </label>
            </div>
            <hr class="mb-[30px] mt-5" />
            <button
                wire:click="addTest"
                {{ $this->testDisable ? 'disabled' : '' }}
                class="{{ $this->testDisable ? 'text-medium-grey bg-slate-400/10' : 'cursor-pointer bg-yellow-ui text-[#483E00]' }} rounded-lg px-3 py-3 text-[15px] font-semibold"
            >
                Tambah Tes
            </button>
        </div>
        @if (! empty($this->availableTest))
            {{-- border --}}
            <div class="mb-[15px] mt-[35px] flex w-full items-center gap-x-4">
                <div class="h-[1px] w-full bg-[#1982D2]"></div>
                <p class="whitespace-nowrap text-[16px] font-medium text-blue-ui">Daftar Tes</p>
                <div class="h-[1px] w-full bg-[#1982D2]"></div>
            </div>
            {{-- result --}}
            <div class="thin-scrollbar flex w-full gap-x-5 overflow-x-auto">
                @foreach ($this->availableTest as $item)
                    <div class="flex h-[370px] w-[305px] shrink-0 flex-col gap-y-4 rounded-xl border bg-white p-5">
                        <div class="flex w-full justify-between">
                            <p class="text-[16px] font-semibold text-[#1F2937]">{{ $item->title }}</p>
                            <x-icon-trash-2
                                class="cursor-pointer text-[#EF4444]"
                                wire:click="deleteModalHandler('{{ json_encode($item) }} ' , 'Tes')"
                            />
                        </div>
                        <p class="text-sm text-secondary-gray">{{ $item->desc }}</p>
                        <div class="flex w-full gap-x-[30px]">
                            <div class="flex-1">
                                <div class="mb-5">
                                    <p class="text-xs text-secondary-gray">Tanggal</p>
                                    <p class="text-[14px] font-medium text-[#1F2937]">{{ $item->date }}</p>
                                </div>
                                <div class="">
                                    <p class="text-xs text-secondary-gray">Waktu Pengerjaan</p>
                                    <p class="whitespace-nowrap text-[14px] font-medium text-[#1F2937]">
                                        09.00 - 10.00 WIB
                                    </p>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="mb-5">
                                    <p class="text-xs text-secondary-gray">Jumlah Soal</p>
                                    <p class="text-[14px] font-medium text-[#1F2937]">{{ $item->totalQuestion }}</p>
                                </div>
                                <div class="">
                                    <p class="text-xs text-secondary-gray">Durasi</p>
                                    <p class="text-[14px] font-medium text-[#1F2937]">{{ $item->duration }} menit</p>
                                </div>
                            </div>
                        </div>
                        <hr />
                        <div class="flex w-full flex-1 items-end justify-between">
                            <div class="">
                                <p class="text-[20px] font-semibold text-blue-ui">@currency($item->price)</p>
                                <p class="text-[9px] font-normal italic text-secondary-gray">Belum termasuk Ppn 10%</p>
                            </div>
                            <div
                                class="flex h-fit shrink-0 items-center justify-center rounded-3xl border border-blue-ui px-2 py-1 text-[12px] font-medium text-blue-ui"
                            >
                                Shift {{ $item->shift }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </x-cards.project-group-card>
    {{-- settings --}}
    <x-cards.project-group-card :title="'Pengaturan Paket'" :description="'Anda dapat mengelompokan semua tes.'">
        <div class="flex w-full gap-x-[40px]">
            <div class="">
                <h1 class="text-sm font-semibold text-[#1F2937]">Kelompokan Tes menjadi Paket Tes</h1>
                <p class="mb-4 text-xs text-[#1F2937]">Harga paket akan menggantikan harga dari tiap-tiap tes.</p>
                <label
                    for="group_test"
                    class="transition-300 bg-medium-gray relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl p-[4px] has-[:checked]:bg-[#2563EB]"
                >
                    <label
                        for="group_test"
                        class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                    >
                        <input
                            type="checkbox"
                            class="hidden"
                            name="group_test"
                            id="group_test"
                            wire:model.live="isSettingGroup"
                        />
                    </label>
                </label>
            </div>
            @if ($this->isSettingGroup)
                <div class="mr-16">
                    <h1 class="text-sm font-semibold text-[#1F2937]">Total Harga Awal</h1>
                    <p class="text-[20px] font-semibold text-blue-ui">Rp 1.050.000</p>
                    <p class="text-[9px] font-normal italic text-secondary-gray">Harga belum termasuk Ppn 10%</p>
                </div>
            @endif

            <div class="flex-1">
                <p>Harga Paket</p>
                <input
                    type="text"
                    name="price"
                    id="price"
                    onkeypress="return /[0-9]/i.test(event.key)"
                    placeholder="Rp 0,00"
                    {{ ! $this->isSettingGroup ? 'disabled' : '' }}
                    class="{{ ! $this->isSettingGroup ? 'bg-medium-gray text-medium-grey' : 'bg-white text-gray-500' }} w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
                />
            </div>
        </div>
    </x-cards.project-group-card>
    {{-- upload cover img --}}
    <div class="">
        <p class="mb-[30px] text-lg font-semibold">Upload Cover Photo</p>
        <livewire:components.image-uploader :image="$image" />
    </div>
    <button class="w-fit rounded-lg bg-blue-ui px-3 py-3 text-[15px] font-semibold text-white">Update Proyek</button>
    <div class="relative flex w-full items-center justify-center pt-[30px]">
        <div class="absolute left-0 top-0 h-px w-full bg-[#E2E8F0]"></div>
        <span class="cursor-pointer">
            <x-icon-trash-2 class="mr-[10px] inline-block h-[14px] w-[14px] text-[#EF4444]" />
            <p class="inline-block text-[15px] font-semibold text-[#EF4444]">Hapus Proyek</p>
        </span>
    </div>

    {{-- test modal --}}
    @if ($this->isTestDropdownOpen)
        <div
            class="fixed left-0 top-0 z-50 flex h-full w-full items-center justify-center bg-black/30 backdrop-blur-md"
            wire:click="testModalHandler(true)"
        >
            <div class="flex h-[620px] w-[1024px] flex-col rounded-3xl bg-white" onclick="event.stopPropagation()">
                <div class="flex w-full justify-between p-[30px]">
                    <p class="text-2xl font-semibold text-[#1F2937]">Pilih Tes</p>
                    <livewire:components.search placeholder="{{ __('Cari Tes') }}" />
                </div>
                @if ($this->testModalData)
                    <div class="thin-scrollbar flex flex-1 flex-col gap-y-[30px] overflow-y-auto bg-white p-[30px]">
                        {{-- card --}}
                        @foreach ($this->testModalData as $item)
                            <div class="flex h-fit w-full gap-x-5 border-b pb-[30px]">
                                {{-- img --}}
                                <div
                                    class="h-[200px] w-[340px] overflow-hidden rounded-lg bg-cover bg-center"
                                    style="background-image: url('/private/thumbnails/career-interest-test.jpg')"
                                ></div>
                                {{-- desc --}}
                                <div class="flex flex-1 flex-col justify-between">
                                    <div class="w-full">
                                        <h1 class="tex-[#1F2937] font-quicksand text-[20px] font-semibold">
                                            {{ $item->title }}
                                        </h1>
                                        <p class="text-sm text-secondary-gray">{{ $item->desc }}</p>
                                    </div>
                                    <div class="flex w-[287px] justify-between">
                                        <div class="">
                                            <p class="text-xs text-secondary-gray">Total Soal</p>
                                            <p class="text-[14px] font-medium text-[#1F2937]">
                                                {{ $item->totalQuestion }}
                                            </p>
                                        </div>
                                        <div class="">
                                            <p class="text-xs text-secondary-gray">Durasi</p>
                                            <p class="text-[14px] font-medium text-[#1F2937]">
                                                {{ $item->duration }} Menit
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                {{-- btn --}}
                                <div class="flex items-center">
                                    <button
                                        class="rounded-lg border border-blue-ui px-[16px] py-[14px] text-[15px] text-sm font-semibold text-blue-ui"
                                        wire:click="selectTest('{{ json_encode($item) }}')"
                                    >
                                        Pilih
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="pl-[30px]">Tidak ada tes</p>
                @endif
            </div>
        </div>
    @endif

    {{-- Warning Modal --}}
    @if ($this->isModalDataOpen)
        <livewire:components.delete-modal
            :title="$DropdownData->title"
            :data="$DropdownData->data"
            :message="$DropdownData->message"
        />
    @endif
</div>
