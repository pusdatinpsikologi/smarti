<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use App\Services\DateService;
use App\Services\MeasuringInstrumentService;

new #[Layout('layouts.app')] class extends Component {
    private $measuringInstrumentService;
    private $dateService;

    public $breadcrumbs = [];

    #[Locked]
    public $measuringInstrumentId;

    public $measuringInstrument;

    public function boot(MeasuringInstrumentService $measuringInstrumentService, DateService $dateService)
    {
        $this->measuringInstrumentService = $measuringInstrumentService;
        $this->dateService = $dateService;
    }

    public function mount($id)
    {
        $this->breadcrumbs = [
            (object) [
                'name' => __('Alat Ukur'),
                'icon' => 'user',
                'is_current_page' => false,
            ],
            (object) [
                'name' => __('Detail'),
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->measuringInstrumentId = $id;
        $this->measuringInstrument = $this->measuringInstrumentService->getMeasuringInstrumentDetail(
            $this->measuringInstrumentId,
        );
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('question-bank', ['t' => 'measuring_instruments'], navigate: true);
    }

    public function getLastUpdatedAt($date)
    {
        return $this->dateService->getFormattedDates($date);
    }

    public function goToEditPage()
    {
        $this->redirectRoute('measuring-instrument/{id}/edit', $this->measuringInstrumentId, navigate: true);
    }
}; ?>

<div class="flex w-full select-none flex-col overflow-y-auto pb-5 pl-8 pr-[56px] pt-8">
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
    <h2 class="mb-5 py-2 font-quicksand text-2xl font-bold">{{ $this->measuringInstrument->name }}</h2>

    <div class="flex w-full">
        <div class="mr-[107px]">
            <p class="text-xs text-secondary-gray">{{ __('Kode Alat Ukur') }}</p>
            <p class="text-sm font-semibold">{{ $this->measuringInstrument->code }}</p>
        </div>
        <div class="mr-[30px]">
            <p class="text-xs text-secondary-gray">{{ __('Tipe Soal') }}</p>
            <p class="text-sm font-semibold">{{ $this->measuringInstrument->type }}</p>
        </div>
        <div>
            <p class="text-xs text-secondary-gray">{{ __('Update Terakhir') }}</p>
            <p class="text-sm font-semibold">
                <span class="font-normal">{{ $this->getLastUpdatedAt($this->measuringInstrument->updated_at) }}</span>
            </p>
        </div>
    </div>

    <hr class="my-[30px]" />

    <div class="flex flex-col gap-y-4">
        @if ($this->measuringInstrument->instruction_id !== null)
            <x-cards.project-group-card title="{{ __('Instruksi Pengerjaan') }}">
                <div class="mt-[15px] rounded-lg bg-[#F7FBFF] p-[30px]">
                    <p class="text-lg font-semibold">{{ $this->measuringInstrument->instruction_title }}</p>

                    <div class="mt-5">
                        <p class="mb-5 text-[15px] font-bold">{{ __('Detail Instruksi') }}</p>
                        <ul class="list-decimal text-sm text-[#1F2937]">
                            {!! $this->measuringInstrument->instruction_description !!}
                        </ul>
                    </div>

                    @if ($this->measuringInstrument->sample_question_literature_title !== null && $this->measuringInstrument->sample_question_literature_content !== null)
                        <hr class="my-5" />

                        <div>
                            <p class="mb-[10px] text-[15px] font-bold">{{ __('Detail Paragraf') }}</p>

                            <div class="flex flex-col gap-2 text-sm">
                                <p class="text-[#1F2937]">
                                    <span class="font-medium">{{ __('Judul Paragraf') }}</span>
                                    : {{ $this->measuringInstrument->sample_question_literature_title }}
                                </p>
                                <p class="text-[#1F2937]">
                                    <span class="font-medium">{{ __('Konten Paragraf') }}</span>
                                    : {!! $this->measuringInstrument->sample_question_literature_content !!}
                                </p>
                            </div>
                        </div>
                    @endif

                    <hr class="my-5" />

                    <div class="question-desc">
                        <p class="mb-5 text-[15px] font-bold">{{ __('Contoh Soal') }}</p>
                        {!! $this->measuringInstrument->sample_question_description !!}

                        @if (isset($this->measuringInstrument->sample_question_attachment))
                            <div class="question-desc text-[#1F2937]">
                                <img
                                    src="{{ $this->measuringInstrument->sample_question_attachment }}"
                                    alt="image"
                                    class="r h-fit w-72 object-cover"
                                />
                            </div>
                        @endif
                    </div>

                    <hr class="my-5" />

                    <div>
                        @if (! str_contains($this->measuringInstrument->type, 'Most-Least') && ! str_contains($this->measuringInstrument->type, 'Skala Likert'))
                            <p class="mb-[10px] text-[15px] font-bold">{{ __('Pilihan Jawaban') }}</p>
                        @endif

                        @if ($this->measuringInstrument->sample_question_choices !== null)
                            @if ($this->measuringInstrument->type === 'Pilihan Ganda' || $this->measuringInstrument->type === 'Pilihan Ganda Bacaan')
                                <div
                                    @class([
                                        'flex flex-wrap gap-3 gap-x-5 text-sm',
                                        'flex-col' => $this->measuringInstrument->sample_question_choices['items'][0]['text'] !== null,
                                    ])
                                >
                                    @foreach ($this->measuringInstrument->sample_question_choices['items'] as $item)
                                        @if ($item['text'] !== null)
                                            <div class="flex w-full gap-x-2">
                                                <div
                                                    wire:key="choice-{{ $item['id'] }}"
                                                    @class([
                                                        'text-sm',
                                                        'font-bold text-dark-green' => $item['checked'],
                                                    ])
                                                >
                                                    {{ ucfirst($item['text']) }}
                                                </div>
                                                <div>
                                                    @if ($item['checked'])
                                                        <p class="rounded-full bg-smooth-green p-1">
                                                            <x-icon-check class="h-3 w-3 text-tertiary-green" />
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif

                                        @if ($item['text'] === null)
                                            <div class="flex flex-col gap-y-2">
                                                <div
                                                    wire:key="{{ $item['id'] }}"
                                                    class="{{ $item['checked'] ? 'border-dark-green bg-smooth-green' : 'border-blue-ui ' }} rounded-lg border p-4"
                                                >
                                                    <img
                                                        src="{{ $item['image_url'] }}"
                                                        alt="image"
                                                        class="h-14 w-14 rounded-lg object-cover"
                                                    />
                                                </div>

                                                <div class="m-auto">
                                                    @if ($item['checked'])
                                                        <p class="h-fit w-fit rounded-full bg-smooth-green p-1">
                                                            <x-icon-check class="h-5 w-5 text-tertiary-green" />
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif

                            @if ($this->measuringInstrument->type === 'Essay')
                                <div class="flex h-fit w-full gap-2">
                                    <div class="text-sm font-bold text-dark-green">
                                        @if (is_array($this->measuringInstrument->sample_question_choices['answer']))
                                            @foreach ($this->measuringInstrument->sample_question_choices['answer'] as $answer)
                                                {{ $answer }}
                                            @endforeach
                                        @endif

                                        @if (! is_array($this->measuringInstrument->sample_question_choices['answer']))
                                            {{ $this->measuringInstrument->sample_question_choices['answer'] }}
                                        @endif
                                    </div>
                                    <div class="my-auto rounded-full bg-smooth-green p-1">
                                        <x-icon-check class="h-3 w-3 text-tertiary-green" />
                                    </div>
                                </div>
                            @endif

                            @if ($this->measuringInstrument->type === 'Most-Least' || $this->measuringInstrument->type === 'Skala Likert')
                                <div class="flex flex-col flex-wrap gap-3 gap-x-5 text-sm">
                                    <p class="text-[15px] font-bold">Item</p>

                                    @foreach ($this->measuringInstrument->sample_question_choices['items'] as $item)
                                        <div
                                            wire:key="{{ $item['id'] }}"
                                            class="rounded-xl border border-slight-grey px-5 py-[13px]"
                                        >
                                            <p>{{ $item['text'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </x-cards.project-group-card>
        @endif

        <x-cards.project-group-card
            :classNames="['card' => 'flex flex-col items-center justify-center', 'container' => 'mt-[30px]']"
            title="{{ __('Soal') }}"
            description="{{ __('Anda dapat memasukan text atau gambar pada konten soal maupun jawaban') }}"
        >
            <div class="max-h-[280px] w-full space-y-[15px] overflow-y-auto">
                @foreach ($this->measuringInstrument->questions as $question)
                    <div class="h-fit w-full cursor-pointer rounded-xl border odd:bg-white even:bg-soft-blue-sky">
                        <div class="flex h-[74px] w-full overflow-hidden rounded-xl border shadow-sm">
                            <div class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#CFDEE9]">
                                <x-icon-file-text class="h-[28px] w-[28px] text-[#000000]" />
                            </div>
                            <div class="flex h-full w-full items-center overflow-hidden p-5">
                                <div class="flex min-w-0 flex-1 gap-x-5">
                                    <div class="h-full shrink-0 pr-[13px]">
                                        <p
                                            class="text-xs text-[#4e586d]"
                                            class="min-w-[130px] text-xs text-secondary-gray"
                                        >
                                            Kode Soal
                                        </p>
                                        <p class="mt-px text-sm font-semibold text-[#1F2937]">
                                            {{ $question->code }}
                                        </p>
                                    </div>
                                    <div class="h-full min-w-0 max-w-full shrink grow overflow-hidden">
                                        <p class="text-xs text-secondary-gray">Soal</p>
                                        <div
                                            class="mt-px overflow-hidden text-ellipsis whitespace-nowrap text-sm font-semibold text-[#1F2937]"
                                        >
                                            {!! $question->description !!}
                                        </div>
                                    </div>
                                    <div class="h-full shrink-0 pr-[42px]">
                                        <p class="min-w-[110px] text-xs text-secondary-gray">Level</p>
                                        <p
                                            @class([
                                                'mt-px text-sm font-semibold',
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
                                    class="transition-300 h-7 w-7 shrink-0 cursor-pointer text-[#1F2937]"
                                />
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-cards.project-group-card>

        <div class="flex gap-x-4">
            <x-buttons.primary-button
                type="button"
                class="transition-300 h-fit rounded-lg bg-blue-ui px-4 py-[14px] text-[15px] text-white hover:bg-slightly-dark-blue-ui"
                wire:click="goToEditPage"
            >
                {{ __('Edit Alat Ukur') }}
            </x-buttons.primary-button>

            <x-buttons.primary-button
                class="transition-300 h-fit border-none px-4 py-[14px] text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                wire:click="backToPreviousPage"
            >
                {{ __('Kembali ke Alat Ukur') }}
            </x-buttons.primary-button>
        </div>
    </div>
</div>
