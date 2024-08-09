<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use App\Services\myTests\MyTestServices;

new #[Layout('layouts.confirmation')] class extends Component {
    #[Locked]
    public string $testId;

    #[Locked]
    public string $subtestId;

    private $testServices;
    public $subtest;

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount($id, $subtestId)
    {
        $this->testId = $id;
        $this->subtestId = $subtestId;
        $this->subtest = $this->testServices->getSubtestById(
            $id,
            $this->subtestId,
        );
    }

    public function startTest()
    {
        $this->redirectRoute(
            'my-test/{id}/subtest/{subtestId}',
            [$this->testId, $this->subtestId],
            navigate: true,
        );
    }

    public function backToPreviousPage()
    {
        $this->redirectRoute('my-test', navigate: true);
    }
}; ?>

<section
    x-data="{ isEnsure: false }"
    class="flex min-h-screen w-full select-none flex-wrap justify-between gap-x-14 gap-y-10 p-10"
    :class="isEnsure && 'overflow-hidden max-h-screen'"
>
    <!-- max-h-screen overflow-hidden -->
    <div
        class="absolute right-0 top-0 z-10 h-full w-full bg-white/30 backdrop-blur-md"
        x-show="isEnsure"
    ></div>
    <article
        class="absolute right-1/2 top-1/2 z-50 flex w-full max-w-[400px] -translate-y-1/2 translate-x-1/2 flex-col items-center rounded-2xl bg-white p-10 shadow-card"
        x-show="isEnsure"
    >
        <button
            class="-mr-[30px] -mt-[30px] ml-auto w-fit p-[11px]"
            x-on:click="isEnsure = false"
        >
            <x-icon-x class="h-4 w-4" />
        </button>

        <div
            class="-mt-3 grid h-16 w-16 place-items-center rounded-full border-8 border-[#FEFCE8] bg-[#FEF9C3] text-[#854D0E]"
        >
            <x-icon-alert-triangle />
        </div>

        <h5 class="mt-5 text-2xl font-bold text-preline-dark">Perhatian</h5>

        <p class="mt-2.5 text-center font-medium text-tertiary-gray">
            Apakah Anda yakin menjalankan “
            <strong class="font-semibold text-preline-dark">
                Tes Intelegensi (IQ) - Similarities
            </strong>
            ” ?
        </p>

        <dl class="mt-2.5 py-2.5">
            <dd class="inline-flex items-center">
                <x-icon-check class="mr-2 h-6 w-6" />
                Test ini dibatasi oleh waktu
            </dd>
            <dd class="inline-flex items-center">
                <x-icon-check class="mr-2 h-6 w-6" />
                Waktu test ± 50 menit - 1 jam
            </dd>
            <dd class="inline-flex items-center">
                <x-icon-check class="mr-2 h-6 w-6" />
                Test hanya bisa dilakukan 1x
            </dd>
        </dl>

        <div class="mt-5">
            <button
                class="rounded-lg border px-4 py-2 shadow-text-input"
                x-on:click="isEnsure = false"
            >
                Batal
            </button>

            <x-primary-button
                class="rounded-lg px-4 py-2 text-white shadow-text-input"
                wire:click="startTest"
            >
                Ya, Mulai
            </x-primary-button>
        </div>
    </article>

    <blockquote class="w-full">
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
            <span class="text-black-ui">Tes Intelegensi (IQ)</span>
        </hgroup>

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">
            Persiapan Tes
        </h2>
    </blockquote>

    <article
        class="min-h-[calc(100%-114.5px)] max-w-80 basis-4/12 rounded-[20px] border border-pastel-outline-sky bg-pastel-background-sky p-[30px] pb-20"
    >
        <figure
            class="mx-auto grid aspect-[3/2] w-full place-items-center overflow-clip rounded-[10px] bg-preline-dark"
        >
            <video
                id="videoPreview"
                class="h-full w-full bg-white"
                autoplay
            ></video>
        </figure>

        @script
            <script>
                const videoPreview = document.getElementById('videoPreview');
                let mediaRecorder;

                try {
                    const stream =
                        await navigator.mediaDevices.getUserMedia({
                            video: true,
                        });

                    videoPreview.srcObject = stream;
                    mediaRecorder = new MediaRecorder(stream);

                    mediaRecorder.start();
                } catch (error) {
                    window.alert('Error starting recording:', error);
                }
            </script>
        @endscript

        <dl>
            <dt class="mt-5 text-nowrap text-base font-semibold">
                Total Waktu
            </dt>
            <dd class="mt-4 text-base font-normal">± 50 menit - 1 jam</dd>
        </dl>

        <ul class="mt-8">
            <li class="flex">
                <hgroup class="flex flex-col items-center">
                    <div class="grid place-items-center p-2.5">
                        <span class="h-2 w-2 rounded-full bg-badge-blue"></span>
                    </div>
                    <hr class="h-full w-0 border border-pastel-dot-sky" />
                </hgroup>
                <blockquote class="mb-3 pl-3">
                    <h6 class="mt-1 font-semibold text-badge-blue">
                        Similarities
                    </h6>
                    <p class="mt-1 text-tertiary-gray">15 Soal - 10 menit</p>
                </blockquote>
            </li>

            <li class="flex">
                <hgroup class="flex flex-col items-center">
                    <div class="grid place-items-center p-2.5">
                        <span
                            class="h-2 w-2 rounded-full border border-pastel-dot-sky bg-white"
                        ></span>
                    </div>
                    <hr class="h-full w-0 border border-pastel-dot-sky" />
                </hgroup>
                <blockquote class="mb-3 pl-3">
                    <h6 class="mt-1 font-semibold text-preline-dark">
                        Vocabulary
                    </h6>
                </blockquote>
            </li>

            <li class="flex">
                <hgroup class="flex flex-col items-center">
                    <div class="grid place-items-center p-2.5">
                        <span
                            class="h-2 w-2 rounded-full border border-pastel-dot-sky bg-white"
                        ></span>
                    </div>
                    <hr class="h-full w-0 border border-pastel-dot-sky" />
                </hgroup>
                <blockquote class="mb-3 pl-3">
                    <h6 class="mt-1 font-semibold text-preline-dark">
                        Block Design
                    </h6>
                </blockquote>
            </li>

            <li class="flex">
                <hgroup class="flex flex-col items-center">
                    <div class="grid place-items-center p-2.5">
                        <span
                            class="h-2 w-2 rounded-full border border-pastel-dot-sky bg-white"
                        ></span>
                    </div>
                    <hr class="h-full w-0 border border-pastel-dot-sky" />
                </hgroup>
                <blockquote class="mb-3 pl-3">
                    <h6 class="mt-1 font-semibold text-preline-dark">
                        Matrix Reasoning
                    </h6>
                </blockquote>
            </li>

            <li class="flex">
                <hgroup class="flex flex-col items-center">
                    <div class="grid place-items-center p-2.5">
                        <span
                            class="h-2 w-2 rounded-full border border-pastel-dot-sky bg-white"
                        ></span>
                    </div>
                    <hr class="h-full w-0 border border-pastel-dot-sky" />
                </hgroup>
                <blockquote class="mb-3 pl-3">
                    <h6 class="mt-1 font-semibold text-preline-dark">
                        Figure Weight
                    </h6>
                </blockquote>
            </li>

            <li class="flex">
                <hgroup class="flex flex-col items-center">
                    <div class="grid place-items-center p-2.5">
                        <span
                            class="h-2 w-2 rounded-full border border-pastel-dot-sky bg-white"
                        ></span>
                    </div>
                    <hr class="h-full w-0 border border-pastel-dot-sky" />
                </hgroup>
                <blockquote class="mb-3 pl-3">
                    <h6 class="mt-1 font-semibold text-preline-dark">
                        Digit Span and Coding
                    </h6>
                </blockquote>
            </li>
        </ul>
    </article>

    <article
        class="grow basis-8/12 space-y-8 py-5 text-preline-dark"
        x-data="{ isAgree: false }"
    >
        <h4 class="text-nowrap font-semibold">Petunjuk Umum</h4>
        <p class="mt-8 w-10/12 text-sm">
            Kesamaan mengukur pemikiran logis, pembentukan konsep verbal dan
            penalaran abstrak verbal. Dua objek atau konsep yang serupa tetapi
            berbeda disajikan, dan siswa diminta untuk menceritakan persamaan
            atau perbedaannya.
            <br />
            <br />
            Kesamaan adalah sub-tes inti Pemahaman Verbal tanpa batas waktu.
        </p>

        <h5 class="text-nowrap font-semibold">Contoh</h5>
        <blockquote
            class="relative space-y-4 rounded-xl border bg-white p-5 shadow-text-input"
        >
            <p class="mt-0 text-sm text-tertiary-gray">
                Bagaimana kemarahan dan kegembiraan serupa?
                <span
                    class="absolute right-5 rounded-full border border-badge-outline-blue px-4 py-2 text-badge-outline-blue"
                >
                    1 Poin
                </span>
            </p>
            <label
                for="answer_1"
                class="flex w-fit cursor-pointer items-center gap-x-4 has-[*:disabled]:cursor-not-allowed"
            >
                <input
                    id="answer_1"
                    type="checkbox"
                    class="cursor-pointer rounded accent-badge-blue disabled:cursor-not-allowed"
                    disabled="disabled"
                    checked="checked"
                />
                <span class="select-none font-medium">
                    Situasi eksternal tidak pernah mempengaruhi emosi
                </span>
            </label>
            <label
                for="answer_1"
                class="flex w-fit cursor-pointer items-center gap-x-4 has-[*:disabled]:cursor-not-allowed"
            >
                <input
                    id="answer_1"
                    type="checkbox"
                    class="cursor-pointer rounded accent-badge-blue disabled:cursor-not-allowed"
                    disabled="disabled"
                />
                <span class="select-none font-medium">
                    Pemikiran internal tidak memiliki perandalam timbulnya emosi
                </span>
            </label>
            <label
                for="answer_1"
                class="flex w-fit cursor-pointer items-center gap-x-4 has-[*:disabled]:cursor-not-allowed"
            >
                <input
                    id="answer_1"
                    type="checkbox"
                    class="cursor-pointer rounded accent-badge-blue disabled:cursor-not-allowed"
                    disabled="disabled"
                />
                <span class="select-none font-medium">
                    Hubungan interpersonal tidak berkontribusi pada munculnya
                    emosi
                </span>
            </label>
            <label
                for="answer_1"
                class="flex w-fit cursor-pointer items-center gap-x-4 has-[*:disabled]:cursor-not-allowed"
            >
                <input
                    id="answer_1"
                    type="checkbox"
                    class="cursor-pointer rounded accent-badge-blue disabled:cursor-not-allowed"
                    disabled="disabled"
                />
                <span class="select-none font-medium">
                    Tuntutan dan harapan dapat menjadi penyebabemosi
                </span>
            </label>
        </blockquote>

        <x-primary-button
            type="button"
            class="select-none px-4 py-2 text-white disabled:bg-gray-200 disabled:text-gray-400"
            x-on:click="isEnsure = true"
        >
            Mulai Test
        </x-primary-button>
    </article>
</section>
