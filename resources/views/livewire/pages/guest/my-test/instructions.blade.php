<?php

use Livewire\Attributes\On;
use Livewire\Volt\Component;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Layout;
use App\Services\MyTestForGuestService;

new #[Layout('layouts.test-base')] class extends Component {
    #[Locked]
    public string $testId;

    #[Locked]
    public string $test_code;

    #[Locked]
    public string $subtestId;

    public $test;
    private $testServicesForGuest;
    public array $allSubtest;
    public $subtest;
    public $breadcrumbs = [];
    public $is_use_camera = false;
    public $show_confirmation_modal = false;

    public function boot()
    {
        $this->testServicesForGuest = new MyTestForGuestService();
    }

    public function mount($id, $subtestId)
    {
        $this->testId = $id;
        $this->test = $this->testServicesForGuest->getTestDetailById($this->testId);
        $this->test_code = request()->query('test_code');

        $this->subtestId = $subtestId;
        $this->is_use_camera = $this->test->is_use_camera;
        $this->allSubtest = $this->test->subtests;
        $this->subtest = array_find($this->allSubtest, function ($item) use ($subtestId) {
            return $item->id === $subtestId;
        });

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

        $this->dispatch('subtests is done');
    }

    public function readyForTest()
    {
        $this->show_confirmation_modal = true;
    }

    public function notReadyForTest()
    {
        $this->show_confirmation_modal = false;
    }

    public function startTest()
    {
        $this->testServicesForGuest->startActualTest($this->testId);
        $this->redirectRoute(
            'guest/my-test/{id}/subtest/{subtestId}',
            [$this->testId, $this->subtestId, 'test_code' => $this->test_code],
            navigate: true,
        );
    }

    public function moveToTargetedSubtest($subtest_id)
    {
        $this->redirectRoute(
            'guest/my-test/{id}/subtest/{subtestId}/instructions',
            [$this->testId, $subtest_id, 'test_code' => $this->test_code],
            navigate: true,
        );
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute(
            'guest/my-test/{id}/detail',
            [$this->testId, 'test_code' => $this->test_code],
            navigate: true,
        );
    }
}; ?>

<div class="p-10">
    <blockquote class="mb-4 w-full">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">Persiapan Tes</h2>
    </blockquote>

    <section
        class="flex min-h-screen w-full select-none justify-between gap-x-14 gap-y-10 overflow-auto bg-soft-blue-ui"
    >
        <div
            class="fixed left-0 top-0 z-50 flex h-full w-full items-center justify-center bg-black/40"
            wire:show="show_confirmation_modal"
            wire:cloak
        >
            <article
                class="absolute right-1/2 top-1/2 z-50 flex w-full max-w-[400px] -translate-y-1/2 translate-x-1/2 flex-col items-center rounded-2xl bg-white p-10 shadow-card"
            >
                <button class="-mr-[30px] -mt-[30px] ml-auto w-fit p-[11px]" wire:click="notReadyForTest">
                    <x-icon-x class="h-4 w-4" />
                </button>

                <div
                    class="-mt-3 grid h-16 w-16 place-items-center rounded-full border-8 border-[#FEFCE8] bg-soft-yellow text-medium-chocolate"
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
                    <button
                        class="rounded-lg border px-4 py-2 shadow-text-input hover:bg-gray-200"
                        wire:click="notReadyForTest"
                    >
                        Batal
                    </button>

                    <x-buttons.primary-button
                        class="rounded-lg bg-blue-ui px-4 py-2 text-white shadow-text-input hover:bg-slightly-dark-blue-ui"
                        wire:click="startTest"
                    >
                        Ya, Mulai
                    </x-buttons.primary-button>
                </div>
            </article>
        </div>

        <article
            x-data="{ isUseCamera: $wire.entangle('is_use_camera') }"
            class="min-h-[calc(100%-114.5px)] max-w-80 basis-4/12 rounded-[20px] border border-pastel-outline-sky bg-pastel-background-sky p-[30px] pb-20"
        >
            <figure class="mx-auto grid aspect-video place-items-center overflow-clip rounded-[10px] bg-gray-800">
                <video x-show="isUseCamera" id="videoPreview" class="h-full w-full bg-white" autoplay></video>
                <x-icon-camera-off x-show="!isUseCamera" class="h-6 w-6 text-yellow-ui" />
            </figure>

            <dl>
                <dt class="mt-5 text-nowrap text-base font-semibold">Total Waktu</dt>
                <dd class="mt-4 text-base font-normal">{{ $this->test->duration }} Menit</dd>
            </dl>

            <ul class="mt-8">
                @foreach ($this->allSubtest as $subtest)
                    <li class="flex">
                        <hgfroup class="flex flex-col items-center">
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
                        </hgfroup>
                        <blockquote class="mb-3 pl-3">
                            <h6
                                @class([
                                    'mt-1 font-semibold',
                                    'text-badge-blue' => $this->subtestId == $subtest->id,
                                ])
                            >
                                {{ $subtest->name }}
                            </h6>

                            @if ($this->subtestId == $subtest->id && ! isset($this->subtest->informed_question))
                                <p class="mt-1 text-secondary-gray">
                                    {{ $subtest->settings->number_of_questions }} Soal
                                    @if ($this->subtest->settings->is_have_time_limit)
                                        - {{ $subtest->settings->duration }} menit
                                    @endif
                                </p>
                            @endif
                        </blockquote>
                    </li>
                @endforeach
            </ul>
        </article>

        <article class="grow basis-8/12 space-y-8 py-5 text-gray-800">
            @if (isset($this->subtest->informed_question))
                <h4 class="text-nowrap font-semibold">
                    {{ $this->subtest->name }}
                </h4>
                <div class="text-justify">
                    {!! $this->subtest->informed_question !!}
                </div>

                <div class="flex gap-2">
                    <x-buttons.primary-button
                        type="button"
                        class="transition-300 bg-blue-ui px-4 py-2 text-white hover:bg-slightly-dark-blue-ui"
                        wire:click="moveToTargetedSubtest('{{ $this->subtest->options[0]->subtest->id }}')"
                    >
                        Ya
                    </x-buttons.primary-button>
                    <x-buttons.primary-button
                        type="button"
                        class="transition-300 bg-transparent px-4 py-2 shadow-text-input hover:bg-gray-200"
                        wire:click="moveToTargetedSubtest('{{ $this->subtest->options[1]->subtest->id }}')"
                    >
                        Tidak
                    </x-buttons.primary-button>
                </div>
            @endif

            @if (! isset($this->subtest->informed_question))
                @if ($this->subtest->instruction_title !== null && $this->subtest->instruction_description !== null)
                    <h4 class="text-nowrap font-semibold">
                        {{ $this->subtest->instruction_title }}
                    </h4>
                    <div class="mt-8 text-sm">
                        {!! $this->subtest->instruction_description !!}
                    </div>
                @else
                    <p class="text-[15px]">Tidak tersedia instruksi, silahkan langsung mulai Tes</p>
                @endif

                @if (isset($this->subtest->sample_question_choices) && isset($this->subtest->sample_question_attachment) && isset($this->subtest->sample_question_description) && isset($this->subtest->sample_question_literature_title) && isset($this->subtest->sample_question_literature_content))
                    <h5 class="text-nowrap font-semibold">{{ __('Contoh') }}</h5>

                    @if (! str_contains($this->test->name, 'Minat'))
                        <div class="rounded-xl border border-soft-grey bg-white p-5 shadow-md">
                            @if (isset($this->subtest->sample_question_literature_title))
                                <div class="flex flex-col gap-2">
                                    <div class="flex flex-col gap-1">
                                        <span class="font-bold">Judul Bacaan:</span>
                                        <div class="text-sm">
                                            {{ $this->subtest->sample_question_literature_title }}
                                        </div>
                                    </div>
                                    <div class="flex flex-col gap-1">
                                        <span class="font-bold">Konten Bacaan:</span>
                                        <div class="question-desc">
                                            {!! substr($this->subtest->sample_question_literature_content, 0, 810) . '...' !!}
                                        </div>
                                    </div>
                                    <div class="flex flex-col gap-1">
                                        <span class="font-bold">Soal:</span>
                                        <div class="question-desc">
                                            {!! $this->subtest->sample_question_description !!}
                                        </div>
                                    </div>
                                    <div class="flex flex-col gap-2">
                                        @foreach ($this->subtest->sample_question_choices['items'] as $choice)
                                            <div class="flex w-full gap-x-2">
                                                <div
                                                    wire:key="choice-{{ $choice['id'] }}"
                                                    @class([
                                                        'text-sm',
                                                        'font-bold text-dark-green' => $choice['checked'],
                                                    ])
                                                >
                                                    {{ ucfirst($choice['text']) }}
                                                </div>
                                                <div>
                                                    @if ($choice['checked'])
                                                        <p class="rounded-full bg-smooth-green p-1">
                                                            <x-icon-check class="h-3 w-3 text-tertiary-green" />
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if (! isset($this->subtest->sample_question_literature_title))
                                <div class="flex flex-col gap-5">
                                    <div class="flex flex-col gap-2">
                                        <span class="font-bold">Soal:</span>
                                        <div class="question-desc">
                                            {!! $this->subtest->sample_question_description !!}
                                        </div>

                                        <div>
                                            @if (isset($this->subtest->sample_question_attachment))
                                                <img
                                                    src="{{ $this->subtest->sample_question_attachment }}"
                                                    alt="image"
                                                    class="h-24 max-h-24 w-fit rounded-lg object-cover"
                                                />
                                            @endif
                                        </div>
                                    </div>

                                    <div class="flex flex-col gap-1">
                                        <span class="font-bold">Jawaban:</span>

                                        @if (empty($this->subtest->sample_question_choices['items']))
                                            <div class="flex gap-2">
                                                <div class="text-sm font-bold text-dark-green">
                                                    {{ $this->subtest->sample_question_choices['answer'] }}
                                                </div>
                                                <div class="my-auto rounded-full bg-smooth-green p-1">
                                                    <x-icon-check class="h-3 w-3 text-tertiary-green" />
                                                </div>
                                            </div>
                                        @endif

                                        @if (! empty($this->subtest->sample_question_choices['items']))
                                            @if (! empty($this->subtest->sample_question_choices['answer']))
                                                @if ($this->subtest->sample_question_choices['items'][0]['image_url'] !== null)
                                                    <div class="flex gap-x-4">
                                                        @foreach ($this->subtest->sample_question_choices['items'] as $item)
                                                            <div class="flex flex-col gap-y-2">
                                                                <div
                                                                    class="{{ $item['checked'] ? 'border-dark-green bg-smooth-green' : 'border-blue-ui ' }} rounded-lg border p-4"
                                                                >
                                                                    <img
                                                                        src="{{ $item['image_url'] }}"
                                                                        alt="image"
                                                                        class="h-20 w-24 rounded-lg object-cover"
                                                                    />
                                                                </div>

                                                                <div class="m-auto">
                                                                    @if ($item['checked'])
                                                                        <p
                                                                            class="h-fit w-fit rounded-full bg-smooth-green p-1"
                                                                        >
                                                                            <x-icon-check
                                                                                class="h-5 w-5 text-tertiary-green"
                                                                            />
                                                                        </p>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif

                                                @if ($this->subtest->sample_question_choices['items'][0]['image_url'] === null)
                                                    <div class="flex flex-col gap-y-2">
                                                        @foreach ($this->subtest->sample_question_choices['items'] as $item)
                                                            <div class="flex w-full gap-x-2">
                                                                <div
                                                                    wire:key="choice-{{ $item['id'] }}"
                                                                    @class([
                                                                        'text-sm',
                                                                        'font-bold text-dark-green' => $item['checked'],
                                                                    ])
                                                                >
                                                                    {{ ucfirst($item['text']) }}
                                                                </div>
                                                                <div>
                                                                    @if ($item['checked'])
                                                                        <p class="rounded-full bg-smooth-green p-1">
                                                                            <x-icon-check
                                                                                class="h-3 w-3 text-tertiary-green"
                                                                            />
                                                                        </p>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    @if (str_contains($this->test->name, 'Minat'))
                        @if (str_contains($this->subtest->name, 'Ipsative'))
                            <menu class="space-y-5">
                                <h6 class="w-full text-right text-sm">
                                    <span class="inline-block w-1/5 text-center">Disukai</span>
                                    <span class="inline-block w-1/5 text-center">Tidak Disukai</span>
                                </h6>

                                @foreach ($this->subtest->sample_question_choices['items'] as $key => $choice)
                                    <li
                                        class="grid select-none grid-cols-5 divide-x overflow-hidden rounded-xl border text-sm text-gray-800"
                                    >
                                        <p class="col-span-3 px-5 py-2.5">
                                            {{ $choice['text'] }}
                                        </p>

                                        <label
                                            for="__{{ $choice['id'] }}"
                                            class="col-span-1 grid cursor-pointer place-items-center bg-white has-[:disabled]:cursor-not-allowed has-[:checked]:bg-blue-100 has-[:disabled]:opacity-50"
                                        >
                                            <input
                                                id="__{{ $choice['id'] }}"
                                                name="like"
                                                type="radio"
                                                value="{{ $choice['item_code'] }}"
                                                class="cursor-pointer"
                                                {{ $key == 2 ? 'checked' : '' }}
                                            />
                                        </label>
                                        <label
                                            for="{{ $choice['id'] }}__"
                                            class="col-span-1 grid cursor-pointer place-items-center bg-white has-[:disabled]:cursor-not-allowed has-[:checked]:bg-red-100 has-[:disabled]:opacity-50"
                                        >
                                            <input
                                                id="{{ $choice['id'] }}__"
                                                name="dislike"
                                                type="radio"
                                                value="{{ $choice['item_code'] }}"
                                                class="cursor-pointer"
                                                {{ $key == 0 ? 'checked' : '' }}
                                            />
                                        </label>
                                    </li>
                                @endforeach
                            </menu>
                        @endif

                        @if (str_contains($this->subtest->name, 'Normative-Activity'))
                            <div class="flex w-full flex-1 items-center justify-center gap-20">
                                <div>
                                    <div class="mb-2 flex w-full select-none flex-col items-end text-[15px]">
                                        @if (array_search('item_validasi1', array_column($this->subtest->sample_question_choices['items'], 'item_code')) !== false)
                                            <div class="mb-2 flex w-full select-none flex-col items-end text-[15px]">
                                                <div class="flex gap-x-[50px] pb-[13px] font-normal text-[#1F2937]">
                                                    <p class="text-black-ui">
                                                        Khusus pernyataan ini, ikutilah instruksi di bawah ini
                                                    </p>
                                                </div>
                                                <div class="flex w-[420px] max-w-[420px]">
                                                    <div
                                                        class="flex w-[420px] max-w-[420px] gap-x-16 rounded-xl bg-[#0369A1] px-5 py-1 text-white"
                                                    >
                                                        <p>1</p>
                                                        <p>2</p>
                                                        <p>3</p>
                                                        <p>4</p>
                                                        <p>5</p>
                                                        <p>6</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        @if (array_search('item_validasi1', array_column($this->subtest->sample_question_choices['items'], 'item_code')) === false)
                                            <div class="mx-6 flex gap-x-[50px] pb-[13px] font-normal text-black-ui">
                                                <p class="text-center">
                                                    Seberapa
                                                    <b class="text-[#0369A1]">Suka</b>
                                                    <br />
                                                    Anda dengan aktivitas ini
                                                </p>
                                                <p class="text-center">
                                                    Seberapa
                                                    <b class="text-secondary-green">Yakin</b>
                                                    <br />
                                                    Anda dengan aktivitas ini
                                                </p>
                                            </div>
                                            <div class="flex font-[400] text-white">
                                                <div class="flex gap-x-[25px] rounded-l-xl bg-[#0369A1] px-[25px] py-1">
                                                    <p>1</p>
                                                    <p>2</p>
                                                    <p>3</p>
                                                    <p>4</p>
                                                    <p>5</p>
                                                    <p>6</p>
                                                </div>
                                                <div
                                                    class="flex gap-x-[25px] rounded-r-xl bg-secondary-green px-[25px] py-1"
                                                >
                                                    <p>1</p>
                                                    <p>2</p>
                                                    <p>3</p>
                                                    <p>4</p>
                                                    <p>5</p>
                                                    <p>6</p>
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    @foreach ($this->subtest->sample_question_choices['items'] as $key => $choice)
                                        <div class="mb-2 flex overflow-hidden rounded-xl border">
                                            <div
                                                wire:key="choice-{{ $choice['id'] }}"
                                                class="thin-scrollbar flex-1 select-none overflow-x-scroll whitespace-nowrap px-[20px] py-[10px] text-[14px]"
                                            >
                                                {{ $choice['text'] }}
                                            </div>

                                            <div class="flex w-[455px]">
                                                <label
                                                    for="like.{{ $choice['id'] }}"
                                                    class="flex h-full flex-1 items-center gap-x-[19px] border-x bg-[#EDF6FF] px-[16px]"
                                                >
                                                    @for ($index = 0; $index < 6; $index++)
                                                        <input
                                                            type="radio"
                                                            name="like.{{ $choice['id'] }}"
                                                            id="like.{{ $choice['id'] }}.{{ $index }}"
                                                            value="{{ $index + 1 }}"
                                                            class="cursor-pointer"
                                                            {{ $key == 2 && $index == 3 ? 'checked' : '' }}
                                                        />
                                                    @endfor
                                                </label>

                                                <label
                                                    for="confident.{{ $choice['id'] }}"
                                                    class="flex h-full flex-1 items-center gap-x-[19px] bg-[#E9FFF1] px-[16px]"
                                                >
                                                    @for ($index = 0; $index < 6; $index++)
                                                        <input
                                                            type="radio"
                                                            name="confident.{{ $choice['id'] }}"
                                                            id="confident.{{ $choice['id'] }}.{{ $index }}"
                                                            value="{{ $index + 1 }}"
                                                            {{ $key == 0 && $index === 1 ? 'checked' : '' }}
                                                            class="cursor-pointer accent-secondary-green checked:bg-secondary-green active:bg-secondary-green"
                                                        />
                                                    @endfor
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if (str_contains($this->subtest->name, 'Normative-Occupation'))
                            <div>
                                <div class="mb-2 flex w-full select-none flex-col items-end text-[15px]">
                                    <div class="flex gap-x-[50px] pb-[13px] font-normal text-[#1F2937]">
                                        <p>
                                            Seberapa
                                            <b class="text-[#0369A1]">Suka</b>
                                            Anda dengan aktivitas ini
                                        </p>
                                    </div>
                                    <div class="flex w-[420px] max-w-[420px]">
                                        <div
                                            class="flex w-[420px] max-w-[420px] gap-x-16 rounded-xl bg-[#0369A1] px-5 py-1 text-white"
                                        >
                                            <p>1</p>
                                            <p>2</p>
                                            <p>3</p>
                                            <p>4</p>
                                            <p>5</p>
                                            <p>6</p>
                                        </div>
                                    </div>
                                </div>

                                @foreach ($this->subtest->sample_question_choices['items'] as $key => $choice)
                                    <div class="mb-2 flex overflow-hidden rounded-xl border">
                                        <div
                                            wire:key="choice-{{ $choice['id'] }}"
                                            class="thin-scrollbar flex-1 select-none overflow-x-scroll whitespace-nowrap px-[20px] py-[10px] text-[14px]"
                                        >
                                            {{ $choice['text'] }}
                                        </div>
                                        <div class="flex w-[420px]">
                                            <label
                                                for="like.{{ $choice['id'] }}"
                                                class="flex h-full flex-1 items-center gap-x-14 border-x bg-[#EDF6FF] px-4"
                                            >
                                                @for ($index = 0; $index < 6; $index++)
                                                    <input
                                                        type="radio"
                                                        name="like.{{ $choice['id'] }}"
                                                        id="like.{{ $choice['id'] }}.{{ $index }}"
                                                        value="{{ $index + 1 }}"
                                                        {{ $key == 2 && $index == 3 ? 'checked' : '' }}
                                                        class="cursor-pointer"
                                                    />
                                                @endfor
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    @endif
                @endif

                <x-buttons.primary-button
                    type="button"
                    class="select-none bg-blue-ui px-4 py-2 text-white hover:bg-slightly-dark-blue-ui disabled:bg-gray-200 disabled:text-gray-400"
                    wire:click="readyForTest"
                >
                    Mulai Test
                </x-buttons.primary-button>
            @endif
        </article>
    </section>
</div>

@script
    <script>
        setIntellectualPropertyProtection();

        if (localStorage.getItem('remainingTime') !== undefined) {
            remainingTimeAfterRefresh = JSON.parse(localStorage.getItem('remainingTime'));
            if (remainingTimeAfterRefresh !== null) {
                localStorage.removeItem('remainingTime');
            }
        }

        if ($wire.$get('is_use_camera') === false) {
            return;
        }
        streamNoClick();
        preventBackButton();
    </script>
@endscript
