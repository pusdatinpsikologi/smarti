<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    public $tab;
    public $tabSelected;

    public $soalArray;
    public $soalArrayReferenced;

    public $measuringArray;
    public $measuringReferenced;

    // pagination
    public $itemsPerPage = 5;
    public $currentPage = 1;
    public $filterOptions = [5, 10, 15, 20, 25, 30, 35, 40, 45, 50];
    // modal
    public $questionTypeModalState = false;
    public $questionTypeModalData;
    public function mount()
    {
        $this->questionTypeModalData = [
            (object) [
                'key' => 'multiple_choice',
                'title' => 'Pilihan Ganda',
                'icon' => 'list-line',
            ],
            (object) [
                'key' => 'multiple_choice_reading',
                'title' => 'Pilihan Ganda Bacaan',
                'icon' => 'list-todo-white',
            ],
            (object) [
                'key' => 'essay',
                'title' => 'Essay',
                'icon' => 'pencil-line',
            ],
            (object) [
                'key' => 'most_least',
                'title' => 'Most-Least',
                'icon' => 'sparkles',
            ],
            (object) [
                'key' => 'likert_scale',
                'title' => 'Skala Likert',
                'icon' => 'thumbs-up',
            ],
        ];
        $this->soalArray = [
            (object) [
                'kode_soal' => 'S001',
                'soal' => 'Apa ibu kota dari Indonesia?',
                'tipe_soal' => 'Pilihan Ganda',
                'level' => 'Mudah',
            ],
            (object) [
                'kode_soal' => 'S002',
                'soal' => 'Berapa hasil dari 3 + 5?',
                'tipe_soal' => 'Isian Singkat',
                'level' => 'Mudah',
            ],
            (object) [
                'kode_soal' => 'S003',
                'soal' => 'Jelaskan proses fotosintesis.',
                'tipe_soal' => 'Esai',
                'level' => 'Sedang',
            ],
            (object) [
                'kode_soal' => 'S004',
                'soal' => 'Sebutkan elemen-elemen penting dalam sistem tata surya.',
                'tipe_soal' => 'Pilihan Ganda',
                'level' => 'Sulit',
            ],
            (object) [
                'kode_soal' => 'S005',
                'soal' => 'Siapa penulis novel "Laskar Pelangi"?',
                'tipe_soal' => 'Pilihan Ganda',
                'level' => 'Mudah',
            ],
            (object) [
                'kode_soal' => 'S006',
                'soal' => 'Berapa panjang garis ekuator Bumi?',
                'tipe_soal' => 'Isian Singkat',
                'level' => 'Sedang',
            ],
            (object) [
                'kode_soal' => 'S007',
                'soal' => 'Apa fungsi utama organ hati dalam tubuh manusia?',
                'tipe_soal' => 'Esai',
                'level' => 'Sulit',
            ],
            (object) [
                'kode_soal' => 'S008',
                'soal' => 'Siapa penemu bola lampu?',
                'tipe_soal' => 'Pilihan Ganda',
                'level' => 'Mudah',
            ],
            (object) [
                'kode_soal' => 'S009',
                'soal' => 'Jelaskan hukum Newton ketiga.',
                'tipe_soal' => 'Esai',
                'level' => 'Sedang',
            ],
            (object) [
                'kode_soal' => 'S010',
                'soal' => 'Apa yang dimaksud dengan fotosintesis?',
                'tipe_soal' => 'Pilihan Ganda',
                'level' => 'Mudah',
            ],
        ];
        $this->measuringArray = [
            (object) [
                'kode_soal' => 'S001',
                'alat_ukur' => 'Timbangan Digital',
                'total_soal' => 20,
                'update_terakhir' => 'Jesica - 01/10/24',
            ],
            (object) [
                'kode_soal' => 'S002',
                'alat_ukur' => 'Thermometer',
                'total_soal' => 15,
                'update_terakhir' => 'David - 02/10/24',
            ],
            (object) [
                'kode_soal' => 'S003',
                'alat_ukur' => 'Anemometer',
                'total_soal' => 10,
                'update_terakhir' => 'Maria - 03/10/24',
            ],
            (object) [
                'kode_soal' => 'S004',
                'alat_ukur' => 'Pengukur Tekanan Darah',
                'total_soal' => 25,
                'update_terakhir' => 'John - 04/10/24',
            ],
            (object) [
                'kode_soal' => 'S005',
                'alat_ukur' => 'Termometer Infrared',
                'total_soal' => 18,
                'update_terakhir' => 'Clara - 05/10/24',
            ],
            (object) [
                'kode_soal' => 'S006',
                'alat_ukur' => 'Pengukur Kelembaban',
                'total_soal' => 12,
                'update_terakhir' => 'Michael - 06/10/24',
            ],
            (object) [
                'kode_soal' => 'S007',
                'alat_ukur' => 'Spektrofotometer',
                'total_soal' => 22,
                'update_terakhir' => 'Laura - 07/10/24',
            ],
            (object) [
                'kode_soal' => 'S008',
                'alat_ukur' => 'Tachometer',
                'total_soal' => 30,
                'update_terakhir' => 'James - 08/10/24',
            ],
        ];
        $this->tab = [
            (object) [
                'key' => 'questions_bank',
                'label' => 'Bank Soal',
                'icon' => 'list-todo-white',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
                'arrayToCount' => $this->soalArray,
            ],
            (object) [
                'key' => 'measuring_instruments',
                'label' => 'Alat Ukur',
                'icon' => 'puzzle',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
                'arrayToCount' => $this->measuringArray,
            ],
        ];
        $this->tabSelected = $this->tab[0]->key;
        $this->renderPagination();
        // dd($this->soalArray[0]->soal);
    }
    public function totalPages()
    {
        [$pathToArray, $arrayToEdit] = $this->getArrayPathByTab();
        // Menghitung total halaman
        return ceil(count($this->$pathToArray) / $this->itemsPerPage);
    }
    public function getArrayPathByTab()
    {
        $pathToArray;
        $arrayToEdit;
        if ($this->tabSelected == 'questions_bank') {
            $pathToArray = 'soalArray';
            $arrayToEdit = 'soalArrayReferenced';
        } else {
            $pathToArray = 'measuringArray';
            $arrayToEdit = 'measuringReferenced';
        }
        return [$pathToArray, $arrayToEdit];
    }
    public function renderPagination()
    {
        [$pathToArray, $arrayToEdit] = $this->getArrayPathByTab();
        // // Mengambil data yang sudah difilter sesuai halaman
        $start = ($this->currentPage - 1) * $this->itemsPerPage;
        $this->$arrayToEdit = array_slice($this->$pathToArray, $start, $this->itemsPerPage);
    }
    #[On('changeTab')]
    function changeTab($tab)
    {
        $this->tabSelected = $tab;
        // if ($tab == 'payment_process') {
        //     $this->homePageData = $this->pendingData;
        // } elseif ($tab == 'settled') {
        //     $this->homePageData = $this->paidData;
        // } else {
        //     $this->homePageData = $this->fakeData;
        // }
        $this->renderPagination();
    }
    #[On('select card amount')]
    public function filterCardByNumber($number)
    {
        $this->itemsPerPage = (int) $number;
        $this->renderPagination();
    }
    #[On('paginate item')]
    public function setPage($page)
    {
        // Mengubah halaman saat ini
        $this->currentPage = max(1, min($page, $this->totalPages()));
        $this->renderPagination();
    }
    function modalHandler($path)
    {
        $this->$path = !$this->$path;
    }
    function redirectToCreateTest($key)
    {
        $this->redirect("/question/$key/create");
    }
}; ?>

<div class="flex h-screen w-full flex-col overflow-y-auto pl-8 pr-[56px] pb-5">
    <h2 class="py-8 font-quicksand text-3xl font-bold">
        {{ $this->tabSelected == 'questions_bank' ? ' Bank Soal' : 'Alat Ukur' }}
    </h2>
    <div class="mb-[50px] flex w-full justify-center">
        <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
    </div>
    {{-- body --}}
    @if ($this->tabSelected == 'questions_bank' && count($this->soalArray) == 0)
        <x-flex-empty-data-ui :message="'Anda belum memiliki Data Soal'" :icon="'empty-questions'" :btnMsg="'Buat Soal Baru'" :btnLink="'/question-bank'" />
    @elseif ($this->tabSelected == 'measuring_instruments' && count($this->measuringArray) == 0)
        <x-flex-empty-data-ui :message="'Anda belum memiliki Data Alat Ukur'" :icon="'empty-questions'" :btnMsg="'Buat Alat Ukur Baru'" :btnLink="'/question-bank'" />
    @else($this->tabSelected == 'questions_bank')
        {{-- filter & search & add questions --}}
        <div class="w-full flex justify-between mb-[30px]">
            <div class="flex w-fit gap-x-[10px]">
                <livewire:components.search placeholder="{{ __('Cari') }}" />
                <div class="" x-data="{ isDropdownOpen: false }">
                    <livewire:components.custom-selectbox :selectedOption="$this->itemsPerPage" :options="$this->filterOptions" :is_card_filter='true' />
                </div>
                <div class="" x-data="{ isDropdownOpen: false }">
                    <livewire:components.custom-selectbox :selectedOption="'Semua'" :options="['semua', 'none']" />
                </div>

            </div>
            @if ($this->tabSelected == 'questions_bank')
                <button class="px-3 h-full bg-blue-ui text-white rounded-lg"
                    wire:click="modalHandler('questionTypeModalState')">
                    Buat Soal baru
                </button>
            @else
                <a href="/measuring-instrument/create"
                    class="px-3 h-full bg-blue-ui text-white rounded-lg flex items-center">
                    Buat Alat Ukur
                </a>
            @endif
        </div>
        @if ($this->tabSelected == 'questions_bank')
            <div class="w-full flex flex-col gap-y-[15px]">
                @foreach ($this->soalArrayReferenced as $item)
                    <div class="w-full h-fit border rounded-xl odd:bg-[#ECF3F8] even:bg-white">
                        <div class="w-full h-[74px] rounded-xl flex overflow-hidden border shadow-sm">
                            <div class="w-[62px] h-full bg-[#CFDEE9] shrink-0 flex justify-center items-center">
                                <x-icon-file-text class="w-[28px] h-[28px] text-[#000000]" />
                            </div>
                            <div class="w-full h-full flex items-center p-5 overflow-hidden">
                                <div class="flex-1 flex gap-x-5 min-w-0">
                                    <div class="h-full pr-[13px] shrink-0">
                                        <p class="text-xs text-[#4e586d]" class="text-xs text-[#6B7280] min-w-[130px]">
                                            Kode
                                            Soal</p>
                                        <p class="text-[#1F2937] text-[20px] font-semibold mt-px">{{ $item->kode_soal }}
                                        </p>
                                    </div>
                                    <div class="h-full grow max-w-full overflow-hidden min-w-0 shrink ">
                                        <p class="text-xs text-[#6B7280]">Soal</p>
                                        <p
                                            class="text-[#1F2937] text-[20px] font-semibold mt-px whitespace-nowrap overflow-hidden text-ellipsis">
                                            {{ $item->soal }}</p>
                                    </div>
                                    <div class="h-full pr-[36px] shrink-0 min-w-[170px]">
                                        <p class="text-xs text-[#6B7280]">Tipe Soal</p>
                                        <p class="text-[#1F2937] text-[20px] font-semibold mt-px">{{ $item->tipe_soal }}
                                        </p>
                                    </div>
                                    <div class="h-full pr-[42px] shrink-0">
                                        <p class="text-xs text-[#6B7280] min-w-[110px]">Level</p>
                                        <p class="text-[#1F2937] text-[20px] font-semibold mt-px">{{ $item->level }}
                                        </p>
                                    </div>
                                </div>
                                <x-icon-chevron-right height='17'
                                    class="text-[#1F2937] h-[35px] w-[35px] transition-300 cursor-pointer shrink-0" />
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <livewire:components.pagination :data-reference="$this->soalArray" :current-page="$this->currentPage" :items-per-page="$this->itemsPerPage" />
        @else
            {{-- measuring --}}
            <div class="w-full flex flex-col gap-y-[15px]">
                @foreach ($this->measuringReferenced as $item)
                    <div class="w-full h-fit border rounded-xl odd:bg-[#ECF3F8] even:bg-white">
                        <div class="w-full h-[74px] rounded-xl flex overflow-hidden border shadow-sm">
                            <div class="w-[62px] h-full bg-[#CFDEE9] shrink-0 flex justify-center items-center">
                                <x-icon-file-text class="w-[28px] h-[28px] text-[#000000]" />
                            </div>
                            <div class="w-full h-full flex items-center p-5 overflow-hidden">
                                <div class="flex-1 flex gap-x-5 min-w-0">
                                    <div class="h-full pr-[13px] shrink-0">
                                        <p class="text-xs text-[#4e586d]" class="text-xs text-[#6B7280] min-w-[130px]">
                                            Kode
                                            Soal</p>
                                        <p class="text-[#1F2937] text-[20px] font-semibold mt-px">{{ $item->kode_soal }}
                                        </p>
                                    </div>
                                    <div class="h-full grow max-w-full overflow-hidden min-w-0 shrink ">
                                        <p class="text-xs text-[#6B7280]">Alat Ukur</p>
                                        <p
                                            class="text-[#1F2937] text-[20px] font-semibold mt-px whitespace-nowrap overflow-hidden text-ellipsis">
                                            {{ $item->alat_ukur }}</p>
                                    </div>
                                    <div class="h-full pr-[36px] shrink-0 min-w-[80px]">
                                        <p class="text-xs text-[#6B7280]">Total Soal</p>
                                        <p class="text-[#1F2937] text-[20px] font-semibold mt-px">
                                            {{ $item->total_soal }}
                                        </p>
                                    </div>
                                    <div class="h-full pr-[42px] shrink-0">
                                        <p class="text-xs text-[#6B7280] min-w-[175px]">Update Terakhir</p>
                                        <p class="text-[#1F2937] text-[20px] font-semibold mt-px">
                                            {{ $item->update_terakhir }}
                                        </p>
                                    </div>
                                </div>
                                <x-icon-chevron-right height='17'
                                    class="text-[#1F2937] h-[35px] w-[35px] transition-300 cursor-pointer shrink-0" />
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <livewire:components.pagination :data-reference="$this->measuringArray" :current-page="$this->currentPage" :items-per-page="$this->itemsPerPage" />
        @endif
        {{-- test card container --}}
        {{-- paginator --}}
    @endif

    {{-- modal --}}
    @if ($this->questionTypeModalState)
        {{-- modal --}}
        <div class="absolute left-0 flex h-screen w-full items-center justify-center bg-black/30 backdrop-blur-md"
            wire:click="modalHandler('questionTypeModalState')">

            <div class="rouded-xl rounded-xl bg-[#ECF3F8] px-[50px] py-10" onclick="event.stopPropagation()">
                <p class="font-quicksand text-[30px] font-bold">Pilih Tipe Soal</p>
                <div class="mt-[10px] flex w-full gap-x-[10px]">
                    @foreach ($this->questionTypeModalData as $item)
                        <div class="transition-300 group h-[125px] w-[125px] cursor-pointer relative rounded-xl border bg-white hover:border-blue-ui flex justify-center"
                            wire:click="redirectToCreateTest('{{ $item->key }}')">
                            <x-dynamic-component :component="'icon-' . $item->icon"
                                class="mb-[15px] h-[35px] w-[35px] group-hover:text-blue-ui relative mt-[25px]" />
                            <p class="text-[13px] font-medium group-hover:text-blue-ui text-center absolute top-[60%]">
                                {{ $item->title }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
