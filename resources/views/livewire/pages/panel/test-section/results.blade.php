<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

use App\Services\MyTests\MyTestServices;

new #[Layout('layouts.confirmation')] class extends Component {
    private $testServices;
    public $subtest;

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount($id)
    {
        $this->subtestId = $id;
    }
}; ?>

<section class="grid w-full grid-cols-12 gap-16 p-10">
    <blockquote class="col-span-12 mb-0.5">
        <hgroup class="inline-flex items-center gap-x-4">
            <div class="inline-flex items-center gap-x-2.5 text-blue-ui">
                <x-icon-clipboard />
                <span
                    class="cursor-pointer text-sm font-medium"
                    wire:click="backToPreviousPage"
                >
                    Tes Anda
                </span>
            </div>
            <x-icon-chevron-right />
            <span class="font-semibold text-black-ui">
                Tes Intelegensi (IQ)
            </span>
        </hgroup>

        <h2 class="leading mt-px text-3xl font-bold text-black-ui">
            Hasil Tes
        </h2>
    </blockquote>

    <article class="col-span-3 flex flex-col items-start justify-start gap-4">
        <h4 class="text-base font-semibold">Subtest</h4>

        <ul class="w-full">
            <li
                class="inline-flex w-full items-center border-b px-4 py-2 text-xs font-medium"
            >
                <span class="mr-2 h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                Similarities
            </li>
            <li
                class="inline-flex w-full items-center border-b px-4 py-2 text-xs font-medium"
            >
                <span class="mr-2 h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                Vocabulary
            </li>
            <li
                class="inline-flex w-full items-center border-b px-4 py-2 text-xs font-medium"
            >
                <span class="mr-2 h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                Block Design
            </li>
            <li
                class="inline-flex w-full items-center border-b px-4 py-2 text-xs font-medium"
            >
                <span class="mr-2 h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                Matrix Reasoning
            </li>
            <li
                class="inline-flex w-full items-center border-b px-4 py-2 text-xs font-medium"
            >
                <span class="mr-2 h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                Figure Weights
            </li>
            <li
                class="inline-flex w-full items-center border-b px-4 py-2 text-xs font-medium"
            >
                <span class="mr-2 h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                Digit Span and Coding
            </li>
        </ul>

        <p>
            Jumlah Tes :
            <strong class="font-semibold">60 Soal</strong>
        </p>
        <p>
            Total Waktu :
            <strong class="font-semibold">58 menit</strong>
        </p>
    </article>

    <br class="col-span-1" />

    <article class="col-span-6">
        <ul class="overflow-hidden rounded-xl border">
            <li
                class="relative flex items-center justify-start gap-x-2 px-4 py-3 odd:bg-white even:bg-gray-50"
            >
                <span
                    class="grid place-items-center rounded-full bg-teal-100 p-[5px]"
                >
                    <x-icon-check class="h-4 w-4 text-teal-800" />
                </span>
                <p
                    class="inline-flex w-full items-center pr-24 text-base font-medium text-black-ui"
                >
                    Reading Comprehension
                    <span class="ml-auto text-xl font-semibold">95</span>
                </p>
                <span
                    class="absolute right-4 top-1/2 ml-auto -translate-y-1/2 text-nowrap rounded-full bg-blue-100 px-[5.5px] text-[10px] font-medium text-blue-800"
                >
                    Diatas Rata-rata
                </span>
            </li>

            <li
                class="relative flex items-center justify-start gap-x-2 px-4 py-3 odd:bg-white even:bg-gray-50"
            >
                <span
                    class="grid place-items-center rounded-full bg-teal-100 p-[5px]"
                >
                    <x-icon-check class="h-4 w-4 text-teal-800" />
                </span>
                <p
                    class="inline-flex w-full items-center pr-24 text-base font-medium text-black-ui"
                >
                    Induction
                    <span class="ml-auto text-xl font-semibold">110</span>
                </p>
                <span
                    class="absolute right-4 top-1/2 ml-auto -translate-y-1/2 text-nowrap rounded-full bg-blue-100 px-[5.5px] text-[10px] font-medium text-blue-800"
                >
                    Superior
                </span>
            </li>

            <li
                class="relative flex items-center justify-start gap-x-2 px-4 py-3 odd:bg-white even:bg-gray-100"
            >
                <span
                    class="grid place-items-center rounded-full bg-teal-100 p-[5px]"
                >
                    <x-icon-check class="h-4 w-4 text-teal-800" />
                </span>
                <p
                    class="inline-flex w-full items-center pr-24 text-base font-medium text-black-ui"
                >
                    Working Memory
                    <span class="ml-auto text-xl font-semibold">110</span>
                </p>
                <span
                    class="absolute right-4 top-1/2 ml-auto -translate-y-1/2 text-nowrap rounded-full bg-blue-100 px-[5.5px] text-[10px] font-medium text-blue-800"
                >
                    Diatas Rata-rata
                </span>
            </li>

            <li
                class="relative flex items-center justify-start gap-x-2 px-4 py-3 odd:bg-white even:bg-gray-100"
            >
                <span
                    class="grid place-items-center rounded-full bg-teal-100 p-[5px]"
                >
                    <x-icon-check class="h-4 w-4 text-teal-800" />
                </span>
                <p
                    class="inline-flex w-full items-center pr-24 text-base font-medium text-black-ui"
                >
                    Quantitative
                    <span class="ml-auto text-xl font-semibold">110</span>
                </p>
                <span
                    class="absolute right-4 top-1/2 ml-auto -translate-y-1/2 text-nowrap rounded-full bg-blue-100 px-[5.5px] text-[10px] font-medium text-blue-800"
                >
                    Diatas Rata-rata
                </span>
            </li>

            <li
                class="relative flex items-center justify-start gap-x-2 px-4 py-3 odd:bg-white even:bg-gray-100"
            >
                <span
                    class="grid place-items-center rounded-full bg-teal-100 p-[5px]"
                >
                    <x-icon-check class="h-4 w-4 text-teal-800" />
                </span>
                <p
                    class="inline-flex w-full items-center pr-24 text-base font-medium text-black-ui"
                >
                    Visualisasi
                    <span class="ml-auto text-xl font-semibold">110</span>
                </p>
                <span
                    class="absolute right-4 top-1/2 ml-auto -translate-y-1/2 text-nowrap rounded-full bg-blue-100 px-[5.5px] text-[10px] font-medium text-blue-800"
                >
                    Diatas Rata-rata
                </span>
            </li>

            <li
                class="relative flex items-center justify-start gap-x-2 px-4 py-3 odd:bg-white even:bg-gray-100"
            >
                <span
                    class="grid place-items-center rounded-full bg-teal-100 p-[5px]"
                >
                    <x-icon-check class="h-4 w-4 text-teal-800" />
                </span>
                <p
                    class="inline-flex w-full items-center pr-24 text-base font-medium text-black-ui"
                >
                    Perceptual Speed
                    <span class="ml-auto text-xl font-semibold">110</span>
                </p>
                <span
                    class="absolute right-4 top-1/2 ml-auto -translate-y-1/2 text-nowrap rounded-full bg-blue-100 px-[5.5px] text-[10px] font-medium text-blue-800"
                >
                    Diatas Rata-rata
                </span>
            </li>
        </ul>

        <div class="my-7 flex items-center gap-x-16">
            <h4 class="text-nowrap text-lg font-medium">Hasil Tes Anda</h4>
            <hr class="w-full" />
        </div>

        <fieldset
            class="rounded-xl border bg-white p-5 text-center shadow-text-input"
        >
            <h6 class="text-[50px] font-semibold leading-none text-blue-600">
                100
            </h6>
            <p class="text-lg font-normal">Diatas rata-rata</p>
        </fieldset>

        <x-primary-button class="mt-7 px-4 py-2 text-white">
            Lihat Laporan
        </x-primary-button>
    </article>

    <br class="col-span-1" />
</section>
