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
                'name' => 'Alat Ukur',
                'icon' => 'user',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Detil',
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
            <p class="text-xs text-secondary-gray">Kode Alat Ukur</p>
            <p class="text-sm font-semibold">{{ $this->measuringInstrument->code }}</p>
        </div>
        <div class="mr-[30px]">
            <p class="text-xs text-secondary-gray">Tipe Soal</p>
            <p class="text-sm font-semibold">{{ $this->measuringInstrument->type }}</p>
        </div>
        <div>
            <p class="text-xs text-secondary-gray">Update Terakhir</p>
            <p class="text-sm font-semibold">
                <span class="font-normal">{{ $this->getLastUpdatedAt($this->measuringInstrument->updated_at) }}</span>
            </p>
        </div>
    </div>

    <hr class="my-[30px]" />

    <div class="flex flex-col gap-y-4">
        <x-cards.project-group-card :title="'Instruksi Pengerjaan'">
            <div class="mt-[15px] rounded-lg bg-[#F7FBFF] p-[30px]">
                <p class="text-lg font-semibold">{{ $this->measuringInstrument->instruction_title }}</p>

                <div class="mt-5">
                    <p class="mb-5 text-[15px] font-bold">Detil Instruksi</p>
                    <ul class="list-decimal text-sm text-[#1F2937]">
                        {!! $this->measuringInstrument->instruction_description !!}
                    </ul>
                </div>
                <hr class="my-5" />
                <div>
                    <p class="mb-5 text-[15px] font-bold">Contoh Soal</p>
                    {!! $this->measuringInstrument->sample_question_description !!}
                </div>
            </div>
        </x-cards.project-group-card>

        <x-cards.project-group-card
            :classNames="['card' => ' max-h-fit flex flex-col items-center justify-center', 'container' => 'mt-[30px]']"
            :title="'Soal'"
            :description="'Anda dapat memasukan text atau gambar pada konten soal maupun jawaban.'"
        >
            <div class="w-full space-y-[15px]">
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
                                        <p class="mt-px text-[20px] font-semibold">{{ $question->level }}</p>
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
                {{ __('Kembali Ke Alat Ukur') }}
            </x-buttons.primary-button>
        </div>
    </div>
</div>
