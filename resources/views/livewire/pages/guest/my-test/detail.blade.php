<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Illuminate\Http\Request;
use App\Services\DateService;
use App\Services\MyTestForGuestService;

new #[Layout('layouts.test-base')] class extends Component {
    private $testServicesForGuest;
    private $dateService;

    #[Locked]
    public string $test_id;

    #[Locked]
    public string $test_code;

    public $test;
    public array $listOfSubtest;

    public function boot()
    {
        $this->testServicesForGuest = new MyTestForGuestService();
        $this->dateService = new DateService();
    }

    public function mount($id)
    {
        $this->test_id = $id;
        $this->test = $this->testServicesForGuest->getTestDetailById($this->test_id);
        $this->test_code = request()->query('test_code');
        $this->listOfSubtest = $this->test->subtests;
    }

    public function next()
    {
        $this->redirectRoute(
            'guest/my-test/{id}/preparation',
            [$this->test_id, 'test_code' => $this->test_code],
            navigate: true,
        );
    }
}; ?>

<section class="grid grid-cols-12 gap-10 p-5">
    <blockquote class="col-span-12">
        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">
            {{ $test->name }}
        </h2>
    </blockquote>

    <article class="col-span-4">
        <figure class="overflow-clip rounded-xl">
            <picture>
                <source media="(width >= 0px)" srcset="{{ $this->test->thumbnail }}" />
                <img
                    src="{{ $this->test->thumbnail }}"
                    alt="Thumbnail - {{ $this->test->name }}"
                    class="h-full w-full object-cover"
                />
            </picture>
        </figure>

        <dl class="flex flex-col gap-y-4 p-5">
            <dt class="font-semibold">Subtest</dt>

            <ul class="flex flex-col">
                @foreach ($this->listOfSubtest as $item)
                    <li class="!my-0 inline-flex items-center gap-x-2 text-wrap border-b px-4 py-2 text-sm">
                        <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                        {{ $item->name }}
                    </li>
                @endforeach
            </ul>

            <dt class="font-semibold">Total Waktu</dt>

            <dd>± {{ $this->test->duration }} menit</dd>
        </dl>
    </article>

    <article class="col-span-8 space-y-7">
        <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
            {{ __('Detail Tes') }}
            <hr class="w-full" />
        </h4>
        <p>
            {{ $this->test->description }}
        </p>
        <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
            {{ __('Jadwal Tes') }}
            <hr class="w-full" />
        </h4>
        <blockquote class="inline-flex gap-x-5">
            <p class="inline-flex items-center">
                <x-icon-calendar-check class="h-4 w-4" />
                <span class="ml-2">{{ $this->dateService->getFormattedDates($this->test->start_time) }}</span>
            </p>
            <p class="inline-flex items-center">
                <x-icon-clock-5 class="h-4 w-4" />
                <span class="ml-2">
                    {{ $this->dateService->getFormattedTimes($this->test->start_time, $this->test->end_time) }}
                </span>
            </p>
            <x-badge
                name="Shift {{$this->test->shift}}"
                class="border-badge-outline-blue px-2 py-1 text-sm text-badge-blue"
            />
        </blockquote>

        <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
            {{ __('Teknis Pelaksanaan') }}
            <hr class="w-full" />
        </h4>

        <x-technical-implementation />

        <x-buttons.primary-button
            wire:click="next"
            class="h-[46px] bg-blue-ui px-4 py-2 text-white hover:bg-slightly-dark-blue-ui"
        >
            Lanjut
        </x-buttons.primary-button>
    </article>

    <livewire:components.chat-drawer-participant :participant_id="$this->test->participant_id" />
</section>

@script
    <script>
        if (localStorage.getItem('remainingTime') !== undefined) {
            remainingTimeAfterRefresh = JSON.parse(localStorage.getItem('remainingTime'));
            if (remainingTimeAfterRefresh !== null && $wire.get('test_id') === remainingTimeAfterRefresh.testId) {
                localStorage.removeItem('remainingTime');
            }
        }
    </script>
@endscript
