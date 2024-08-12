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

    <article class="col-span-6">
        
    </article>
</section>
