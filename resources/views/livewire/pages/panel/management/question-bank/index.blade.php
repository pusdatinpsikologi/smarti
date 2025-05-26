<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use App\Services\QuestionServices;
use App\Services\DateService;
use App\Services\MeasuringInstrumentService;

new #[Layout('layouts.app')] class extends Component {
    private $questionService;
    private $dateService;
    private $measuringInstrumentService;

    #[Url]
    public $page = '1';

    #[Url]
    public $measuring_instrument_page = '1';

    #[Url(as: 'q')]
    public $queryParamQuestion;

    #[Url(as: 'm')]
    public $queryParamMeasuringInstrument;

    public $tab;

    #[Url(as: 't')]
    public $tabSelected = 'questions_bank';

    public $list_of_question;
    public $list_of_measuring_instrument;

    // pagination
    public $questionItemsPerPage = 50;
    public $measuringInstrumentItemsPerPage = 50;

    public $questionCurrentPage = 1;
    public $measuringInstrumentCurrentPage = 1;
    public $filter_number = [5, 10, 15, 20, 25, 30, 35, 40, 45, 50];

    // modal
    public $questionTypeModalState = false;
    public $questionTypeModalData;

    public $question_type = [];
    public $selected_question_type;
    public $selected_filter_number;

    public function boot(
        QuestionServices $questionService,
        MeasuringInstrumentService $measuringInstrumentService,
        DateService $dateService,
    ) {
        $this->questionService = $questionService;
        $this->measuringInstrumentService = $measuringInstrumentService;
        $this->dateService = $dateService;
    }

    public function mount()
    {
        $this->questionTypeModalData = [
            (object) [
                'key' => 'Pilihan Ganda',
                'title' => __('Pilihan Ganda'),
                'icon' => 'list-line',
            ],
            (object) [
                'key' => 'Pilihan Ganda Bacaan',
                'title' => __('Pilihan Ganda Bacaan'),
                'icon' => 'list-todo-white',
            ],
            (object) [
                'key' => 'Essay',
                'title' => __('Esai'),
                'icon' => 'pencil-line',
            ],
            (object) [
                'key' => 'Most-Least',
                'title' => __('Most-Least'),
                'icon' => 'sparkles',
            ],
            (object) [
                'key' => 'Skala Likert',
                'title' => __('Skala Likert'),
                'icon' => 'thumbs-up',
            ],
            (object) [
                'key' => 'Multi Pick',
                'title' => __('Multi Pick'),
                'icon' => 'multi-pick',
            ],
        ];

        $this->list_of_question = $this->questionService->getAllQuestions($this->page, $this->questionItemsPerPage);

        $this->list_of_measuring_instrument = $this->measuringInstrumentService->getAllMeasuringInstruments(
            $this->measuring_instrument_page,
            $this->measuringInstrumentItemsPerPage,
        );

        $this->tab = [
            (object) [
                'key' => 'questions_bank',
                'label' => __('Bank Soal'),
                'icon' => 'list-todo-white',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
                'total_data' => ! empty($this->list_of_question->total_question)
                    ? $this->list_of_question->total_question
                    : 0,
            ],
            (object) [
                'key' => 'measuring_instruments',
                'label' => __('Alat Ukur'),
                'icon' => 'puzzle',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
                'total_data' => ! empty($this->list_of_measuring_instrument->total_measuring_instrument)
                    ? $this->list_of_measuring_instrument->total_measuring_instrument
                    : 0,
            ],
        ];

        $this->question_type = [
            (object) ['id' => 'Semua', 'name' => __('Semua'), 'type' => 'question-type'],
            (object) [
                'id' => 'Pilihan Ganda',
                'name' => __('Pilihan Ganda'),
                'type' => 'question-type',
            ],
            (object) [
                'id' => 'Pilihan Ganda Bacaan',
                'name' => __('Pilihan Ganda Bacaan'),
                'type' => 'question-type',
            ],
            (object) [
                'id' => 'Essay',
                'name' => __('Esai'),
                'type' => 'question-type',
            ],
            (object) [
                'id' => 'Most-Least',
                'name' => __('Most-Least'),
                'type' => 'question-type',
            ],
            (object) [
                'id' => 'Skala Likert',
                'name' => __('Skala Likert'),
                'type' => 'question-type',
            ],
            (object) [
                'id' => 'Multi Pick',
                'name' => __('Multi Pick'),
                'type' => 'question-type',
            ],
        ];

        $this->selected_question_type = (object) [
            'id' => 'Semua',
            'name' => __('Semua'),
            'type' => 'question-type',
        ];

        $this->filter_number = [
            (object) [
                'id' => 5,
                'name' => '5',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 10,
                'name' => '10',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 15,
                'name' => '15',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 20,
                'name' => '20',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 30,
                'name' => '30',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 50,
                'name' => '50',
                'type' => 'filter-number',
            ],
        ];

        $this->selected_filter_number = (object) [
            'id' => 50,
            'name' => '50',
            'type' => 'filter-number',
        ];
    }

    #[On('changeTab')]
    function changeTab($tab)
    {
        $this->tabSelected = $tab;
    }

    #[On('select card amount')]
    public function filterCardByNumber(int $number)
    {
        if ($this->tabSelected === 'questions_bank') {
            $this->questionItemsPerPage = $number;
        }

        if ($this->tabSelected === 'measuring_instruments') {
            $this->measuringInstrumentItemsPerPage = $number;
        }
    }

    #[On('paginate item')]
    public function setPage($page)
    {
        if ($this->tabSelected === 'questions_bank') {
            $this->page = $page;
            $this->questionCurrentPage = $page;
            $this->list_of_question = $this->questionService->getAllQuestions($this->page, $this->questionItemsPerPage);
        }

        if ($this->tabSelected === 'measuring_instruments') {
            $this->measuring_instrument_page = $page;
            $this->measuringInstrumentCurrentPage = $page;
            $this->list_of_measuring_instrument = $this->measuringInstrumentService->getAllMeasuringInstruments(
                $this->measuring_instrument_page,
                $this->measuringInstrumentItemsPerPage,
            );
        }
    }

    function modalHandler($path)
    {
        $this->$path = ! $this->$path;
    }

    function redirectToCreateTestPage($type)
    {
        $this->redirectRoute('question/{type}/create', $type, navigate: true);
    }

    function redirectToQuestionDetailPage($id)
    {
        $this->redirectRoute('question/{id}/detail', $id, navigate: true);
    }

    function redirectToMeasuringInstrumentDetailPage($id)
    {
        $this->redirectRoute('measuring-instrument/{id}/detail', $id, navigate: true);
    }

    function getLastUpdatedAt($date)
    {
        return $this->dateService->getFormattedDates($date);
    }

    function goToMeasuringInstrumentCreatePage()
    {
        $this->redirectRoute('measuring-instrument/create', navigate: true);
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        if ($selectbox_id === 'question-type') {
            $this->selected_question_type = (object) [
                'id' => $option_id,
                'name' => $option_name,
                'type' => 'question-type',
            ];

            $this->list_of_question = $this->questionService->getAllQuestions(
                $this->page,
                $this->questionItemsPerPage,
                null,
                $option_id === 'Semua' ? null : $option_id,
            );
        }

        if ($selectbox_id === 'filter-number') {
            $this->selected_filter_number = (object) [
                'id' => $option_id,
                'name' => $option_name,
                'type' => 'filter-number',
            ];

            if ($this->tabSelected === 'questions_bank') {
                $this->questionItemsPerPage = (int) $option_id;
                $this->list_of_question = $this->questionService->getAllQuestions(
                    $this->page,
                    $this->questionItemsPerPage,
                    null,
                    $this->selected_question_type->id === 'Semua' ? null : $this->selected_question_type->id,
                );
            }

            if ($this->tabSelected === 'measuring_instruments') {
                $this->measuringInstrumentItemsPerPage = (int) $option_id;
                $this->list_of_measuring_instrument = $this->measuringInstrumentService->getAllMeasuringInstruments(
                    $this->measuring_instrument_page,
                    $this->measuringInstrumentItemsPerPage,
                );
            }
        }
    }

    public function getQuestionLevel($level)
    {
        if ($level !== '-') {
            if ($level === 'Easy') {
                return __('Mudah');
            } elseif ($level === 'Medium') {
                return __('Sedang');
            } else {
                return __('Sulit');
            }
        } else {
            return $level;
        }
    }

    #[On('search something')]
    public function searchQuestionsOrMeasuringInstruments(string $query)
    {
        if ($this->tabSelected === 'questions_bank') {
            $this->queryParamQuestion = $query;
            $this->list_of_question = $this->questionService->getAllQuestions(
                $this->page,
                $this->questionItemsPerPage,
                $this->queryParamQuestion,
                $this->selected_question_type->id === 'Semua' ? null : $this->selected_question_type->name,
            );
            $this->tab[0]->total_data = $this->list_of_question->total_question;
        }

        if ($this->tabSelected === 'measuring_instruments') {
            $this->queryParamMeasuringInstrument = $query;

            $this->list_of_measuring_instrument = $this->measuringInstrumentService->getAllMeasuringInstruments(
                $this->measuring_instrument_page,
                $this->measuringInstrumentItemsPerPage,
                $this->queryParamMeasuringInstrument,
            );
            $this->tab[1]->total_data = $this->list_of_measuring_instrument->total_measuring_instrument;
        }
    }
}; ?>

<div class="flex w-full flex-col overflow-y-auto p-8 pb-5">
    <h2 class="py-8 font-quicksand text-3xl font-bold">
        {{ $this->tabSelected == 'questions_bank' ? __('Bank Soal') : __('Alat Ukur') }}
    </h2>
    <div class="mb-[50px] flex w-full justify-center">
        <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
    </div>
    @if ($this->tabSelected == 'questions_bank' && empty($this->list_of_question))
        <div class="flex flex-1 flex-col items-center gap-y-[50px] py-[10px]">
            <p class="text-xl font-normal text-secondary-gray">Anda belum memiliki Data Soal</p>
            <x-dynamic-component :component="'icon-empty-questions'" />
            <x-buttons.primary-button
                type="button"
                :disabled="false"
                class="block w-[246px] bg-blue-ui py-[10px] text-sm text-white hover:bg-slightly-dark-blue-ui"
                wire:click="modalHandler('questionTypeModalState')"
            >
                Buat Soal Baru
            </x-buttons.primary-button>
        </div>
    @elseif ($this->tabSelected == 'measuring_instruments' && empty($this->list_of_measuring_instrument))
        <x-flex-empty-data-ui
            :message="'Anda belum memiliki Data Alat Ukur'"
            :icon="'empty-questions'"
            :btnMsg="'Buat Alat Ukur Baru'"
            :btnLink="'/measuring-instrument/create'"
        />
    @else
        <div class="mb-[30px] flex w-full justify-between">
            <div class="flex w-fit gap-x-[10px]">
                <livewire:components.search placeholder="{{ __('Cari Kode Soal') }}" />
                <div x-data="{ isDropdownOpen: false }">
                    <livewire:components.selectbox
                        :data_source="$filter_number"
                        :selected_option="$selected_filter_number->name"
                    />
                </div>

                @if ($this->tabSelected === 'questions_bank')
                    <div class="w-56" x-data="{ isDropdownOpen: false }">
                        <livewire:components.selectbox
                            :data_source="$question_type"
                            :selected_option="$selected_question_type->name"
                        />
                    </div>
                @endif
            </div>
            @if ($this->tabSelected == 'questions_bank')
                <x-buttons.primary-button
                    class="bg-blue-ui px-4 py-[14px] text-[15px] text-white hover:bg-slightly-dark-blue-ui"
                    wire:click="modalHandler('questionTypeModalState')"
                >
                    {{ __('Buat Soal Baru') }}
                </x-buttons.primary-button>
            @else
                <x-buttons.primary-button
                    class="bg-blue-ui px-4 py-[14px] text-sm text-white hover:bg-slightly-dark-blue-ui"
                    wire:click="goToMeasuringInstrumentCreatePage"
                >
                    {{ __('Buat Alat Ukur Baru') }}
                </x-buttons.primary-button>
            @endif
        </div>

        @if ($this->tabSelected === 'questions_bank')
            <div class="flex w-full flex-col gap-y-[15px]">
                @foreach ($this->list_of_question->questions as $question)
                    <div
                        class="h-fit w-full cursor-pointer rounded-xl border odd:bg-white even:bg-soft-blue-sky"
                        wire:key="{{ $question->id }}"
                        wire:click="redirectToQuestionDetailPage('{{ $question->id }}')"
                    >
                        <div class="flex h-[74px] w-full overflow-hidden rounded-xl border shadow-sm">
                            <div class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#CFDEE9]">
                                <x-icon-file-text class="h-[34px] w-[34px] text-[#000000]" />
                            </div>
                            <div
                                @class([
                                    'transition-300 grid h-full w-full grid-cols-12 items-center px-5',
                                    'hover:bg-medium-green' => $question->level === 'Easy',
                                    'hover:bg-light-yellow' => $question->level === 'Medium',
                                    'hover:bg-red-200' => $question->level === 'Hard',
                                ])
                            >
                                <div class="col-span-2">
                                    <p class="text-xs text-[#4e586d]" class="text-xs text-secondary-gray">
                                        {{ __('Kode Soal') }}
                                    </p>
                                    <p class="mt-px font-semibold text-[#1F2937]">
                                        {{ $question->code }}
                                    </p>
                                </div>

                                <div
                                    class="col-span-5 whitespace-nowrap text-[20px] text-[#1F2937] xs:w-[50px] sm:w-[300px] xl:w-[400px] 2xl:w-full 3xl:w-full"
                                >
                                    <p class="text-xs text-secondary-gray">{{ __('Soal') }}</p>
                                    <div class="question-description truncate font-semibold">
                                        {!! $question->description !!}
                                    </div>
                                </div>

                                <div class="col-span-3">
                                    <p class="text-xs text-secondary-gray">{{ __('Tipe Soal') }}</p>
                                    <p class="mt-px font-semibold text-[#1F2937]">
                                        {{ $question->type === null ? 'Belum Tersedia' : $question->type }}
                                    </p>
                                </div>

                                <div class="flex gap-5">
                                    <div>
                                        <p class="min-w-[110px] text-xs text-secondary-gray">{{ __('Level') }}</p>
                                        <p
                                            @class([
                                                'mt-px font-semibold',
                                                'text-solid-green' => $question->level === 'Easy',
                                                'text-yellow-ui' => $question->level === 'Medium',
                                                'text-solid-red' => $question->level === 'Hard',
                                            ])
                                        >
                                            {{ $this->getQuestionLevel($question->level) }}
                                        </p>
                                    </div>
                                    <div class="my-auto">
                                        <x-icon-chevron-right
                                            height="17"
                                            class="transition-300 h-[35px] w-[35px] shrink-0 cursor-pointer text-[#1F2937]"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <livewire:components.pagination
                :current-page="$this->questionCurrentPage"
                :items-per-page="$this->questionItemsPerPage"
                :total-page="$this->list_of_question->total_question"
            />
        @endif

        @if ($this->tabSelected === 'measuring_instruments')
            <div class="flex w-full flex-col gap-y-[15px]">
                @foreach ($this->list_of_measuring_instrument->measuring_instrument as $measuring_instrument)
                    <div
                        class="h-fit w-full rounded-xl border odd:bg-white even:bg-soft-blue-sky hover:cursor-pointer"
                        wire:key="{{ $measuring_instrument->id }}"
                        wire:click="redirectToMeasuringInstrumentDetailPage('{{ $measuring_instrument->id }}')"
                    >
                        <div class="flex h-[74px] w-full overflow-hidden rounded-xl border shadow-sm">
                            <div class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#CFDEE9]">
                                <x-icon-package class="h-[34px] w-[34px] text-[#000000]" />
                            </div>

                            <div class="grid h-full w-full grid-cols-12 items-center px-5">
                                <div class="col-span-2">
                                    <p class="text-xs text-[#4e586d]" class="min-w-[150px] text-xs text-secondary-gray">
                                        {{ __('Kode Alat Ukur') }}
                                    </p>
                                    <p class="mt-px font-semibold text-[#1F2937]">
                                        {{ $measuring_instrument->code }}
                                    </p>
                                </div>
                                <div class="col-span-5 w-[400px] whitespace-nowrap">
                                    <p class="text-xs text-secondary-gray">{{ __('Alat Ukur') }}</p>
                                    <p class="truncate font-semibold">
                                        {{ $measuring_instrument->name }}
                                    </p>
                                </div>
                                <div class="col-span-2">
                                    <p class="text-xs text-secondary-gray">{{ __('Total Soal') }}</p>
                                    <p class="mt-px font-semibold text-[#1F2937]">
                                        {{ $measuring_instrument->total_question }}
                                    </p>
                                </div>
                                <div class="col-span-2">
                                    <div class="w-[150px] whitespace-nowrap">
                                        <p class="text-xs text-secondary-gray">{{ __('Update Terakhir') }}</p>
                                        <p class="mt-px truncate font-semibold text-[#1F2937]">
                                            {{ $this->getLastUpdatedAt($measuring_instrument->updated_at) }}
                                        </p>
                                    </div>
                                </div>
                                <div class="my-auto">
                                    <x-icon-chevron-right
                                        height="17"
                                        class="transition-300 h-[35px] w-[35px] shrink-0 cursor-pointer text-[#1F2937]"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <livewire:components.pagination
                :current-page="$this->measuringInstrumentCurrentPage"
                :items-per-page="$this->measuringInstrumentItemsPerPage"
                :total-page="$this->list_of_measuring_instrument->total_measuring_instrument"
            />
        @endif
    @endif

    @if ($this->questionTypeModalState)
        <div
            class="fixed left-0 top-0 flex h-screen w-full items-center justify-center bg-black/40"
            wire:click="modalHandler('questionTypeModalState')"
        >
            <div class="rouded-xl rounded-xl bg-soft-blue-sky px-[50px] py-10" onclick="event.stopPropagation()">
                <p class="font-quicksand text-2xl font-bold">{{ __('Pilih Tipe Soal') }}</p>
                <div class="mt-[10px] flex w-full gap-x-[10px]">
                    @foreach ($this->questionTypeModalData as $item)
                        <div
                            class="transition-300 group relative flex h-[125px] w-[125px] cursor-pointer justify-center rounded-xl border bg-white hover:border-blue-ui"
                            wire:click="redirectToCreateTestPage('{{ $item->key }}')"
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
