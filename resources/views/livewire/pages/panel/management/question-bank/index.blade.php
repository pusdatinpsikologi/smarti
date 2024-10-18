<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    public $tab;
    public $tabSelected;

    public $soalArray;
    public $soalArrayReferenced;

    public $measuringData = [];

    // pagination
    public $itemsPerPage = 5;
    public $currentPage = 1;
    // modal
    public $questionTypeModalState = false;
    public $questionTypeModalData;
    public function mount()
    {
        $this->tab = [
            (object) [
                'key' => 'questions_bank',
                'label' => 'Bank Soal',
                'icon' => 'list-todo-white',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
            ],
            (object) [
                'key' => 'measuring_instruments',
                'label' => 'Alat Ukur',
                'icon' => 'puzzle',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
            ],
        ];
        $this->tabSelected = $this->tab[0]->key;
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
        $this->soalArrayReferenced = $this->renderPagination();
        // dd($this->soalArray[0]->soal);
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
    }
    public function totalPages()
    {
        // Menghitung total halaman
        return ceil(count($this->soalArray) / $this->itemsPerPage);
    }
    public function renderPagination()
    {
        // Mengambil data yang sudah difilter sesuai halaman
        $start = ($this->currentPage - 1) * $this->itemsPerPage;
        return array_slice($this->soalArray, $start, $this->itemsPerPage);
    }
    #[On('paginate item')]
    public function setPage($page)
    {
        // Mengubah halaman saat ini
        $this->currentPage = max(1, min($page, $this->totalPages()));
        $this->soalArrayReferenced = $this->renderPagination();
    }
    function modalHandler()
    {
        dd(false);
    }
}; ?>

<div class="flex  h-screen w-full flex-col overflow-y-auto pl-8 pr-[56px]">
    <h2 class="py-8 font-quicksand text-3xl font-bold">Bank Soal</h2>
    <div class="mb-[50px] flex w-full justify-center">
        <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
    </div>
    {{-- body --}}
    @if ($this->tabSelected == 'questions_bank' && count($this->soalArray) == 0)
        <x-flex-empty-data-ui :message="'Anda belum memiliki Data Soal'" :icon="'empty-questions'" :btnMsg="'Buat Soal Baru'" :btnLink="'/question-bank'" />
    @elseif ($this->tabSelected == 'measuring_instruments' && count($this->measuringData) == 0)
        <x-flex-empty-data-ui :message="'Anda belum memiliki Data Alat Ukur'" :icon="'empty-questions'" :btnMsg="'Buat Alat Ukur Baru'" :btnLink="'/question-bank'" />
    @elseif($this->tabSelected == 'questions_bank')
        @foreach ($this->soalArrayReferenced as $item)
            <div class="">{{ $item->soal }}</div>
        @endforeach
        <livewire:components.pagination :data-reference="$this->soalArray" :current-page="$this->currentPage" :items-per-page="$this->itemsPerPage" />
    @endif

    @if ($this->questionTypeModalState)
        {{-- modal --}}
        <div class="absolute left-0 flex h-screen w-full items-center justify-center bg-black/30 backdrop-blur-md">

            <div class="rouded-xl rounded-xl bg-[#ECF3F8] px-[50px] py-10">
                <p class="font-quicksand text-[30px] font-bold">Pilih Tipe Soal</p>
                <div class="mt-[10px] flex w-full gap-x-[10px]">
                    @foreach ($this->questionTypeModalData as $item)
                        <div
                            class="transition-300 group h-[125px] w-[125px] cursor-pointer relative rounded-xl border bg-white hover:border-blue-ui flex justify-center">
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
