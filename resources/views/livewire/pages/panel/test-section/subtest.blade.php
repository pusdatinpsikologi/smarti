<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Services\MyTests\MyTestServices;
use App\Services\MyTests\Subtests;
use Livewire\Attributes\Locked;
use Illuminate\Support\Facades\Session;

new #[Layout('layouts.test')] class extends Component {
    #[Locked]
    public string $testId;

    #[Locked]
    public string $subtestId;

    private $testServices;
    public $subtest;

    public string $answer;
    public $selectedAnswer;
    public $totalQuestions;
    public $questionsLists = [];
    public $questionsParagraph;
    public $questionAt;
    public $questionID;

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
        $this->questionAt = Session::get('questionAt') ?? 1;

        foreach ($this->subtest->questions as $items) {
            $this->questionsLists = array_merge(
                ...array_map(
                    fn ($items) => $items->detail,
                    $this->subtest->questions,
                ),
            );
            $this->totalQuestions = count($this->questionsLists);
            foreach ($items->detail as $item) {
                if (
                    $item->id ===
                    $this->questionsLists[$this->questionAt - 1]->id
                ) {
                    $this->questionsParagraph = $items->main_paragraph;
                    break;
                }
            }
        }

        $this->questionID = $this->questionsLists[$this->questionAt - 1]->id;
        if (! empty(Session::get('answer'))) {
            $allAnswer = Session::get('answer');
            foreach ($allAnswer as $answer) {
                if ($answer->questionId == $this->questionID) {
                    $this->selectedAnswer = $answer->answer;
                }
            }
        }
    }

    public function saveAnswer()
    {
        $isUpdated = false;
        $allAnswer = session('answer', []);
        foreach ($allAnswer as $index => $answer) {
            if ($answer->questionId == $this->questionID) {
                $allAnswer[$index]->answer = $this->selectedAnswer;
                $isUpdated = true;
                break;
            }
        }
        if (! $isUpdated) {
            $currentAnswer = (object) [
                'subtestId' => $this->subtestId,
                'questionId' => $this->questionID,
                'answer' => $this->answer,
            ];
            $allAnswer[] = $currentAnswer;
        }
        session(['answer' => $allAnswer]);
    }

    public function next()
    {
        // save answer
        if (! empty($this->selectedAnswer)) {
            $this->answer = $this->selectedAnswer;
            $this->saveAnswer();
            $this->selectedAnswer = [];

            if ($this->questionAt === $this->totalQuestions) {
                $this->calculateSubtestScore();
            }
        }

        $this->changeSelectedAnswer($this->questionAt + 1);

        foreach ($this->subtest->questions as $items) {
            foreach ($items->detail as $item) {
                if (
                    $item->id ===
                    $this->questionsLists[$this->questionAt - 1]->id
                ) {
                    $this->questionsParagraph = $items->main_paragraph;
                    break;
                }
            }
        }
    }
    public function previous()
    {
        if ($this->questionAt <= 1) {
            return;
        }
        $this->changeSelectedAnswer($this->questionAt - 1);
        foreach ($this->subtest->questions as $items) {
            foreach ($items->detail as $item) {
                if (
                    $item->id ===
                    $this->questionsLists[$this->questionAt - 1]->id
                ) {
                    $this->questionsParagraph = $items->main_paragraph;
                    break;
                }
            }
        }
    }

    public function calculateSubtestScore()
    {
        $subtestScore = $this->testServices->calculateSubtestScore(
            $this->testId,
            $this->subtestId,
        );

        Session::forget('answer');
        Session::forget('questionAt');
        Session::put('subtestScore', $subtestScore);

        $this->redirectRoute(
            'my-test/{id}/results',
            $this->testId,
            navigate: true,
        );
    }

    public function selectQuestion($value)
    {
        $this->questionAt = $value;
        $this->changeSelectedAnswer($value);
        foreach ($this->subtest->questions as $items) {
            $this->questionsLists = array_merge(
                ...array_map(
                    fn ($items) => $items->detail,
                    $this->subtest->questions,
                ),
            );
            $this->totalQuestions = count($this->questionsLists);
            foreach ($items->detail as $item) {
                if (
                    $item->id ===
                    $this->questionsLists[$this->questionAt - 1]->id
                ) {
                    $this->questionsParagraph = $items->main_paragraph;
                    break;
                }
            }
        }
    }
    public function changeSelectedAnswer($at)
    {
        $allAnswer = Session::get('answer');
        $this->questionAt = $at;
        Session::put('questionAt', $at);
        $this->questionID = $this->questionsLists[$at - 1]->id;
        if (! empty($allAnswer)) {
            foreach ($allAnswer as $answer) {
                if ($answer->questionId == $this->questionID) {
                    $this->selectedAnswer = $answer->answer;
                }
            }
        }
    }
}; ?>

<div class="flex h-[100vh] flex-col">
    <div
        id="danger-overlayer"
        class="absolute right-0 top-0 z-50 hidden h-full w-full bg-red-500 opacity-75"
    ></div>
    {{-- header --}}
    <div
        class="h-[100px] w-full border-b border-neutral-200 bg-white px-[42px] py-[20px]"
    >
        <p class="text-sm font-semibold">Tes Intelegensi (IQ)</p>
        <h2 class="font-quicksand text-3xl font-bold">
            {{ $this->subtest->measuring_instrument }}
        </h2>
    </div>
    {{-- content --}}
    <div class="relative flex flex-1">
        {{-- camera & timer ui --}}
        <div class="absolute left-1/2 flex h-full flex-col">
            <div
                class="-left-[1/2] absolute grid h-[160px] max-h-[160px] w-[240px] -translate-x-1/2 -translate-y-1/2 transform place-items-center overflow-hidden rounded-lg bg-gray-200"
            >
                <video id="videoPreview" class="h-full w-full" autoplay></video>
            </div>

            <div
                id="clock"
                class="-left-[1/2] relative mt-[150px] flex -translate-x-1/2 transform items-center justify-center space-x-px rounded-lg border border-gray-200 bg-white px-1.5 py-1.5 text-center text-[12px] text-gray-800 shadow-sm"
            >
                <x-icon-timer />
                <span id="timer" class="px-1 empty:px-0">00:00</span>
                <input type="hidden" value="{{ 20 }}" />
            </div>
            <div class="w-[1px] flex-1 bg-gray-200"></div>
        </div>

        {{-- question --}}
        <div
            class="flex h-full w-1/2 flex-col items-center justify-center gap-y-5 px-[100px]"
        >
            <p class="h-[300px] w-full overflow-x-hidden overflow-y-scroll">
                {{ $this->questionsParagraph }}
            </p>
            <p>
                {{ $this->questionsLists[$this->questionAt - 1]->description ?? '' }}
            </p>
        </div>
        <div
            class="mt-[100px] flex w-1/2 flex-col items-center justify-center gap-y-5 px-[70px]"
        >
            @foreach ($this->questionsLists[$this->questionAt - 1]->choices as $item)
                <label
                    for="{{ $item->id }}"
                    class="group flex w-full select-none items-center gap-x-[20px] rounded-lg border px-3 py-[10px] transition-all duration-100 has-[:checked]:bg-[#C7E7FF]"
                >
                    <div
                        class="grid h-4 min-h-4 w-4 min-w-4 place-items-center rounded border bg-white group-has-[:checked]:border-badge-blue group-has-[:checked]:bg-badge-blue"
                    >
                        <x-icon-check class="h-full w-full text-white" />
                    </div>

                    <input
                        type="radio"
                        name="{{ $item->id }}"
                        id="{{ $item->id }}"
                        wire:model="selectedAnswer"
                        value="{{ substr($item->text, 0, 1) }}"
                        class="hidden"
                        {{ $this->selectedAnswer == substr($item->text, 0, 1) ? 'checked' : '' }}
                    />

                    {{ $item->text }}
                </label>
            @endforeach
        </div>
    </div>
    {{-- footer --}}
    <div
        class="flex h-[100px] w-full items-center justify-between border-t border-neutral-200 bg-white px-[42px]"
    >
        <button
            class="has-[:disabled]: rounded-lg bg-gray-200 px-[16px] py-[14px] text-[15px] font-semibold"
            wire:click="previous"
        >
            Sebelumnya
        </button>
        <div class="justify-center text-center">
            <p class="mb-[10px] text-sm font-semibold">
                Total soal {{ $this->totalQuestions ?? '' }}
            </p>
            <select
                name=""
                id=""
                wire:model="questionAt"
                wire:change="selectQuestion($event.target.value)"
                class="col-start-1 row-start-1 appearance-none bg-slate-50 dark:bg-slate-800"
            >
                @foreach ($this->questionsLists as $item)
                    <option
                        value="{{ $item->order }}"
                        class="block appearance-none p-2 font-bold"
                    >
                        Soal ke {{ $item->order }}
                    </option>
                @endforeach
            </select>
        </div>

        @if ($this->questionAt === $this->totalQuestions)
            <x-primary-button
                type="button"
                wire:click="calculateSubtestScore"
                class="rounded-lg px-4 py-[14px] text-[15px] font-semibold text-white"
            >
                Selesai
            </x-primary-button>
        @else
            <button
                class="rounded-lg bg-blue-ui px-4 py-[14px] text-[15px] font-semibold text-white"
                wire:click="next"
            >
                Selanjutnya
            </button>
        @endif
    </div>
</div>

@script
    {{-- camera & timer script --}}
    <script>
            const HOUR = 3600;
            const MINUTE = 60;
            const SECOND = 1;
            const EXAMINATION_TIME = Number(document.querySelector('#timer+input[type="hidden"]').value);
            const Second = (initial) => initial * 1000;

            let remainingTime = EXAMINATION_TIME;

            const clock = document.getElementById('clock');
            const timer = document.getElementById('timer');
            const overlayer = document.getElementById('danger-overlayer');

            const showTimer = (time, type) => {
                const _timer = (x, y) =>  new Date(Second(time)).toISOString().substr(x, y);
                return time < HOUR ? _timer(14, 5) : _timer(11, 8);
            }
            const stopTimer = (timerInterval) => {
                remainingTime <= 0 && clearInterval(timerInterval);
            }
            const timeLeftDisplay = (currentTime) => {
                timer.innerText = showTimer(currentTime);
            }

            // ? SILAHKAN AKTIFKAN FITUR PEWAKTU MUNDUR BILA DIPERLUKAN
            const timerDisplayInterval = setInterval(() => {
                remainingTime--;
                timeLeftDisplay(remainingTime);
                stopTimer(timerDisplayInterval);
            }, Second(1));

            // * ADVANCED - PEWAKTU MUNDUR PERLU DIAKTIFKAN TERLEBIH DAHULU
            // ? SILAHKAN AKTIFKAN FITUR PACU ADRENALIN BILA DIPERLUKAN
            const displayOverlayer = (currentTime, lastTime) => {
                if (!timerDisplayInterval) return false;
                currentTime <= lastTime && overlayer.classList.toggle('hidden');
                currentTime <= lastTime && clock.classList.toggle('text-red-500');
            }
            const theLastOneMinuteInterval = setInterval(() => {
                displayOverlayer(remainingTime, MINUTE);
                stopTimer(theLastOneMinuteInterval);
            }, Second(1 * SECOND));
            const theLastTenSecondInterval = setInterval(() => {
                displayOverlayer(remainingTime, 10 * SECOND);
                stopTimer(theLastTenSecondInterval);
            }, Second((1 / 10) * SECOND));

            // ? SILAHKAN AKTIFKAN FITUR PEREKAM VIDEO BILA DIPERLUKAN
            const videoPreview = document.getElementById('videoPreview');
            try {
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: true
                });
                videoPreview.srcObject = stream;
                const mediaRecorder = new MediaRecorder(stream);
                mediaRecorder.start();
            } catch (error) {
                window.alert('Error starting recording:', error);
            }

            //sample working memory test
            const listOfString = ['a', 'b', 'c', 'd'];
            const displayTime = 2000; // 2 detik.
            const fadeTime = 1000;

            let currentIndex = 0;
            const displayText = document.getElementById('workingMemoryText');

            function showNextCharacter() {
                displayText.classList.remove('opacity-100');
                displayText.classList.add('opacity-0');

                setTimeout(() => {
                    displayText.innerText = listOfString[currentIndex];
                    displayText.classList.remove('opacity-0');
                    displayText.classList.add('opacity-100');

                    currentIndex = (currentIndex + 1) % listOfString.length;
                }, fadeTime);
            }

            setInterval(showNextCharacter, displayTime + fadeTime);

            showNextCharacter();
    </script>
@endscript
