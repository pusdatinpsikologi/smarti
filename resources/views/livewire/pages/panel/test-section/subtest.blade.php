<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Services\MyTestServices;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Session;

new #[Layout('layouts.test')] class extends Component {
    #[Locked]
    public string $testId;

    #[Locked]
    public string $subtestId;

    #[Locked]
    public int $subtestOrder;

    public $subtest;
    public $isModalOpen;

    private $testServices;
    public string $subtestName;
    public $testName;
    public $subtestMeasuringInstrument;
    public $is_use_camera = false;
    public $subtest_duration = 0;

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount($id, $subtestId)
    {
        $this->isModalOpen = false;
        $this->testId = $id;
        $this->subtestId = $subtestId;

        $this->dispatch('fullscreen please', $this->openModal());
        $this->test = $this->testServices->getTestById($this->testId);
        $this->testName = $this->test->name;
        $this->is_stream_ended = false;
        $this->checkCameraSettings();

        $this->subtest = array_values(
            array_filter($this->test->subtests, function ($item) use ($subtestId) {
                return $item->id === $subtestId;
            }),
        )[0];

        $this->subtestOrder = $this->subtest->order;
        $this->subtestName = $this->subtest->name;
        $this->subtest_duration = $this->subtest->settings->duration * 60; // minute to second
        $this->subtestMeasuringInstrument = $this->subtest->measuring_instrument;
    }

    public function checkCameraSettings()
    {
        if (Session::has('is_camera_active')) {
            $this->is_use_camera = Session::get('is_camera_active');
        }
    }

    public function openModal()
    {
        $this->isModalOpen = true;
    }
}; ?>

<div class="relative flex h-screen max-h-screen flex-col bg-soft-blue-ui" id="fullscreen-container">
    {{-- <input type="text" autofocus /> --}}
    <!-- <div
        id="danger-overlayer"
        class="fixed right-0 top-0 z-50 hidden h-full w-full bg-red-500 opacity-75"
    ></div> -->
    {{-- header --}}
    <div class="fixed top-0 z-0 w-full border-b border-neutral-200 bg-white px-[42px] py-[20px]">
        <p class="text-sm font-semibold">{{ __($this->testName) }}</p>
        <h2 class="max-w-lg truncate font-quicksand text-3xl font-bold">
            {{ $subtestName }}
        </h2>
    </div>
    <div class="flex h-screen max-h-screen flex-1">
        <div class="fixed left-1/2 top-0 -translate-x-1/2 pt-2 text-center">
            <figure class="grid aspect-video w-60 transform place-items-center overflow-hidden rounded-lg bg-gray-200">
                <video id="videoPreview" class="h-full w-full" autoplay></video>
            </figure>
            <div class="relative mt-5">
                <div
                    id="clock"
                    class="absolute left-1/2 flex w-fit -translate-x-1/2 transform items-center justify-center space-x-px rounded-lg border border-gray-200 bg-white px-1.5 py-1.5 text-center text-[12px] text-gray-800 shadow-sm"
                >
                    <x-icon-timer class="h-4 w-4" />
                    <span id="timer" class="px-1 text-sm font-bold empty:px-0">00:00</span>
                    <input type="hidden" value="{{ $this->subtest_duration }}" />
                </div>
                @if (! str_contains($this->testName, 'Minat') && ! str_contains($this->subtestName, 'Working'))
                    <div class="absolute left-1/2 -z-10 h-screen border"></div>
                @endif
            </div>
        </div>

        <div x-data="{ isModalOpen: $wire.entangle('isModalOpen') }">
            <div
                x-show="isModalOpen"
                class="absolute bottom-0 left-0 right-0 top-0 z-40 flex h-screen w-full items-center justify-center bg-black/30 backdrop-blur-md"
            >
                <div
                    class="rouded-xl flex flex-col items-center justify-center gap-5 rounded-xl bg-white px-[50px] py-10"
                    onclick="event.stopPropagation()"
                >
                    <p class="font-quicksand text-lg font-bold">
                        {{ __('Silahkan gunakan fullscreen untuk memulai tes') }}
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

        @switch($subtestMeasuringInstrument)
            @case('Reading Comprehension')
                <livewire:components.reading-comprehension-questions
                    :test-id="$this->testId"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                    :subtest-order="$this->subtestOrder"
                />

                @break
            @case('Working Memory')
                <livewire:components.working-memory-questions
                    :test-id="$this->testId"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                    :subtest-order="$this->subtestOrder"
                />

                @break
            @case('Quantitative')
                <livewire:components.quantitative-questions
                    :test-id="$this->testId"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                    :subtest-order="$this->subtestOrder"
                />

                @break
            @case('Perceptual Speed')
                <livewire:components.perceptual-speed-questions
                    :test-id="$this->testId"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                    :subtest-order="$this->subtestOrder"
                />

                @break
            @case('Induction')
                <livewire:components.induction-questions
                    :test-id="$this->testId"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                    :subtest-order="$this->subtestOrder"
                />

                @break
            @case('Visualization')
                <livewire:components.visualization-questions
                    :test-id="$this->testId"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                    :subtest-order="$this->subtestOrder"
                />

                @break
            @case('Most-Like Ipsative-Activity preferences')
                <livewire:components.ipsative-questions
                    :test-id="$this->testId"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                />

                @break
            @case('Most-Like Ipsative-Occupation preferences')
                <livewire:components.ipsative-questions
                    :test-id="$this->testId"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                />

                @break
            @case('Likert Scale Normative-Activity Preferences & Perceived Competence')
                <livewire:components.normative-questions
                    :test-id="$this->testId"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                />

                @break
            @case('Likert Scale Normative-Occupation Preferences')
                <livewire:components.normative-occupation-questions
                    :test-id="$this->testId"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                />

                @break
            @default
                <livewire:components.reading-comprehension-questions
                    :test-id="$this->testId"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                />
        @endswitch
    </div>
</div>

@script
    <script>
        const enterFullScreen = () => {
            const container = document.getElementById('fullscreen-container');
            if (container !== null) {
                if (container.requestFullscreen) {
                    container.requestFullscreen().catch(err => {
                        console.error(`Error attempting to enter fullscreen: ${err.message}`);
                    });
                } else if (container.webkitRequestFullscreen) {
                    container.webkitRequestFullscreen();
                } else if (container.msRequestFullscreen) {
                    container.msRequestFullscreen();
                }
            }
            }

            document.addEventListener('fullscreen please', () => {
                const fullScreenButton = document.getElementById('btn-fullscreen');
                fullScreenButton.addEventListener('click', () => {
                    $wire.isModalOpen = false;
                    $wire.dispatch('fullscreen started');
                    enterFullScreen();
                });
            });

            const HOUR = 3600;
            const MINUTE = 60;
            const SECOND = 1;
            const EXAMINATION_TIME = Number(document.querySelector('#timer+input[type="hidden"]').value);
            const Second = (initial) => initial * 1000;

            let remainingTime = EXAMINATION_TIME;

            const clock = document.getElementById('clock');
            const timer = document.getElementById('timer');
            //const overlayer = document.getElementById('danger-overlayer');

            const showTimer = (time, type) => {
                const _timer = (x, y) => new Date(Second(time)).toISOString().substr(x, y);
                return time < HOUR ? _timer(14, 5) : _timer(11, 8);
            };

            const stopTimer = (timerInterval) => {
                if (remainingTime <= 0) {
                    clearInterval(timerInterval);
                //    $wire.dispatch('times up');
                }
            };

            const timeLeftDisplay = (currentTime) => {
                timer.innerText = showTimer(currentTime);
            };

            // ? SILAHKAN AKTIFKAN FITUR PEWAKTU MUNDUR BILA DIPERLUKAN
            const timerDisplayInterval = setInterval(() => {
                remainingTime--;
                timeLeftDisplay(remainingTime);
                stopTimer(timerDisplayInterval);
            }, Second(1));

            // * ADVANCED - PEWAKTU MUNDUR PERLU DIAKTIFKAN TERLEBIH DAHULU
            // ? SILAHKAN AKTIFKAN FITUR PACU ADRENALIN BILA DIPERLUKAN
            /*
            const displayOverlayer = (currentTime, lastTime) => {
                if (!timerDisplayInterval) return false;
                currentTime <= lastTime && overlayer.classList.toggle('hidden');
                currentTime <= lastTime && clock.classList.toggle('text-red-500');
            };
            const theLastOneMinuteInterval = setInterval(
                () => {
                    displayOverlayer(remainingTime, MINUTE);
                    stopTimer(theLastOneMinuteInterval);
                },
                Second(1 * SECOND),
            );
            const theLastTenSecondInterval = setInterval(
                () => {
                    displayOverlayer(remainingTime, 10 * SECOND);
                    stopTimer(theLastTenSecondInterval);
                },
                Second((1 / 10) * SECOND),
            );
            */

            if ($wire.is_use_camera === false) {
                return;
            }

            const videoPreview = document.getElementById('videoPreview');
            try {
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: true
                });
                videoPreview.srcObject = stream;

                Livewire.on('stream ended', () => {
                    stream.getTracks().forEach((track) => track.stop());
                    $wire.dispatch('stream already ended');
                });
            } catch (error) {
                window.alert('Error starting recording:', error);
            }
    </script>
@endscript
