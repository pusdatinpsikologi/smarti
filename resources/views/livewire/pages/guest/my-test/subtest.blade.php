<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Locked;
use Illuminate\Http\Request;

use App\Services\MyTestForGuestService;

new #[Layout('layouts.guest')] class extends Component {
    private $testServicesForGuest;

    #[Locked]
    public string $test_id;

    #[Locked]
    public string $subtestId;

    #[Locked]
    public int $subtestOrder;

    #[Locked]
    public string $test_code;

    public string $subtestName;

    public $test;
    public $subtest;
    public $totalSubtest;

    public $testName;
    public $subtestMeasuringInstrument;
    public $is_use_camera = false;
    public $subtest_duration = 0;
    public $is_show_test_result = false;

    public function boot()
    {
        $this->testServicesForGuest = new MyTestForGuestService();
    }

    public function mount($id, $subtestId)
    {
        $this->test_id = $id;
        $this->subtestId = $subtestId;

        $this->test = $this->testServicesForGuest->getTestById($this->test_id);
        $this->testName = $this->test->name;
        $this->is_show_test_result = $this->test->is_show_test_result;

        $this->is_use_camera = $this->test->is_use_camera;
        $this->subtest = array_find($this->test->subtests, function ($item) use ($subtestId) {
            return $item->id === $subtestId;
        });

        $this->subtestOrder = $this->subtest->order;
        $this->subtestName = $this->subtest->name;
        $this->totalSubtest = count($this->test->subtests);
        $this->subtest_duration = $this->subtest->settings->duration * 60; // minute to second
        $this->subtestMeasuringInstrument = $this->subtest->measuring_instrument;
    }

    #[On('go to test results')]
    public function goToTestResults()
    {
        $this->redirectRoute('my-test/{id}/results', [$this->test_id], navigate: true);
    }

    #[On('stream already ended because of interruption')]
    public function turnOffCameraBecauseOfInterruption()
    {
        $this->dispatch(
            'show-toast-error',
            title: __('Interupsi'),
            description: __('Tes selesai otomatis, anda terindikasi melakukan kecurangan'),
        );
        $this->dispatch('stream ended because interruption');
    }
}; ?>

<div class="relative flex h-screen max-h-screen flex-col bg-soft-blue-ui" id="fullscreen-container">
    <x-toast-error />

    <div id="danger-overlayer" class="fixed right-0 top-0 z-50 hidden h-full w-full bg-red-500 opacity-75"></div>

    <div class="fixed top-0 z-0 w-full border-b border-neutral-200 bg-white px-[42px] py-[20px]">
        <p class="text-sm font-semibold">{{ __($this->testName) }}</p>
        <h2 class="max-w-lg truncate font-quicksand text-3xl font-bold">
            {{ $this->subtestName }}
        </h2>
    </div>
    <div class="flex h-screen max-h-screen flex-1" x-data="{ isUseCamera: $wire.entangle('is_use_camera') }">
        <div class="fixed left-1/2 top-0 -translate-x-1/2 pt-2 text-center">
            <figure class="grid aspect-video w-60 transform place-items-center overflow-hidden rounded-lg bg-gray-800">
                <video x-show="isUseCamera" id="videoPreview" class="h-full w-full" autoplay></video>
                <x-icon-camera-off x-show="!isUseCamera" class="h-6 w-6 text-yellow-ui" />
            </figure>
            <div class="relative mt-2">
                <div
                    class="{{ $this->subtest->settings->is_have_time_limit ? 'block' : 'hidden' }} absolute left-1/2 flex w-fit -translate-x-1/2 transform items-center justify-center space-x-px rounded-lg border border-gray-200 bg-yellow-ui p-2 text-center text-[12px] text-gray-800 shadow-sm"
                >
                    <x-icon-timer class="h-5 w-5" />
                    <span id="timer" class="px-1 text-lg font-semibold empty:px-0">00:00</span>
                    <input type="hidden" value="{{ $this->subtest_duration }}" />
                </div>
                @if (str_contains($this->test->category_name, 'IQ') && ! str_contains($this->subtestName, 'Working'))
                    <div class="absolute left-1/2 -z-10 h-screen border"></div>
                @endif
            </div>
        </div>

        @switch($subtestMeasuringInstrument)
            @case('Reading Comprehension')
                <livewire:components.reading-comprehension-questions-guest
                    :test-id="$this->test_id"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                    :subtest-order="$this->subtestOrder"
                    :total-subtest="$this->totalSubtest"
                    :is_show_test_result="$this->is_show_test_result"
                />

                @break
            @case('Working Memory')
                <livewire:components.working-memory-questions-guest
                    :test-id="$this->test_id"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                    :subtest-order="$this->subtestOrder"
                    :total-subtest="$this->totalSubtest"
                    :is_show_test_result="$this->is_show_test_result"
                />

                @break
            @case('Quantitative')
                <livewire:components.quantitative-questions-guest
                    :test-id="$this->test_id"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                    :subtest-order="$this->subtestOrder"
                    :total-subtest="$this->totalSubtest"
                    :is_show_test_result="$this->is_show_test_result"
                />

                @break
            @case('Perceptual Speed')
                <livewire:components.perceptual-speed-questions-guest
                    :test-id="$this->test_id"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                    :subtest-order="$this->subtestOrder"
                    :total-subtest="$this->totalSubtest"
                    :is_show_test_result="$this->is_show_test_result"
                />

                @break
            @case('Induction')
                <livewire:components.induction-questions-guest
                    :test-id="$this->test_id"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                    :subtest-order="$this->subtestOrder"
                    :total-subtest="$this->totalSubtest"
                    :is_show_test_result="$this->is_show_test_result"
                />

                @break
            @case('Visualization')
                <livewire:components.visualization-questions-guest
                    :test-id="$this->test_id"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                    :subtest-order="$this->subtestOrder"
                    :total-subtest="$this->totalSubtest"
                    :is_show_test_result="$this->is_show_test_result"
                />

                @break
            @case('Most-Like Ipsative-Activity preferences')
                <livewire:components.ipsative-questions-guest
                    :test-id="$this->test_id"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                />

                @break
            @case('Most-Like Ipsative-Occupation preferences')
                <livewire:components.ipsative-questions-guest
                    :test-id="$this->test_id"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                />

                @break
            @case('Likert Scale Normative-Activity Preferences & Perceived Competence')
                <livewire:components.normative-questions-guest
                    :test-id="$this->test_id"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                />

                @break
            @case('Likert Scale Normative-Occupation Preferences')
                <livewire:components.normative-occupation-questions-guest
                    :test-id="$this->test_id"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                    :is_show_test_result="$this->is_show_test_result"
                />

                @break
            @default
                <livewire:components.dynamic-questions
                    :test-id="$this->test_id"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                    :subtest-order="$this->subtestOrder"
                    :total-subtest="$this->totalSubtest"
                    :is_show_test_result="$this->is_show_test_result"
                    :is_guest="true"
                />
        @endswitch
    </div>
</div>

@script
    <script>
        setIntellectualPropertyProtection(); // no copy paste

        const timer = document.getElementById('timer');
        let remainingTime = Number(document.querySelector('#timer+input[type="hidden"]')?.value);
        let remainingTimeAfterRefresh;
        const testId = $wire.get('testId');
        const subtestId = $wire.get('subtestId');
        let remainingTimeMetadata;

        const Second = (initial) => initial * 1000;

        const showTimer = (time, type) => {
            const _timer = (x, y) => new Date(Second(time)).toISOString().substr(x, y);
            return time < 3600 ? _timer(14, 5) : _timer(11, 8);
        };

        const stopTimer = (timerInterval) => {
            if (remainingTime === 0) {
                clearInterval(timerInterval);
                Livewire.dispatch('times up');
            }
        };

        const timeLeftDisplay = (currentTime) => {
            timer.innerText = showTimer(currentTime);
        };

        const timerDisplayInterval = setInterval(() => {
            remainingTime--;
            remainingTimeMetadata = { testId, subtestId, remainingTime };
            timeLeftDisplay(remainingTime);
            stopTimer(timerDisplayInterval);
        }, Second(1));

        // if user close the tab, and back again to the page
        document.addEventListener('livewire:navigated', () => {
            if (localStorage.getItem('remainingTime') !== undefined) {
                remainingTimeAfterRefresh = JSON.parse(localStorage.getItem('remainingTime'));
                if (
                    remainingTimeAfterRefresh !== null &&
                    remainingTimeAfterRefresh.testId === testId &&
                    remainingTimeAfterRefresh.subtestId === subtestId
                ) {
                    remainingTime = remainingTimeAfterRefresh.remainingTime;
                }
            }
        });

        // if user still stay on page, but the browser is refreshed.
        document.addEventListener('livewire:initialized', () => {
            if (localStorage.getItem('remainingTime') !== undefined) {
                remainingTimeAfterRefresh = JSON.parse(localStorage.getItem('remainingTime'));
                if (
                    remainingTimeAfterRefresh !== null &&
                    remainingTimeAfterRefresh.testId === testId &&
                    remainingTimeAfterRefresh.subtestId === subtestId
                ) {
                    remainingTime = remainingTimeAfterRefresh.remainingTime;
                }
            }
        });

        // close tab or refresh accidentally
        window.addEventListener('beforeunload', function (event) {
            localStorage.setItem('remainingTime', JSON.stringify(remainingTimeMetadata));
            event.preventDefault();
        });

        Livewire.on('subtests is done', () => {
            clearInterval(timerDisplayInterval);
            if (localStorage.getItem('remainingTime') !== null) {
                localStorage.removeItem('remainingTime');
            }
        });

        if ($wire.$get('is_use_camera') === false) {
            return;
        }

        streamNoClick();
        preventBackButton();
    </script>
@endscript
