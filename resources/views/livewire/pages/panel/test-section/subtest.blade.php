<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Services\MyTestServices;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;

new #[Layout('layouts.test')] class extends Component {
    #[Locked]
    public string $testId;

    #[Locked]
    public string $subtestId;

    #[Locked]
    public int $subtestOrder;

    public $test;
    public $subtest;
    public $totalSubtest;

    private $testServices;
    public string $subtestName;
    public $testName;
    public $subtestMeasuringInstrument;
    public $is_use_camera = false;
    public $subtest_duration = 0;
    public $is_show_test_result = false;

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount($id, $subtestId)
    {
        $this->testId = $id;
        $this->subtestId = $subtestId;

        $this->test = $this->testServices->getTestById($this->testId);
        $this->testName = $this->test->name;
        $this->is_show_test_result = $this->test->is_show_test_result;
        $this->is_stream_ended = false;
        $this->is_use_camera = $this->test->is_use_camera;
        $this->subtest = array_values(
            array_filter($this->test->subtests, function ($item) use ($subtestId) {
                return $item->id === $subtestId;
            }),
        )[0];

        $this->subtestOrder = $this->subtest->order;
        $this->subtestName = $this->subtest->name;
        $this->totalSubtest = count($this->test->subtests);
        $this->subtest_duration = $this->subtest->settings->duration * 60; // minute to second
        $this->subtestMeasuringInstrument = $this->subtest->measuring_instrument;
    }

    #[On('go to test results')]
    public function goToTestResults()
    {
        $this->redirectRoute('my-test/{id}/results', [$this->testId], navigate: true);
    }

    #[On('stream already ended because of interruption')]
    public function turnOffCameraBecauseOfInterruption()
    {
        $this->dispatch(
            'show-toast-error',
            title: 'Interupsi',
            description: 'Tes selesai otomatis, anda terindikasi melakukan kecurangan',
        );
        $this->dispatch('stream ended because interruption');
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('my-test', ['t' => 'done'], navigate: true);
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
                    id="clock"
                    class="absolute left-1/2 flex w-fit -translate-x-1/2 transform items-center justify-center space-x-px rounded-lg border border-gray-200 bg-yellow-ui p-2 text-center text-[12px] text-gray-800 shadow-sm"
                >
                    <x-icon-timer class="h-5 w-5" />
                    <span id="timer" class="px-1 text-lg font-semibold empty:px-0">00:00</span>
                    <input type="hidden" value="{{ $this->subtest_duration }}" />
                </div>
                @if (! str_contains($this->test->category_name, 'Minat') && ! str_contains($this->subtestName, 'Working'))
                    <div class="absolute left-1/2 -z-10 h-screen border"></div>
                @endif
            </div>
        </div>

        @switch($this->subtestMeasuringInstrument)
            @case('Reading Comprehension')
                <livewire:components.reading-comprehension-questions
                    :test-id="$this->testId"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                    :subtest-order="$this->subtestOrder"
                    :total-subtest="$this->totalSubtest"
                    :is_show_test_result="$this->is_show_test_result"
                />

                @break
            @case('Working Memory')
                <livewire:components.working-memory-questions
                    :test-id="$this->testId"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                    :subtest-order="$this->subtestOrder"
                    :total-subtest="$this->totalSubtest"
                    :is_show_test_result="$this->is_show_test_result"
                />

                @break
            @case('Quantitative')
                <livewire:components.quantitative-questions
                    :test-id="$this->testId"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                    :subtest-order="$this->subtestOrder"
                    :total-subtest="$this->totalSubtest"
                    :is_show_test_result="$this->is_show_test_result"
                />

                @break
            @case('Perceptual Speed')
                <livewire:components.perceptual-speed-questions
                    :test-id="$this->testId"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                    :subtest-order="$this->subtestOrder"
                    :total-subtest="$this->totalSubtest"
                    :is_show_test_result="$this->is_show_test_result"
                />

                @break
            @case('Induction')
                <livewire:components.induction-questions
                    :test-id="$this->testId"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                    :subtest-order="$this->subtestOrder"
                    :total-subtest="$this->totalSubtest"
                    :is_show_test_result="$this->is_show_test_result"
                />

                @break
            @case('Visualization')
                <livewire:components.visualization-questions
                    :test-id="$this->testId"
                    :subtest-id="$this->subtestId"
                    :subtest="$this->subtest"
                    :subtest-order="$this->subtestOrder"
                    :total-subtest="$this->totalSubtest"
                    :is_show_test_result="$this->is_show_test_result"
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
                    :is_show_test_result="$this->is_show_test_result"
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
        Livewire.hook('component.init', ({ component, cleanup }) => {
            document.addEventListener('contextmenu', function (event) {
                event.preventDefault();
            });

            document.addEventListener('keydown', function (event) {
                if (
                    event.key === 'F12' ||
                    (event.ctrlKey &&
                        event.shiftKey &&
                        (event.key === 'I' || event.key === 'J' || event.key === 'C')) ||
                    (event.ctrlKey && event.key === 'U')
                ) {
                    event.preventDefault();
                }
            });
        });

        const HOUR = 3600;
        const MINUTE = 60;
        const SECOND = 1;
        const EXAMINATION_TIME = Number(document.querySelector('#timer+input[type="hidden"]')?.value);
        const Second = (initial) => initial * 1000;

        let remainingTime = EXAMINATION_TIME;

        const clock = document.getElementById('clock');
        const timer = document.getElementById('timer');

        const showTimer = (time, type) => {
            const _timer = (x, y) => new Date(Second(time)).toISOString().substr(x, y);
            return time < HOUR ? _timer(14, 5) : _timer(11, 8);
        };

        const stopTimer = (timerInterval) => {
            if (remainingTime <= 0) {
                clearInterval(timerInterval);
                $wire.dispatch('times up');
            }
        };

        const timeLeftDisplay = (currentTime) => {
            timer.innerText = showTimer(currentTime);
        };

        const timerDisplayInterval = setInterval(() => {
            remainingTime--;
            timeLeftDisplay(remainingTime);
            stopTimer(timerDisplayInterval);
        }, Second(1));

        history.pushState(null, null, location.href);
        window.onpopstate = function () {
            history.pushState(null, null, location.href);
            alert('Back button is disabled on this page.');
            window.location.href = '/my-test';
        };

        let stream = null;
        const videoPreview = document.getElementById('videoPreview');

        if ($wire.$get('is_use_camera') === false) {
            return;
        }

        let hasDetectedFace = false;
        let blinkInterval = null;
        let stopDetection = false;
        let blinkCount = 0;

        async function detectFaces() {
            if (stopDetection) {
                if (blinkInterval) {
                    clearInterval(blinkInterval);
                    blinkInterval = null;
                }
                return;
            }

            const detections = await faceapi.detectAllFaces(videoPreview, new faceapi.TinyFaceDetectorOptions());
            const dangerOverlay = document.getElementById('danger-overlayer');

            if (detections.length > 0) {
                hasDetectedFace = true;
                if (dangerOverlay) {
                    dangerOverlay?.classList.add('hidden');
                }

                if (blinkInterval) {
                    clearInterval(blinkInterval);
                    blinkInterval = null;
                }
            }

            if (hasDetectedFace) {
                if (!blinkInterval) {
                    blinkInterval = setInterval(() => {
                        if (stopDetection) {
                            clearInterval(blinkInterval);
                            blinkInterval = null;
                            dangerOverlay?.classList.add('hidden');
                            return;
                        }

                        dangerOverlay.classList.toggle('hidden');

                        if (dangerOverlay.classList.contains('hidden')) {
                            blinkCount++;

                            if (blinkCount === 4) {
                                stopDetection = true;
                                switch ($wire.$get('subtestMeasuringInstrument')) {
                                    case 'Reading Comprehension':
                                        Livewire.dispatch('Interruption on Reading Comprehension');
                                        break;
                                    case 'Working Memory':
                                        Livewire.dispatch('Interruption on Working Memory');
                                        break;
                                    case 'Quantitative':
                                        Livewire.dispatch('Interruption on Quantitative');
                                        break;
                                    case 'Induction':
                                        Livewire.dispatch('Interruption on Induction');
                                        break;
                                    case 'Visualization':
                                        Livewire.dispatch('Interruption on Visualization');
                                        break;
                                    case 'Perceptual Speed':
                                        Livewire.dispatch('Interruption on Perceptual Speed');
                                        break;
                                    case 'Most-Like Ipsative-Activity preferences':
                                        Livewire.dispatch('Interruption on Most-Like');
                                        break;
                                    case 'Most-Like Ipsative-Occupation preferences':
                                        Livewire.dispatch('Interruption on Most-Like');
                                        break;
                                    case 'Likert Scale Normative-Activity Preferences & Perceived Competence':
                                        Livewire.dispatch(
                                            'Interruption on Likert Scale Normative-Activity Preferences & Perceived Competence',
                                        );
                                        break;
                                    case 'Likert Scale Normative-Occupation Preferences':
                                        Livewire.dispatch(
                                            'Interruption on Likert Scale Normative-Occupation Preferences',
                                        );
                                        break;
                                }
                            }
                        }
                    }, 600);
                }
            }

            if (!stopDetection) {
                requestAnimationFrame(detectFaces);
            }
        }

        let navigationTimeout = null;

        async function loadModalTinyFaceDetector() {
            await faceapi.nets.tinyFaceDetector.loadFromUri('/models');

            try {
                const stream = await navigator.mediaDevices.getUserMedia({ video: true });
                videoPreview.srcObject = stream;

                videoPreview.onloadedmetadata = () => {
                    detectFaces();
                };

                Livewire.on('stream ended', () => {
                    stream.getTracks().forEach((track) => track.stop());
                    Livewire.dispatch('go to test results');
                });

                Livewire.on('stream ended because interruption', () => {
                    stream.getTracks().forEach((track) => track.stop());
                    navigationTimeout = setTimeout(() => {
                        Livewire.dispatch('back to previous page');
                    }, 2000);
                });
            } catch (error) {
                console.error(error);
                window.alert('Error starting recording:', error);
            }
        }

        function cleanupFaceDetection() {
            hasDetectedFace = false;
            stopDetection = true;
            blinkCount = 0;

            if (blinkInterval) {
                clearInterval(blinkInterval);
                blinkInterval = null;
            }
        }

        function cleanupTimeout() {
            if (navigationTimeout) {
                clearTimeout(navigationTimeout);
                navigationTimeout = null;
            }
        }

        document.addEventListener('livewire:navigating', function () {
            cleanupFaceDetection();
            cleanupTimeout();
        });

        loadModalTinyFaceDetector();
    </script>
@endscript
