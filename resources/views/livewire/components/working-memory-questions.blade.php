<section class="flex max-h-screen w-full flex-nowrap gap-0 overflow-hidden">
    <article class="w-full scroll-m-5 scroll-p-48 overflow-y-scroll py-44 pl-12 pr-24">
        <div>
            <x-badge name="Working Memory" class="w-fit px-3.5 py-2.5 text-xs" />
        </div>
        <br />
        <h6 class="text-base font-semibold">Instruksi</h6>
        <br />
        <p>
            {{ $questionInstruction }}
        </p>

        <div
            id="description_displayer"
            class="mx-auto mt-16 grid aspect-square h-32 w-32 select-none place-items-center rounded-[20px] border-2 bg-white shadow-text-input"
        >
            <p
                id="working_memory_text"
                class="text-6xl font-medium uppercase opacity-0 transition-all duration-500"
            ></p>
        </div>

        <div
            id="working_memory_clock"
            class="mx-auto mt-14 hidden w-3/4 rounded-2xl border-2 bg-white py-7 text-center shadow-text-input"
        >
            <p class="text-gray-800">Mulai urutkan sekarang</p>
            <br />
            <p id="working_memory_timer" class="text-2xl font-bold text-blue-ui">00:10</p>
        </div>
    </article>

    <form class="w-full pl-24 pr-12 pt-48">
        <h6 class="mt-14 text-base font-semibold">Penyelesaian</h6>
        <br />
        <p>Urutkan huruf lalu angka, sesuai urutan penyajian</p>

        <div class="mt-12 flex select-none gap-1.5" id="answer-form">
            <input
                id="selectedAnswer"
                name="selectedAnswer"
                wire:model="selectedAnswer"
                class="rounded-lg border-none tracking-[0.225rem] text-center text-2xl font-semibold uppercase shadow-[1px_1px_3px_0px_hsla(0,0%,0%,0.17)_inset] disabled:opacity-50"
                type="text"
            />
        </div>
    </form>

    <div
        class="fixed bottom-0 flex h-[100px] w-full flex-wrap items-center justify-between border-t border-neutral-200 bg-white px-[42px]"
    >
        <button
            id="prev-button"
            type="button"
            class="rounded-lg bg-blue-ui px-[16px] py-[14px] text-[15px] font-semibold text-white disabled:cursor-not-allowed disabled:bg-gray-200 disabled:text-current"
            wire:click="moveToPreviousQuestion"
            disabled
        >
            Sebelumnya
        </button>
        <fieldset class="text-center">
            <p class="mb-[10px] text-sm font-semibold">Total soal {{ $this->totalQuestions ?? '' }}</p>

            <livewire:components.selectbox-questions
                :isDisabled="true"
                :questions="$questionsLists"
                :question-at="$questionAt"
            />
        </fieldset>

        @if ($this->questionAt === $this->totalQuestions)
            <x-buttons.primary-button
                id="finish-button"
                type="button"
                wire:click="calculateSubtestScore"
                class="rounded-lg bg-blue-ui px-4 py-[14px] text-[15px] font-semibold text-white disabled:cursor-not-allowed disabled:bg-gray-200 disabled:text-current"
                disabled
            >
                Selesai
            </x-buttons.primary-button>
        @else
            <button
                id="next-button"
                type="button"
                wire:click="moveToNextQuestion"
                class="rounded-lg bg-blue-ui px-4 py-[14px] text-[15px] font-semibold text-white disabled:cursor-not-allowed disabled:bg-gray-200 disabled:text-current"
                disabled
            >
                Selanjutnya
            </button>
        @endif
    </div>
</section>

@script
    <script>
        (() => {
            const HOUR = 3600;
            const MINUTE = 60;
            const SECOND = 1;
            const EXAMINATION_TIME = 10;
            const Second = (x) => x * 1000;

            const questionDescriptionDisplayer = document.getElementById('description_displayer');
            const questionDescriptionText = document.getElementById('working_memory_text');

            const questionTimerDisplayer = document.getElementById('working_memory_clock');
            const questionTimerText = document.getElementById('working_memory_timer');

            let displayQuestionDescriptionTimeout;
            let displayQuestionDescriptionInterval;
            let displayQuestionDowntimerTimeout;
            let displayQuestionDowntimerInterval;

            const changeDisplayerVisibility = () => {
                questionDescriptionDisplayer.classList.toggle('hidden');
                questionTimerDisplayer.classList.toggle('hidden');
            };

            const showTimer = (time) => {
                const _timer = (x, y) => new Date(Second(time)).toISOString().substr(x, y);
                return time < HOUR ? _timer(14, 5) : _timer(11, 8);
            };

            const clearAllHandlers = () => {
                clearTimeout(displayQuestionDescriptionTimeout);
                clearInterval(displayQuestionDescriptionInterval);
                clearTimeout(displayQuestionDowntimerTimeout);
                clearInterval(displayQuestionDowntimerInterval);
            };

            function displayQuestionDescription(listOfString, duration, afterHandler) {
                let index = 0;

                displayQuestionDescriptionInterval = setInterval(() => {
                    displayQuestionDescriptionTimeout = setTimeout(
                        () => {
                            questionDescriptionText.classList.toggle('opacity-0');
                        },
                        duration * (1 / 5),
                    );

                    displayQuestionDescriptionTimeout = setTimeout(
                        () => {
                            questionDescriptionText.classList.toggle('opacity-0');
                        },
                        duration * (4 / 5),
                    );

                    if (index === listOfString.length) {
                        afterHandler();
                        clearInterval(displayQuestionDescriptionTimeout);
                        clearInterval(displayQuestionDescriptionInterval);
                    } else {
                        questionDescriptionText.innerText = listOfString[index] ?? index;
                    }

                    ++index;
                }, duration);
            }

            function displayQuestionDowntimer(delay, afterHandler) {
                let counter = EXAMINATION_TIME;

                displayQuestionDowntimerTimeout = setTimeout(() => {
                    changeDisplayerVisibility();

                    displayQuestionDowntimerInterval = setInterval(() => {
                        questionTimerText.innerText = showTimer(counter);
                        if (counter <= 2) {
                            questionTimerText.classList.add('text-red-500');
                        }
                        if (counter === 0) {
                            afterHandler();
                            clearInterval(displayQuestionDowntimerInterval);
                            clearTimeout(displayQuestionDowntimerTimeout);
                        }
                        counter--;
                    }, Second(1));
                }, delay);
            }

            document.addEventListener('start-question', (event) => {
                const duration = Second(2.5);

                const listOfString = event.detail.description.split('');
                const amplifier = listOfString.length + 1;

                const finishButton = document.querySelector('#finish-button');
                const nextButton = document.querySelector('#next-button');
                const questionSelectButton = document.querySelector('#question-select-button');
                const allInputs = document.querySelectorAll('#answer-form input');

                const disableAllInputs = () => {
                    allInputs.forEach((input) => input.setAttribute('disabled', 'disabled'));
                };

                const disableAllButtons = () => {
                    finishButton && finishButton.setAttribute('disabled', 'disabled');
                    nextButton && nextButton.setAttribute('disabled', 'disabled');
                    questionSelectButton.setAttribute('disabled', 'disabled');
                };

                const enableAllInputs = () => {
                    allInputs.forEach((input) => input.removeAttribute('disabled'));
                };

                const enableAllButtons = () => {
                    finishButton && finishButton.removeAttribute('disabled');
                    nextButton && nextButton.removeAttribute('disabled');
                    questionSelectButton.removeAttribute('disabled');
                };

                displayQuestionDescription(listOfString, duration, () => {
                    disableAllButtons();
                    enableAllInputs();
                });
                displayQuestionDowntimer(amplifier * duration, () => {
                    enableAllButtons();
                    disableAllInputs();
                });
            });

            document.addEventListener('stop-question', (event) => {
                clearAllHandlers();
            });
        })();
    </script>
@endscript
