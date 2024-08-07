<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\Session;

use App\Services\myTests\MyTestServices;

new #[Layout('layouts.confirmation')] class extends Component {
    #[Locked]
    public string $subtestId;

    private $testServices;
    public $subtest;

    public string $answer;

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount($id, $subtestId)
    {
        $this->subtestId = $subtestId;
        $this->subtest = $this->testServices->getSubtestById(
            $id,
            $this->subtestId,
        );
    }

    public function saveAnswer()
    {
        $allAnswer = session('answer', []);
        $currentAnswer = (object) [
            'subtestId' => $this->subtestId,
            'questionId' => 1,
            'answer' => $this->answer,
        ];
        $allAnswer[] = $currentAnswer;
        session(['answer' => $allAnswer]);
    }

    public function showResult()
    {
        $this->testServices->getAllAnswer();
    }
}; ?>

<section
    class="flex min-h-screen w-full select-none flex-wrap justify-between gap-x-14 gap-y-10 p-10"
>
    <blockquote class="w-full">
        <hgroup class="inline-flex items-center gap-x-4">
            <div class="inline-flex items-center gap-x-2.5 text-blue-ui">
                <x-icon-clipboard />
                <span class="text-sm font-medium">Tes Anda</span>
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
            <img
                src="/images/dummy_camera.jpg"
                alt="dummy_camera"
                class="h-full w-full"
            />
        </figure>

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
                    <hr class="border-pastel-dot-sky h-full w-0 border" />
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
                            class="border-pastel-dot-sky h-2 w-2 rounded-full border bg-white"
                        ></span>
                    </div>
                    <hr class="border-pastel-dot-sky h-full w-0 border" />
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
                            class="border-pastel-dot-sky h-2 w-2 rounded-full border bg-white"
                        ></span>
                    </div>
                    <hr class="border-pastel-dot-sky h-full w-0 border" />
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
                            class="border-pastel-dot-sky h-2 w-2 rounded-full border bg-white"
                        ></span>
                    </div>
                    <hr class="border-pastel-dot-sky h-full w-0 border" />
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
                            class="border-pastel-dot-sky h-2 w-2 rounded-full border bg-white"
                        ></span>
                    </div>
                    <hr class="border-pastel-dot-sky h-full w-0 border" />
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
                            class="border-pastel-dot-sky h-2 w-2 rounded-full border bg-white"
                        ></span>
                    </div>
                    <hr class="border-pastel-dot-sky h-full w-0 border" />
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
                    Hubungan interpersonal tidak berkontribusipada munculnya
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
            wire:click="startTest"
        >
            Mulai Test
        </x-primary-button>
    </article>
</section>
