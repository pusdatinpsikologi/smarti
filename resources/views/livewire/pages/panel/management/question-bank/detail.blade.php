<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Services\QuestionServices;
use App\Services\DateService;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    private $questionService;
    private $dateService;

    public $breadcrumbs = [];
    private $id;
    public $question;

    public function boot(QuestionServices $questionService, DateService $dateService)
    {
        $this->questionService = $questionService;
        $this->dateService = $dateService;
    }

    public function mount($id)
    {
        $this->breadcrumbs = [
            (object) [
                'name' => 'Bank Soal',
                'icon' => 'user',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Tambah Soal',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->id = $id;
        $this->question = $this->questionService->getQuestionById($id);
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/question-bank', navigate: true);
    }
}; ?>

<div class="flex h-screen w-full flex-col overflow-y-auto pb-5 pl-8 pr-[56px] pt-8">
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
    <h2 class="mt-[10px] pb-8 font-quicksand text-3xl font-bold">Kode Soal : {{ $this->question->code }}</h2>
    <div class="flex w-full">
        <div class="mr-[107px]">
            <p class="text-xs text-secondary-gray">Level</p>
            <p class="text-xl font-semibold">{{ $this->question->level }}</p>
        </div>
        <div class="mr-[30px]">
            <p class="text-xs text-secondary-gray">Tipe Soal</p>
            <p class="text-xl font-semibold">
                {{ $this->question->type == '' ? 'Belum Tersedia' : $this->question->type }}
            </p>
        </div>
        <div>
            <p class="text-xs text-secondary-gray">Update Terakhir</p>
            <p class="text-xl font-semibold">
                <span class="font-normal">
                    {{ $this->dateService->getFormattedDates($this->question->updated_at) }}
                </span>
            </p>
        </div>
    </div>
    <hr class="my-[30px]" />
    <x-cards.project-group-card :title="'Konten Soal'">
        <div class="flex h-fit w-full rounded-lg bg-[#F7FBFF] px-[30px] py-[25px]">
            {!! $this->question->description !!}
        </div>
    </x-cards.project-group-card>
    <x-cards.project-group-card :title="'Jawaban'" :classNames="['container' => 'relative mt-[30px]']">
        <div class="absolute right-[66px] top-0 flex items-center gap-x-[10px]">
            <p class="text-xs text-secondary-gray">Tipe</p>
            <p class="text-xl font-semibold text-[#1F2937]">
                {{ $this->question->attachment === null ? 'Text' : 'Gambar' }}
            </p>
        </div>
        <div class="flex h-fit w-full items-center rounded-lg bg-[#F7FBFF] px-[30px] py-[25px]">
            @if (empty($this->question->choices->items))
                <p class="relative font-bold text-dark-green">
                    @if (is_array($this->question->choices->answer))
                        @foreach ($this->question->choices->answer as $answer)
                            {{ $answer }}
                        @endforeach
                    @endif

                    @if (! is_array($this->question->choices->answer))
                        {{ $this->question->choices->answer }}
                    @endif

                    <span class="absolute left-[110%] rounded-full bg-smooth-green p-1">
                        <x-icon-check class="h-3 w-3 text-tertiary-green" />
                    </span>
                </p>
            @endif

            @if (! empty($this->question->choices->items))
                <ul class="w-fit list-decimal pl-[20px] text-[15px]">
                    @foreach ($this->question->choices->items as $item)
                        <li
                            wire:key="choice-{{ $item->id }}"
                            @class([
                                'relative',
                                'font-bold text-dark-green' => $item->checked,
                            ])
                        >
                            {{ ucfirst($item->text) }}
                            @if ($item->checked)
                                <span class="absolute left-[110%] rounded-full bg-smooth-green p-1">
                                    <x-icon-check class="h-3 w-3 text-tertiary-green" />
                                </span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </x-cards.project-group-card>
    <div class="mt-5">
        <button class="h-fit rounded-lg bg-blue-ui px-3 py-2 text-[15px] text-white">Edit Soal</button>
        <button class="ml-[10px] h-fit px-3 py-2 text-[15px] text-secondary-gray" wire:click="backToPreviousPage">
            Kembali Ke Bank Soal
        </button>
    </div>
</div>
