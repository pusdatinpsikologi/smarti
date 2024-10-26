<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Services\QuestionServices;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    private $questionService;
    public $breadcrumbs = [];
    private $id;
    public function boot(QuestionServices $questionService)
    {
        $this->questionService = $questionService;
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
        $question = $this->questionService->getQuestions($id);
        // dd($question);
    }
    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/question-bank', navigate: true);
    }
}; ?>

<div class="flex h-screen w-full flex-col overflow-y-auto pb-5 pl-8 pr-[56px] pt-8">
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
    <h2 class="mt-[10px] pb-8 font-quicksand text-3xl font-bold">Kode Soal : S00129345</h2>
    <div class="flex w-full">
        <div class="mr-[107px]">
            <p class="text-xs text-[#6B7280]">Level</p>
            <p class="text-xl font-semibold">Mudah</p>
        </div>
        <div class="mr-[30px]">
            <p class="text-xs text-[#6B7280]">Tipe Soal</p>
            <p class="text-xl font-semibold">Pilihan Ganda Bacaan</p>
        </div>
        <div>
            <p class="text-xs text-[#6B7280]">Update Terakhir</p>
            <p class="text-xl font-semibold">
                Jessica -
                <span class="font-normal">01/11/24</span>
            </p>
        </div>
    </div>
    <hr class="my-[30px]" />
    <x-cards.project-group-card :title="'Konten Soal'">
        <div class="flex h-fit w-full items-center justify-center rounded-lg bg-[#F7FBFF] px-[30px] py-[25px]">
            <p class="text-[15px] text-[#1F2937]">
                For covered which flatter he is parents the doing it and how evening. Hand. Of into to the to and by
                coffee he worthy the want when ticket options explains spree. Country.
                <br />
                <br />
                Free intentionally on first the for on didn't before always how the clock bright time not build the
                origin than even thing having behind issues of to this be to the I until of person, considerations,
                preparation escape, the a his be the our at of made gone phase inn a not officers in networks.
            </p>
        </div>
    </x-cards.project-group-card>
    <x-cards.project-group-card :title="'Jawaban'" :classNames="['container' => 'relative mt-[30px]']">
        <div class="absolute right-[66px] top-0 flex items-center gap-x-[10px]">
            <p class="text-xs text-[#6B7280]">Tipe</p>
            <p class="text-xl font-semibold text-[#1F2937]">Text</p>
        </div>
        <div class="flex h-fit w-full items-center rounded-lg bg-[#F7FBFF] px-[30px] py-[25px]">
            <ul class="w-fit list-decimal pl-[20px] text-[15px]">
                <li>Validitas</li>
                <li class="relative">
                    <span class="font-bold text-[#009F7D]">Kepribadian</span>
                    <span class="absolute left-[110%] top-0 rounded-full bg-[#CCFBF1] p-1">
                        <x-icon-check class="text-tertiary-green h-3 w-3" />
                    </span>
                </li>
                <li>Reliabilitas</li>
                <li>Bakat</li>
                <li>Minat</li>
            </ul>
        </div>
    </x-cards.project-group-card>
    <div class="mt-5">
        <button class="h-fit rounded-lg bg-blue-ui px-3 py-2 text-[15px] text-white" wire:click="debug">
            Edit Soal
        </button>
        <button class="ml-[10px] h-fit px-3 py-2 text-[15px] text-[#6B7280]">Kembali Ke Bank Soal</button>
    </div>
</div>
