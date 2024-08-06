<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component {
    public function mount($id)
    {
    }
}; ?>

<section class="grid grid-cols-12 gap-10 p-5">
    <blockquote class="col-span-12">
        <hgroup class="inline-flex items-center gap-x-4">
            <div class="inline-flex items-center gap-x-2.5 text-blue-ui">
                <x-icon-clipboard />
                <span class="text-sm font-medium">Tes Anda</span>
            </div>
            <x-icon-chevron-right />
            <span class="text-black-ui">Detil</span>
        </hgroup>

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">
            Tes Intelegensi (IQ)
        </h2>
    </blockquote>

    <article class="col-span-4">
        <figure class="overflow-clip rounded-xl">
            <picture>
                <source
                    media="(width >= 0px)"
                    srcset="/images/test-thumbnail-test_intelegensi_(IQ).jpg"
                />
                <img
                    src="/images/test-thumbnail-test_intelegensi_(IQ).jpg"
                    alt="Thumbnail - Test Intelegensi (IQ)"
                />
            </picture>
        </figure>

        <dl class="flex flex-col gap-y-4 p-5">
            <dt class="font-semibold">Subtest</dt>

            <ul class="flex flex-col">
                <li
                    class="!my-0 inline-flex items-center gap-x-2 text-nowrap border-b px-4 py-2"
                >
                    <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                    Similarities
                </li>
                <li
                    class="!my-0 inline-flex items-center gap-x-2 text-nowrap border-b px-4 py-2"
                >
                    <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                    Vocabulary
                </li>
                <li
                    class="!my-0 inline-flex items-center gap-x-2 text-nowrap border-b px-4 py-2"
                >
                    <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                    Block Design
                </li>
                <li
                    class="!my-0 inline-flex items-center gap-x-2 text-nowrap border-b px-4 py-2"
                >
                    <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                    Matrix Reasoning
                </li>
                <li
                    class="!my-0 inline-flex items-center gap-x-2 text-nowrap border-b px-4 py-2"
                >
                    <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                    Figure Weights
                </li>
                <li
                    class="!my-0 inline-flex items-center gap-x-2 text-nowrap border-b px-4 py-2"
                >
                    <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                    Digit Span and Coding
                </li>
            </ul>

            <dt class="font-semibold">Total Waktu</dt>

            <dd>± 50 menit - 1 jam</dd>
        </dl>
    </article>

    <article class="col-span-8 space-y-7">
        <h4
            class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium"
        >
            Detil Tes
            <hr class="w-full" />
        </h4>
        <p>
            Tes psikologi adalah prosedur yang digunakan untuk mengukur dan
            mengevaluasi berbagai aspek psikologi seseorang, seperti kognisi,
            emosi, kepribadian, sikap, perilaku, dan fungsi mental lainnya.
            Tujuan dari tes ini adalah untuk mendapatkan informasi yang tidak
            bias tentang karakteristik dan potensi psikologis seseorang sehingga
            mereka dapat lebih memahami diri mereka lebih baik.
        </p>
        <h4
            class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium"
        >
            Jadwal Tes
            <hr class="w-full" />
        </h4>
        <blockquote class="inline-flex gap-x-5">
            <p class="inline-flex items-center">
                <x-icon-calendar-check class="h-4 w-4" />
                <span class="ml-2">19 Agustus 2024</span>
            </p>
            <p class="inline-flex items-center">
                <x-icon-clock-5 class="h-4 w-4" />
                <span class="ml-2">09.00 - 10.00 WIB</span>
            </p>
            <span class="rounded-full px-4 py-2 border border-badge-outline-blue text-badge-blue">Shift 1</span>
        </blockquote>
        <h4
            class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium"
        >
            Teknis Pelaksanaan
            <hr class="w-full" />
        </h4>
    </article>
</section>
