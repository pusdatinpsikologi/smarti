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
            @foreach (range(1, $maxInputBoxLength) as $key => $item)
                <input
                    type="{{ $currentInputBoxLength <= $key ? 'hidden' : 'text' }}"
                    step="1"
                    min="0"
                    max="9"
                    autocomplete="no"
                    pattern="\d*"
                    class="h-12 w-12 rounded-lg border-none text-center capitalize shadow-[1px_1px_3px_0px_hsla(0,0%,0%,0.17)_inset] disabled:opacity-50"
                    value="{{ substr($this->selectedAnswer, $key, 1) }}"
                    x-bind:class="{ hidden: {{ $currentInputBoxLength }} <= {{ $key }} }"
                    x-bind:hidden="{{ $currentInputBoxLength }} <= {{ $key }}"
                    disabled
                />
            @endforeach
        </div>

        <input
            id="selectedAnswer"
            name="selectedAnswer"
            wire:model="selectedAnswer"
            hidden
            type="hidden"
            class="hidden"
        />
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
            document.addEventListener('start-question', (event) => {
                const { currentInputBoxLength, selectedAnswer } = event.detail;

                const _inputs = document.querySelectorAll('#answer-form input');
                const inputs = Array.from(_inputs).filter((input, inputIndex) => inputIndex < currentInputBoxLength);

                inputs.forEach((input, inputIndex) => {
                    const firstInputIndex = inputIndex == 0;
                    const lastInputIndex = inputs.length - 1;
                    const nextInputIndex = inputIndex + 1;
                    const prevInputIndex = inputIndex - 1;

                    if (selectedAnswer && selectedAnswer.charAt(inputIndex)) {
                        input.value = selectedAnswer.charAt(inputIndex);
                    } else {
                        input.value = '';
                    }

                    input.addEventListener('input', function () {
                        const nextInput = inputs[nextInputIndex];

                        const userIsTypingAnswerManually = input.value.length == 1;
                        const userIsPastedAnswerAutomatically = input.value.length > 1;

                        if (userIsTypingAnswerManually && nextInputIndex < inputs.length) {
                            nextInput.focus();
                        }

                        if (userIsPastedAnswerAutomatically) {
                            const splittedCharacters = input.value.split('');

                            for (let characterIndex = 0; characterIndex < splittedCharacters.length; characterIndex++) {
                                const exceededInput = characterIndex >= inputs.length;
                                if (exceededInput) break;

                                const currentInputIndex = characterIndex + inputIndex;

                                let targetInput = inputs[currentInputIndex];
                                targetInput.value = splittedCharacters[characterIndex];
                            }

                            const focusIndex = Math.min(lastInputIndex, inputIndex + splittedCharacters.length);
                            inputs[focusIndex].focus();
                        }
                        updateInput();
                    });

                    input.addEventListener('keydown', function (event) {
                        const inputIsEmpty = input.value == '';
                        const backspaceKey = event.keyCode == 8;
                        const deleteKey = event.keyCode == 46;
                        const leftArrowKey = event.keyCode == 37;
                        const rightArrowKey = event.keyCode == 39;

                        if (backspaceKey && inputIsEmpty && !firstInputIndex) {
                            for (
                                let emptyInputIndex = inputIndex;
                                emptyInputIndex < lastInputIndex;
                                emptyInputIndex++
                            ) {
                                inputs[emptyInputIndex].value = inputs[emptyInputIndex + 1].value;
                            }

                            inputs[prevInputIndex].value = '';
                            inputs[prevInputIndex].focus();
                            updateInput();
                            return;
                        }

                        if (deleteKey && inputIndex != lastInputIndex) {
                            for (
                                let currentInputIndex = inputIndex;
                                currentInputIndex < lastInputIndex;
                                currentInputIndex++
                            ) {
                                inputs[currentInputIndex].value = inputs[currentInputIndex + 1].value;
                            }

                            inputs[lastInputIndex].value = '';
                            input.select();
                            event.preventDefault();
                            updateInput();
                            return;
                        }

                        if (leftArrowKey) {
                            if (inputIndex > 0) {
                                event.preventDefault();
                                inputs[prevInputIndex].focus();
                                inputs[prevInputIndex].select();
                            }
                            return;
                        }

                        if (rightArrowKey) {
                            if (nextInputIndex < inputs.length) {
                                event.preventDefault();
                                nextInput.focus();
                                nextInput.select();
                            }
                            return;
                        }
                    });
                });

                function updateInput() {
                    const inputValue = Array.from(inputs).reduce(function (answer, input) {
                        answer += input.value.length ? input.value : ' ';
                        return answer;
                    }, '');

                    const selectedAnswer = document.querySelector('#selectedAnswer');

                    selectedAnswer.value = inputValue;
                    selectedAnswer.dispatchEvent(new Event('input'));
                }
            });
        })();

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
