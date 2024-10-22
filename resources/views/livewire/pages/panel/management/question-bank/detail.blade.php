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
    <h2 class="pb-8 font-quicksand text-3xl font-bold mt-[10px]">
        Kode Soal : S00129345
    </h2>
    <div class="w-full flex">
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
            <p class="text-xl font-semibold">Jessica - <span class="font-normal">01/11/24</span></p>
        </div>
    </div>
    <hr class="my-[30px]">
    <x-cards.project-group-card :title="'Konten Soal'">
        <div class="w-full h-fit bg-[#F7FBFF] rounded-lg flex items-center justify-center px-[30px] py-[25px]">
            <p class=" text-[#1F2937] text-[15px]">For covered which flatter he is parents the doing it and how evening.
                Hand. Of into to the
                to and by
                coffee he worthy the want when ticket options explains spree. Country.
                <br><br>
                Free intentionally on first the for on didn't before always how the clock bright time not build the
                origin than even thing having behind issues of to this be to the I until of person, considerations,
                preparation escape, the a his be the our at of made gone phase inn a not officers in networks.
            </p>
        </div>
    </x-cards.project-group-card>
    <x-cards.project-group-card :title="'Jawaban'" :classNames="['container' => 'relative mt-[30px]']">
        <div class="flex items-center absolute top-0 right-[66px] gap-x-[10px]">
            <p class="text-xs text-[#6B7280]">Tipe</p>
            <p class="text-xl font-semibold text-[#1F2937]">Text</p>
        </div>
        <div class="w-full h-fit bg-[#F7FBFF] rounded-lg flex items-center px-[30px] py-[25px]">
            <ul class="list-decimal pl-[20px] w-fit text-[15px]">
                <li>Validitas</li>
                <li class="relative ">
                    <span class="text-[#009F7D] font-bold ">Kepribadian</span>
                    <span class=" p-1 bg-[#CCFBF1] rounded-full  absolute top-0 left-[110%]"><x-icon-check
                            class="w-3 h-3 text-[#115E59]" />
                    </span>
                </li>
                <li>Reliabilitas</li>
                <li>Bakat</li>
                <li>Minat</li>
            </ul>
        </div>
    </x-cards.project-group-card>
    <div class="mt-5">
        <button class="px-3 h-fit py-2 bg-blue-ui text-[15px] text-white rounded-lg " wire:click='debug'>Edit
            Soal</button>
        <button class="px-3 h-fit py-2 text-[15px] ml-[10px] text-[#6B7280]">Kembali Ke Bank Soal</button>
    </div>
</div>
