<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use App\Services\MyTestServices;

new #[Layout('layouts.test-base')] class extends Component {
    #[Locked]
    public string $testId;

    #[Locked]
    public string $subtestId;

    public $test;
    private $testServices;
    public array $allSubtest;
    public $subtest;
    public $breadcrumbs = [];
    public $is_use_camera;
    public $isModalOpen;

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount($id, $subtestId)
    {
        $isModalOpen = false;
        $this->testId = $id;
        $this->dispatch('fullscreen please', $this->openModal());

        $this->test = $this->testServices->getTestById($this->testId);
        $this->subtestId = $subtestId;

        $this->allSubtest = $this->test->subtests;
        $this->subtest = array_values(
            array_filter($this->allSubtest, function ($item) use ($subtestId) {
                return $item->id === $subtestId;
            }),
        )[0];

        $this->checkCameraSettings();

        $this->breadcrumbs = [
            (object) [
                'name' => 'Tes Anda',
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => $this->test->name,
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
    }

    public function checkCameraSettings()
    {
        if (Session::has('is_camera_active')) {
            $this->is_use_camera = Session::get('is_camera_active');
        }
    }

    public function startTest()
    {
        $this->redirectRoute('my-test/{id}/subtest/{subtestId}', [$this->testId, $this->subtestId], navigate: true);
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('my-test', navigate: true);
    }

    public function openModal()
    {
        $this->isModalOpen = true;
    }
}; ?>

<section
    id="fullscreen-container"
    x-data="{ isEnsure: false }"
    class="flex min-h-screen w-full select-none flex-wrap justify-between gap-x-14 gap-y-10 overflow-auto bg-soft-blue-ui p-10"
    :class="isEnsure && 'overflow-hidden max-h-screen'"
>
    <div class="absolute right-0 top-0 z-10 h-full w-full bg-white/30 backdrop-blur-md" x-show="isEnsure"></div>
    <article
        class="absolute right-1/2 top-1/2 z-50 flex w-full max-w-[400px] -translate-y-1/2 translate-x-1/2 flex-col items-center rounded-2xl bg-white p-10 shadow-card"
        x-show="isEnsure"
    >
        <button class="-mr-[30px] -mt-[30px] ml-auto w-fit p-[11px]" x-on:click="isEnsure = false">
            <x-icon-x class="h-4 w-4" />
        </button>

        <div
            class="-mt-3 grid h-16 w-16 place-items-center rounded-full border-8 border-[#FEFCE8] bg-[#FEF9C3] text-[#854D0E]"
        >
            <x-icon-alert-triangle />
        </div>

        <h5 class="mt-5 text-2xl font-bold text-gray-800">Perhatian</h5>

        <p class="mt-2.5 text-center font-medium text-secondary-gray">
            Apakah Anda yakin menjalankan “
            <strong class="font-semibold text-gray-800">
                {{ $test->name }} -
                {{ $this->subtest->name }}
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
                Waktu test ± {{ $this->test->duration }} menit
            </dd>
            <dd class="inline-flex items-center">
                <x-icon-check class="mr-2 h-6 w-6" />
                Test hanya bisa dilakukan 1x
            </dd>
        </dl>

        <div class="mt-5">
            <button class="rounded-lg border px-4 py-2 shadow-text-input" x-on:click="isEnsure = false">
                Batal
            </button>

            <x-buttons.primary-button
                class="rounded-lg bg-blue-ui px-4 py-2 text-white shadow-text-input"
                wire:click="startTest"
            >
                Ya, Mulai
            </x-buttons.primary-button>
        </div>
    </article>

    <blockquote class="w-full">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">Persiapan Tes</h2>
    </blockquote>

    <article
        x-data="{ isCameraActive: false }"
        class="min-h-[calc(100%-114.5px)] max-w-80 basis-4/12 rounded-[20px] border border-pastel-outline-sky bg-pastel-background-sky p-[30px] pb-20"
    >
        <figure class="mx-auto grid aspect-[3/2] w-full place-items-center overflow-clip rounded-[10px] bg-gray-800">
            <video id="videoPreview" class="h-full w-full bg-white" autoplay></video>
        </figure>

        <dl>
            <dt class="mt-5 text-nowrap text-base font-semibold">Total Waktu</dt>
            <dd class="mt-4 text-base font-normal">{{ $this->test->duration }} Menit</dd>
        </dl>

        <ul class="mt-8">
            @foreach ($this->allSubtest as $subtest)
                <li class="flex">
                    <hgroup class="flex flex-col items-center">
                        <div class="grid place-items-center p-2.5">
                            <span
                                @class([
                                    'h-2 w-2 rounded-full',
                                    'bg-badge-blue' => $this->subtestId == $subtest->id,
                                    'border border-pastel-dot-sky bg-white' => $this->subtestId != $subtest->id,
                                ])
                            ></span>
                        </div>
                        <hr class="h-full w-0 border border-pastel-dot-sky" />
                    </hgroup>
                    <blockquote class="mb-3 pl-3">
                        <h6
                            @class([
                                'mt-1 font-semibold',
                                'text-badge-blue' => $this->subtestId == $subtest->id,
                            ])
                        >
                            {{ $subtest->name }}
                        </h6>

                        @if ($this->subtestId == $subtest->id)
                            <p class="mt-1 text-secondary-gray">
                                {{ $subtest->settings->number_of_questions }} Soal -
                                {{ $subtest->settings->duration }} menit
                            </p>
                        @endif
                    </blockquote>
                </li>
            @endforeach
        </ul>
    </article>

    <article class="grow basis-8/12 space-y-8 py-5 text-gray-800" x-data="{ isAgree: false }">
        <h4 class="text-nowrap font-semibold">
            {{ $this->subtest->questions[0]->instruction_title }}
        </h4>
        <div class="mt-8 text-sm">
            {!! $this->subtest->questions[0]->instruction_description !!}
        </div>

        <h5 class="text-nowrap font-semibold">Contoh</h5>
        <blockquote class="relative space-y-4 rounded-xl border bg-white p-5 shadow-text-input">
            <p class="mt-0 text-sm text-secondary-gray">
                Bagaimana kemarahan dan kegembiraan serupa?
                <x-badge name="1 Poin" class="absolute right-5 px-3 py-1" />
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
                <span class="select-none font-medium">Situasi eksternal tidak pernah mempengaruhi emosi</span>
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
                    Hubungan interpersonal tidak berkontribusi pada munculnya emosi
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
                <span class="select-none font-medium">Tuntutan dan harapan dapat menjadi penyebabemosi</span>
            </label>
        </blockquote>

        <x-buttons.primary-button
            type="button"
            class="select-none bg-blue-ui px-4 py-2 text-white disabled:bg-gray-200 disabled:text-gray-400"
            x-on:click="isEnsure = true"
        >
            Mulai Test
        </x-buttons.primary-button>
    </article>

    <div x-data="{ isModalOpen: $wire.entangle('isModalOpen') }">
        <div
            x-show="isModalOpen"
            class="absolute bottom-0 left-0 right-0 top-0 z-20 flex h-screen w-full items-center justify-center bg-black/30 backdrop-blur-md"
        >
            <div
                class="rouded-xl flex flex-col items-center justify-center gap-5 rounded-xl bg-white px-[50px] py-10"
                onclick="event.stopPropagation()"
            >
                <p class="font-quicksand text-lg font-bold">
                    {{ __('Silahkan gunakan fullscreen sebelum memulai tes') }}
                </p>
                <x-buttons.primary-button
                    id="btn-fullscreen"
                    type="button"
                    :disabled="false"
                    class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white"
                >
                    {{ __('OK') }}
                </x-buttons.primary-button>
            </div>
        </div>
    </div>
</section>

@script
    <script>

        const enterFullScreen = () => {
            const container = document.getElementById('fullscreen-container');
            if (container !== null) {
                if (container.requestFullscreen) {
                    container.requestFullscreen().catch(err => {
                        console.error(`Error attempting to enter fullscreen: ${err.message}`);
                    });
                } else if (container.webkitRequestFullscreen) { // Safari
                        container.webkitRequestFullscreen();
                } else if (container.msRequestFullscreen) { // IE/Edge
                        container.msRequestFullscreen();
                }
            }
        }

            document.addEventListener('fullscreen please', () => {
                const fullScreenButton = document.getElementById('btn-fullscreen');
                    fullScreenButton.addEventListener('click', () => {
                    $wire.isModalOpen = false;
                    enterFullScreen();
                });
            });

            const videoPreview = document.getElementById('videoPreview');

            if ($wire.is_use_camera  === false) {
                return;
            }

            try {
                const stream = await navigator.mediaDevices.getUserMedia({ video: true });
                videoPreview.srcObject = stream;
            } catch (error) {
                window.alert('Error starting recording:', error);
            }
    </script>
@endscript
