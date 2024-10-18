<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    public $tabSelected;
    public $tab;
    public $data = true;
    public $selectboxOption;
    public $selectedOption;

    // category
    public $test = [];
    public $testModalStatus;
    public $testCatgoryFake;
    public function mount()
    {
        $this->tab = [
            (object) [
                'key' => 'test',
                'label' => 'Tes Psikologi',
                'icon' => 'list-todo-white',
                'counter' => false,
            ],
            (object) [
                'key' => 'test-category',
                'label' => 'Kategori Tes',
                'icon' => 'clipboard-signature',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
            ],
        ];
        $this->tabSelected = $this->tab[0]->key;
        for ($i = 1; $i <= 10; $i++) {
            $this->selectboxOption[] = $i;
        }
        for ($i = 1; $i <= 6; $i++) {
            $this->testCatgoryFake[] = $i;
        }
        foreach ($this->testCatgoryFake as $i => $value) {
            $this->test[$i + 1] = 'default value ' . ($i + 1);
        }
        foreach ($this->testCatgoryFake as $i => $value) {
            $this->testModalStatus[$i + 1] = false;
        }
        $this->selectedOption = $this->selectboxOption[0];
    }
    #[On('changeTab')]
    function changeTab($tab)
    {
        // Session::put('tab-selected', $tab);
        $this->tabSelected = $tab;
    }
    #[On('search something')]
    function search(string $query)
    {
        // $testUnfiltered = $this->testService->getTestBySearch(
        //     $query,
        //     $this->myTests,
        // );
        // if ($testUnfiltered === 'empty') {
        //     $this->changeTab($this->tabSelected);
        //     $this->searchFailed = false;
        //     return;
        // }
        // $filteredTests = collect($testUnfiltered)
        //     ->unique('id')
        //     ->values()
        //     ->all();
        // if ($filteredTests) {
        //     $this->myTests = $filteredTests;
        // } else {
        //     $this->searchFailed = true;
        // }
    }
    #[On('changeSelectedOption')]
    public function changeSelectedOption($option, $info)
    {
        // info adalah format test dengan string 'test[1]'
        if ($info) {
            // Memisahkan string 'test[1]' menjadi bagian yang dapat diakses
            preg_match('/test\[(\d+)\]/', $info, $matches);
            if (isset($matches[1])) {
                $index = (int) $matches[1]; // Mengambil index sebagai integer
                // Mengakses nilai dari array test
                $this->test[$index] = $option; // Menampilkan nilai
            }
        } else {
            $this->selectedOption = $option;
        }
    }
    public function redirectToAddHandler()
    {
        if ($this->tabSelected == 'test-category') {
            redirect('/tests/components/add');
        } else {
            redirect('/tests/add');
        }
    }
    // category
    public function openAccordion($index)
    {
        if (!$this->testModalStatus) {
            return;
        }
        $this->testModalStatus[$index] = !$this->testModalStatus[$index];
    }
}; ?>

<div class="flex h-screen w-full flex-col gap-y-10 overflow-y-auto pl-9 pr-[56px]">
    {{-- tab & title --}}
    <div class="flex  pt-9 w-full relative">
        <h2 class="font-quicksand text-3xl font-bold absolute">Tes Psikologi</h2>
        <div class="w-full justify-center flex items-end">
            <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
        </div>
    </div>
    {{-- body --}}
    @if (!$this->data && $this->tabSelected == 'test')
        <x-flex-empty-data-ui :message="'Anda belum memiliki Tes Psikologi'" :icon="'clipboard-colorfull'" :btnMsg="'Buat Paket Tes Baru'" :btnLink="'/tests/add'" class="mt-9" />
    @elseif(!$this->data && $this->tabSelected == 'test-category')
        <x-flex-empty-data-ui :message="'Anda belum memiliki Kategor Tes'" :icon="'multiple-questions-card'" :btnMsg="'Buat Paket Tes Baru'" :btnLink="'/test/components/add'" class="mt-9" />/>
    @else
        {{-- header --}}
        <div class="w-full flex h-fit justify-between ">
            <div class="flex">
                <livewire:components.search placeholder="{{ __('Cari Tes') }}" />
                <div class="min-w-[76px] max-w-fit ml-[10px]" x-data="{ isDropdownOpen: false }">
                    <livewire:components.custom-selectbox :selectedOption="$this->selectedOption" :options="$this->selectboxOption" :key="'filterByNumber'" />
                </div>
            </div>
            <button class="shrink-0 px-4 py-2 bg-blue-ui text-white rounded-lg font-medium"
                wire:click='redirectToAddHandler'>{{ $this->tabSelected == 'test-category' ? 'Tambah Kategori' : 'Tambah Tes Psikologi' }}</button>
        </div>
        @if ($this->tabSelected == 'test-category')
            {{-- content --}}
            <div class="w-full h-fit mt-[30px] flex flex-col gap-y-[15px]">
                @foreach ($this->testCatgoryFake as $index => $item)
                    {{-- Menggunakan $index untuk mendapatkan posisi saat ini --}}
                    <div class="w-full h-fit border rounded-xl ">
                        {{-- test header --}}
                        <div class="w-full h-[74px] bg-white rounded-xl flex overflow-hidden border shadow-sm">
                            <div class="w-[62px] h-full bg-[#FFD503] shrink-0 flex justify-center items-center">
                                <x-icon-puzzle />
                            </div>
                            <div class="w-full h-full flex items-center p-5">
                                <p class="text-[#1F2937] font-semibold text-xl flex-1">Inteligence (IQ)</p>
                                <div class="flex items-center">
                                    <x-icon-list-line class="mr-2" />
                                    <p class="mr-10">5 Komponen</p>
                                    <div class="">
                                    </div>
                                    <x-icon-chevron-right height='17'
                                        class="text-[#1F2937] h-[35px] w-[35px] transition-300 cursor-pointer {{ $this->testModalStatus[$index + 1] ? 'rotate-90' : '' }}"
                                        wire:click="openAccordion('{{ $index + 1 }}')" />
                                </div>
                            </div>
                        </div>
                        <div
                            class="w-full p-[30px] bg-white rounded-xl {{ $this->testModalStatus[$index + 1] ? '' : 'hidden' }}">
                            <div
                                class="bg-[#D9ECFB] border  border-[#ADDBFF] h-fit w-full rounded-xl px-[30px] pt-[15px]">
                                {{-- test list --}}
                                @for ($j = 1; $j <= 6; $j++)
                                    <div class="w-full h-[46px] items-center flex gap-x-5">
                                        <div class="flex-1 relative h-full flex items-center">
                                            <p class="text-[#6B7280] font-medium text-[15px]">Reading Comprehension (RC)
                                            </p>
                                            <div class="w-full h-[1px] bg-[#ADDBFF] absolute bottom-0"></div>
                                        </div>
                                        <x-icon-eye class="text-[#1F2937]" />
                                        <x-icon-trash-2 class="text-[#DC2626]" />
                                    </div>
                                @endfor
                                {{-- add test --}}
                                <div class="w-full h-[46px] items-center flex gap-x-5 mt-[15px] mb-[30px]">
                                    <div class="flex-1" x-data="{ isDropdownOpen: false }">
                                        <livewire:components.custom-selectbox :selectedOption="$this->test[$index + 1]" :options="$this->selectboxOption"
                                            :info="'test[' . $index + 1 . ']'" :key="'test[' . $index + 1 . ']'" />
                                    </div>
                                    <x-icon-eye class="text-[#1F2937]" />
                                    <x-icon-plus class="w-6 h-6 text-[#14B8A6]" />
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="w-full h-fit flex gap-[30px] flex-wrap">
                @for ($i = 0; $i < 20; $i++)
                    <div
                        class="shrink-0 w-[320px] min-h-[430px] max-h-fit bg-white rounded-lg overflow-hidden border flex flex-col">
                        <div class="h-[225px] w-full relative">
                            @if (false)
                            <div class="absolute top-3 right-3 gap-x-[5px] pl-2 pr-4 py-[6px] text-xs font-medium bg-[#CCFBF1] text-[#115E59] rounded-2xl flex items-center"> <x-icon-check class="text-[#115E59] w-[12px] h-[12px]" /> Aktif</div>
                            @endif
                            <img src="/private/thumbnails/career-interest-test.jpg" alt="thumbnail test"
                                class="h-full w-full object-cover" />
                        </div>
                        <div class="w-full flex-1 p-5 flex flex-col gap-y-4">
                            <p class="text-base font-semibold">Tes Intelegensi (IQ)</p>
                            <p class="text-sm font-normal">
                                Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang mencakup kemampuan verbal, numerik, dan spasial.
                            </p>
                            <div class="flex-1  w-full flex items-end">
                                <div class="w-full h-[1px] bg-[#E5E7EB]"></div>
                            </div>
                            <div class="flex items-end gap-x-[10px]">
                                <button
                                    class="px-3 py-2 rounded-lg bg-[#DBEAFE] text-blue-ui text-[15px] font-medium">Detil
                                    Tes</button>
                                <button
                                    class="px-3 py-2 rounded-lg text-[15px] font-medium {{ true ?'text-[#115E59] bg-[#CCFBF1]' : 'bg-[#FEE2E2] text-[#991B1B]' }}">{{ true ? 'Aktifasi' : 'Deaktifasi' }}</button>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
        @endif
    @endif
</div>
</div>
