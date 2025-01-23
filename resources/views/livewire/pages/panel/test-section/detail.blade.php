<?php

use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Services\DateService;
use App\Services\MyTestServices;

new #[Layout('layouts.app')] class extends Component {
    #[Locked]
    public string $testId;

    private $testServices;
    private $dateService;

    public $test;
    public array $listOfSubtest;
    public array $breadcrumbs = [];

    public function boot()
    {
        $this->testServices = new MyTestServices();
        $this->dateService = new DateService();
    }

    public function mount($id)
    {
        $this->testId = $id;
        $this->test = $this->testServices->getTestDetailById($this->testId);

        $this->breadcrumbs = [
            (object) [
                'name' => 'Tes Anda',
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Detil',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
    }

    public function next()
    {
        $this->redirectRoute('my-test/{id}/preparation', $this->testId, navigate: true);
    }

    public function goToTestResultPage()
    {
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        if ($this->test->status === 'done') {
            $this->redirectRoute('my-test', ['t' => 'done'], navigate: true);
        } else {
            $this->redirectIntended('/my-test', navigate: true);
        }
    }
}; ?>

<section class="grid grid-cols-12 gap-10 p-5">
    <blockquote class="col-span-12">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">
            {{ $test->name }}
        </h2>
    </blockquote>

    <article class="col-span-4">
        <figure class="overflow-clip rounded-xl">
            <picture>
                <source media="(width >= 0px)" srcset="/private/thumbnails/IQ-test.jpg/" />
                <img src="{{ $test->thumbnail }}" alt="Thumbnail - {{ $test->name }}" />
            </picture>
        </figure>

        <dl class="flex flex-col gap-y-4 p-5">
            <dt class="font-semibold">Subtest</dt>

            <ul class="flex flex-col">
                @foreach ($this->test->subtests as $subtest)
                    <li class="!my-0 inline-flex items-center gap-x-2 text-wrap border-b px-4 py-2">
                        <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                        {{ $subtest->name }}
                    </li>
                @endforeach
            </ul>

            <div>
                <dt class="font-semibold">Total Waktu</dt>

                <dd>{{ $test->duration }} Menit</dd>
            </div>
        </dl>
    </article>

    <article class="col-span-8 space-y-7">
        <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
            Detil Tes
            <hr class="w-full" />
        </h4>
        <p>
            {{ $test->description }}
        </p>
        <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
            Jadwal Tes
            <hr class="w-full" />
        </h4>
        <blockquote class="inline-flex gap-x-5">
            <p class="inline-flex items-center">
                <x-icon-calendar-check class="h-4 w-4" />
                <span class="ml-2">{{ $this->dateService->getFormattedDates($test->start_time) }}</span>
            </p>
            <p class="inline-flex items-center">
                <x-icon-clock-5 class="h-4 w-4" />
                <span class="ml-2">
                    {{ $this->dateService->getFormattedTimes($test->start_time, $test->end_time) }}
                </span>
            </p>
            <x-badge name="Shift {{$test->shift}}" class="border-badge-outline-blue px-2 py-1 text-sm" />

            @if ($this->test->status === 'done')
                <x-badge
                    name="{{__('Tes sudah dilakukan')}}"
                    class="border-none bg-smooth-green py-1 pl-2 pr-3 text-sm text-tertiary-green"
                    isUseIcon
                >
                    <x-icon-test-checklist class="m-auto" />
                </x-badge>
            @endif
        </blockquote>
        <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
            Petunjuk Umum
            <hr class="w-full" />
        </h4>

        <x-technical-implementation class="text-justify" />

        @if ($this->test->status !== 'done')
            <div>
                <span class="text-secondary-gray">Selamat Mengerjakan!</span>
            </div>
        @endif

        <x-buttons.primary-button
            wire:click="{{$this->test->status === 'done' ? 'goToTestResultPage' : 'next'}}"
            class="h-[46px] bg-blue-ui px-4 py-2 text-white hover:bg-slightly-dark-blue-ui"
        >
            {{ $this->test->status === 'done' ? __('Lihat Laporan') : __('Lanjut') }}
        </x-buttons.primary-button>
    </article>
</section>
