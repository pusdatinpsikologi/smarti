<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use App\Services\QuestionServices;
use App\Services\MeasuringInstrumentService;

new #[Layout('layouts.app')] class extends Component {
    private $questionService;
    private $measuringInstrumentService;

    #[Url]
    public $page = '1';

    public $tab;
    public $tabSelected;

    public $list_of_question;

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

    public function boot(QuestionServices $questionService, MeasuringInstrumentService $measuringInstrumentService)
    {
        $this->questionService = $questionService;
        $this->measuringInstrumentService = $measuringInstrumentService;
    }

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

        $this->list_of_question = $this->questionService->getAllQuestions($this->page);

        $this->measuringArray = [];

        $this->tab = [
            (object) [
                'key' => 'questions_bank',
                'label' => 'Bank Soal',
                'icon' => 'list-todo-white',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
                'arrayToCount' => $this->list_of_question->total_question,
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
    }

    #[On('changeTab')]
    function changeTab($tab)
    {
        $this->tabSelected = $tab;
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
        $this->page = $page;
        $this->currentPage = $page;
        $this->list_of_question = $this->questionService->getAllQuestions($this->page);
    }

    function modalHandler($path)
    {
        $this->$path = ! $this->$path;
    }

    function redirectToCreateTest($key)
    {
        $this->redirect("/question/$key/create");
    }
    function redirectHandler($route)
    {
        $this->redirect("/$route");
    }
}; ?>

<div class="flex h-screen w-full flex-col overflow-y-auto pb-5 pl-8 pr-[56px]">
    <h2 class="py-8 font-quicksand text-3xl font-bold">
        {{ $this->tabSelected == 'questions_bank' ? ' Bank Soal' : 'Alat Ukur' }}
    </h2>
    <div class="mb-[50px] flex w-full justify-center">
        <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
    </div>
    @if ($this->tabSelected == 'questions_bank' && $this->list_of_question->total_question == 0)
        <div class="flex flex-1 flex-col items-center gap-y-[50px] py-[10px]">
            <p class="text-xl font-normal text-[#6B7280]">Anda belum memiliki Data Soal</p>
            <x-dynamic-component :component="'icon-empty-questions'" />
            <x-buttons.primary-button
                type="button"
                :disabled="false"
                class="block w-[246px] py-[10px] text-[14px] text-white"
                wire:click="modalHandler('questionTypeModalState')"
            >
                Buat Soal Baru
            </x-buttons.primary-button>
        </div>
    @elseif ($this->tabSelected == 'measuring_instruments' && count($this->measuringArray) == 0)
        <x-flex-empty-data-ui
            :message="'Anda belum memiliki Data Alat Ukur'"
            :icon="'empty-questions'"
            :btnMsg="'Buat Alat Ukur Baru'"
            :btnLink="'/measuring-instrument/create'"
        />
    @else
        <div class="mb-[30px] flex w-full justify-between">
            <div class="flex w-fit gap-x-[10px]">
                <livewire:components.search placeholder="{{ __('Cari') }}" />
                <div class="" x-data="{ isDropdownOpen: false }">
                    <livewire:components.custom-selectbox
                        :selectedOption="$this->itemsPerPage"
                        :options="$this->filterOptions"
                        :is_card_filter="true"
                    />
                </div>
                <div class="" x-data="{ isDropdownOpen: false }">
                    <livewire:components.custom-selectbox :selectedOption="'Semua'" :options="['semua', 'none']" />
                </div>
            </div>
            @if ($this->tabSelected == 'questions_bank')
                <button
                    class="h-full rounded-lg bg-blue-ui px-3 text-white"
                    wire:click="modalHandler('questionTypeModalState')"
                >
                    Buat Soal baru
                </button>
            @else
                <a
                    href="/measuring-instrument/create"
                    class="flex h-full items-center rounded-lg bg-blue-ui px-3 text-white"
                >
                    Buat Alat Ukur
                </a>
            @endif
        </div>

        @if ($this->tabSelected === 'questions_bank')
            <div class="flex w-full flex-col gap-y-[15px]">
                @foreach ($this->list_of_question->questions as $question)
                    <div
                        class="h-fit w-full cursor-pointer rounded-xl border odd:bg-[#ECF3F8] even:bg-white"
                        wire:key="{{ $question->id }}"
                        wire:click="redirectHandler('question/{{ $question->id }}/detail')"
                    >
                        <div class="flex h-[74px] w-full overflow-hidden rounded-xl border shadow-sm">
                            <div class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#CFDEE9]">
                                <x-icon-file-text class="h-[28px] w-[28px] text-[#000000]" />
                            </div>
                            <div
                                @class([
                                    'flex h-full w-full items-center overflow-hidden p-5',
                                    'hover:bg-medium-green' => $question->level === 'Easy',
                                    'hover:bg-light-yellow' => $question->level === 'Medium',
                                    'hover:bg-red-200' => $question->level === 'Hard',
                                ])
                            >
                                <div class="flex min-w-0 flex-1 gap-x-5">
                                    <div class="h-full shrink-0 pr-[13px]">
                                        <p class="text-xs text-[#4e586d]" class="min-w-[130px] text-xs text-[#6B7280]">
                                            Kode Soal
                                        </p>
                                        <p class="mt-px text-[20px] font-semibold text-[#1F2937]">
                                            {{ $question->code }}
                                        </p>
                                    </div>
                                    <div class="h-full min-w-0 max-w-full shrink grow overflow-hidden">
                                        <p class="text-xs text-[#6B7280]">Soal</p>
                                        <p
                                            class="mt-px overflow-hidden text-ellipsis whitespace-nowrap text-[20px] font-semibold text-[#1F2937]"
                                        >
                                            {{ $question->description }}
                                        </p>
                                    </div>
                                    <div class="h-full min-w-[170px] shrink-0 pr-[36px]">
                                        <p class="text-xs text-[#6B7280]">Tipe Soal</p>
                                        <p class="mt-px text-[20px] font-semibold text-[#1F2937]">
                                            {{ $question->type }}
                                        </p>
                                    </div>
                                    <div class="h-full shrink-0 pr-[42px]">
                                        <p class="min-w-[110px] text-xs text-[#6B7280]">Level</p>
                                        <p
                                            @class([
                                                'mt-px text-[20px] font-semibold',
                                                'text-solid-green' => $question->level === 'Easy',
                                                'text-yellow-ui' => $question->level === 'Medium',
                                                'text-solid-red' => $question->level === 'Hard',
                                            ])
                                        >
                                            {{ $question->level }}
                                        </p>
                                    </div>
                                </div>
                                <x-icon-chevron-right
                                    height="17"
                                    class="transition-300 h-[35px] w-[35px] shrink-0 cursor-pointer text-[#1F2937]"
                                />
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <livewire:components.pagination
                :current-page="$this->currentPage"
                :items-per-page="$this->itemsPerPage"
                :total-page="$this->list_of_question->total_question"
            />
        @endif

        @if ($this->tabSelected === 'measuring_instruments')
            <div class="flex w-full flex-col gap-y-[15px]">
                @foreach ($this->measuringArray as $item)
                    <div
                        class="h-fit w-full rounded-xl border odd:bg-[#ECF3F8] even:bg-white"
                        wire:click="redirectHandler('measuring-instrument/{{ $question->id }}/detail')"
                    >
                        <div class="flex h-[74px] w-full overflow-hidden rounded-xl border shadow-sm">
                            <div class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#CFDEE9]">
                                <x-icon-file-text class="h-[28px] w-[28px] text-[#000000]" />
                            </div>
                            <div class="flex h-full w-full items-center overflow-hidden p-5">
                                <div class="flex min-w-0 flex-1 gap-x-5">
                                    <div class="h-full shrink-0 pr-[13px]">
                                        <p class="text-xs text-[#4e586d]" class="min-w-[130px] text-xs text-[#6B7280]">
                                            Kode Soal
                                        </p>
                                        <p class="mt-px text-[20px] font-semibold text-[#1F2937]">
                                            {{ $item->kode_soal }}
                                        </p>
                                    </div>
                                    <div class="h-full min-w-0 max-w-full shrink grow overflow-hidden">
                                        <p class="text-xs text-[#6B7280]">Alat Ukur</p>
                                        <p
                                            class="mt-px overflow-hidden text-ellipsis whitespace-nowrap text-[20px] font-semibold text-[#1F2937]"
                                        >
                                            {{ $item->alat_ukur }}
                                        </p>
                                    </div>
                                    <div class="h-full min-w-[80px] shrink-0 pr-[36px]">
                                        <p class="text-xs text-[#6B7280]">Total Soal</p>
                                        <p class="mt-px text-[20px] font-semibold text-[#1F2937]">
                                            {{ $item->total_soal }}
                                        </p>
                                    </div>
                                    <div class="h-full shrink-0 pr-[42px]">
                                        <p class="min-w-[175px] text-xs text-[#6B7280]">Update Terakhir</p>
                                        <p class="mt-px text-[20px] font-semibold text-[#1F2937]">
                                            {{ $item->update_terakhir }}
                                        </p>
                                    </div>
                                </div>
                                <x-icon-chevron-right
                                    height="17"
                                    class="transition-300 h-[35px] w-[35px] shrink-0 cursor-pointer text-[#1F2937]"
                                />
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <livewire:components.pagination :current-page="$this->currentPage" :items-per-page="$this->itemsPerPage" />
        @endif
    @endif

    {{-- modal --}}
    @if ($this->questionTypeModalState)
        <div
            class="absolute left-0 flex h-screen w-full items-center justify-center bg-black/30 backdrop-blur-md"
            wire:click="modalHandler('questionTypeModalState')"
        >
            <div class="rouded-xl rounded-xl bg-[#ECF3F8] px-[50px] py-10" onclick="event.stopPropagation()">
                <p class="font-quicksand text-[30px] font-bold">Pilih Tipe Soal</p>
                <div class="mt-[10px] flex w-full gap-x-[10px]">
                    @foreach ($this->questionTypeModalData as $item)
                        <div
                            class="transition-300 group relative flex h-[125px] w-[125px] cursor-pointer justify-center rounded-xl border bg-white hover:border-blue-ui"
                            wire:click="redirectToCreateTest('{{ $item->key }}')"
                        >
                            <x-dynamic-component
                                :component="'icon-' . $item->icon"
                                class="relative mb-[15px] mt-[25px] h-[35px] w-[35px] group-hover:text-blue-ui"
                            />
                            <p class="absolute top-[60%] text-center text-[13px] font-medium group-hover:text-blue-ui">
                                {{ $item->title }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
