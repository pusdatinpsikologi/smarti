<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app')] class extends Component {
    public $breadcrumbs = [];
    public function boot()
    {
    }

    public function mount()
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
    }
}; ?>

<div class="flex h-screen w-full select-none flex-col overflow-y-auto pb-5 pl-8 pr-[56px] pt-8">
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
    <h2 class="mb-5 py-2 font-quicksand text-3xl font-bold">Reading Comprehension</h2>
    <div class="flex w-full">
        <div class="mr-[107px]">
            <p class="text-xs text-[#6B7280]">Kode Alat Ukur</p>
            <p class="text-xl font-semibold">SO0129345</p>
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

    <x-cards.project-group-card :title="'Instruksi Pengerjaan'">
        <div class="mt-[15px] rounded-lg bg-[#F7FBFF] p-[30px]">
            <p class="text-lg font-semibold">Cara Pengerjaan Reading Comprehension</p>

            <div class="mt-5">
                <p class="mb-5 text-[15px] font-bold">Detil Instruksi</p>
                <ul class="list-decimal pl-5 text-[#1F2937]">
                    <li>Perhatikan dan bacalah soal dengan teliti sebelum anda menjawabnya</li>
                    <li>Anda hanya bisa memilih satu jawaban yang anda anggap benar</li>
                    <li>Kerjakan dulu soal yang menurut anda paling mudah</li>
                </ul>
            </div>
            <hr class="my-5" />
            <div class="">
                <p class="mb-5 text-[15px] font-bold">Contoh Soal</p>
                <p>1. Motor - Bensin = Pelari - ...</p>
                <ul class="text-[#1F2937]">
                    <li>a. Makanan</li>
                    <li>b. Sepatu</li>
                    <li>c. Baju</li>
                    <li>d. Jalan</li>
                    <li>e. Lintasan</li>
                </ul>
                <p class="mt-3">Jawaban: a. Makanan</p>
            </div>
        </div>
    </x-cards.project-group-card>
    <x-cards.project-group-card
        :classNames="['card' => ' max-h-fit flex flex-col items-center justify-center', 'container' => 'mt-[30px]']"
        :title="'Soal'"
        :description="'Anda dapat memasukan text atau gambar pada konten soal maupun jawaban.'"
    >
        <div class="w-full space-y-[15px]">
            @for ($i = 0; $i < 10; $i++)
                <div class="h-fit w-full cursor-pointer rounded-xl border odd:bg-white even:bg-[#ECF3F8]">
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
                                    <p class="mt-px text-[20px] font-semibold text-[#1F2937]">13314s</p>
                                </div>
                                <div class="h-full min-w-0 max-w-full shrink grow overflow-hidden">
                                    <p class="text-xs text-[#6B7280]">Soal</p>
                                    <p
                                        class="mt-px overflow-hidden text-ellipsis whitespace-nowrap text-[20px] font-semibold text-[#1F2937]"
                                    >
                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Alias iure dolore
                                        doloremque voluptatem quisquam suscipit! Sequi dolorum esse ex? Fugiat
                                        voluptatum saepe quidem delectus recusandae repellat, nemo ipsam ad tempora,
                                        atque voluptas odio ex, velit sit? Totam expedita ullam officiis voluptas, cum
                                        nihil, facilis ratione libero sapiente voluptatem numquam molestiae?
                                    </p>
                                </div>
                                <div class="h-full shrink-0 pr-[42px]">
                                    <p class="min-w-[110px] text-xs text-[#6B7280]">Level</p>
                                    <p class="mt-px text-[20px] font-semibold">Mudah</p>
                                </div>
                            </div>
                            <x-icon-chevron-right
                                height="17"
                                class="transition-300 h-[35px] w-[35px] shrink-0 cursor-pointer text-[#1F2937]"
                            />
                        </div>
                    </div>
                </div>
            @endfor
        </div>
    </x-cards.project-group-card>
    <div class="flex items-center gap-x-[10px]">
        <button
            class="mt-5 h-fit w-fit rounded-lg bg-blue-ui px-3 py-2 text-[15px] font-semibold text-white"
            wire:click="debug"
        >
            Edit Alat Ukur
        </button>
        <button class="ml-[10px] mt-5 h-fit w-fit px-3 py-3 text-[15px] text-[#6B7280]">Kembali Ke Alat Ukur</button>
    </div>
</div>
