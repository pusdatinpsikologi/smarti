<div class="h-full w-full flex-nowrap gap-0 overflow-hidden">
    <form class="flex h-screen w-full flex-col items-center justify-center gap-12">
        <div>
            <div
                id="description_displayer"
                class="m-auto grid aspect-square h-32 w-32 select-none place-items-center rounded-[20px] border-2 bg-white shadow-text-input"
            >
                <span
                    id="working_memory_text"
                    class="text-6xl font-medium uppercase opacity-0 transition-all duration-500"
                ></span>
            </div>

            <div
                id="working_memory_clock"
                class="m-auto hidden w-[323px] rounded-2xl border-2 bg-white p-8 text-center shadow-text-input"
            >
                <div class="flex flex-col gap-2">
                    <p class="text-gray-800">Mulai urutkan sekarang</p>
                    <p id="working_memory_timer" class="text-[26px] font-bold text-blue-ui">
                        {{ $this->examinationTimeText }}
                    </p>
                </div>
            </div>
        </div>

        <div class="flex flex-col items-center justify-center gap-5">
            <span class="font-bold">Urutkan huruf lalu angka, sesuai urutan penyajian</span>

            <div class="flex select-none" id="answer-form">
                <input
                    id="selectedAnswer"
                    name="selectedAnswer"
                    wire:model="selectedAnswer"
                    class="rounded-lg border-none text-center text-2xl font-semibold uppercase tracking-[0.225rem] shadow-[1px_1px_3px_0px_hsla(0,0%,0%,0.17)_inset] disabled:opacity-50"
                    type="text"
                    disabled
                    autocomplete="off"
                />
            </div>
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
                :questions="$questionList"
                :question-at="$questionAt"
            />
        </fieldset>

        <x-buttons.primary-button
            id="next-button"
            type="button"
            wire:loading.attr="disabled"
            wire:click="{{ $this->questionAt === $this->totalQuestions ? 'submit' : 'moveToNextQuestion' }}"
            class="rounded-lg bg-blue-ui px-4 py-[14px] text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui disabled:cursor-not-allowed disabled:bg-gray-200 disabled:text-current"
            disabled
        >
            {{ $this->questionAt === $this->totalQuestions ? 'Submit' : 'Selanjutnya' }}
        </x-buttons.primary-button>
    </div>

    <div x-data="{ isModalOpen: $wire.entangle('isModalOpen') }">
        <div
            x-show="isModalOpen"
            class="absolute bottom-0 left-0 right-0 top-0 z-40 flex h-screen w-full items-center justify-center bg-black/30 backdrop-blur-md"
        >
            <div
                class="rouded-xl spx-[50px] flex w-1/2 flex-col gap-2 rounded-xl bg-white py-10 text-center"
                onclick="event.stopPropagation()"
            >
                <p class="font-quicksand text-2xl font-bold">
                    {{ __('Waktu pengerjaan :subtesName telah habis', ['subtesName' => $subtestName]) }}
                </p>
                <p>{{ __('Jawaban Anda telah tersimpan secara otomatis. Harap lanjutkan tahap Tes berikutnya') }}</p>
                <p id="waiting-text">
                    {{ __('Tunggu Sebentar') }}
                </p>
            </div>
        </div>
    </div>
</div>

@script
    <script>
        (() => {
            const HOUR = 3600;
            const MINUTE = 60;
            const SECOND = 1;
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
                let counter = $wire.examinationTime;

                displayQuestionDowntimerTimeout = setTimeout(() => {
                    changeDisplayerVisibility();

                    displayQuestionDowntimerInterval = setInterval(() => {
                        questionTimerText.innerText = showTimer(counter);
                        if (counter <= 3) {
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
                const duration = Second(2);

                const listOfString = event.detail.description.split('');
                const amplifier = listOfString.length + 1;

                const finishButton = document.querySelector('#finish-button');
                const nextButton = document.querySelector('#next-button');
                const answer = document.getElementById('selectedAnswer');

                answer.onpaste = function (event) {
                    event.preventDefault();
                };

                const disableInput = () => {
                    answer.setAttribute('disabled', 'disabled');
                };

                const disableAllButtons = () => {
                    finishButton && finishButton.setAttribute('disabled', 'disabled');
                    nextButton && nextButton.setAttribute('disabled', 'disabled');
                };

                const enableAllInputs = () => {
                    answer.removeAttribute('disabled');
                    answer.focus();
                };

                const enableAllButtons = () => {
                    finishButton && finishButton.removeAttribute('disabled');
                    nextButton && nextButton.removeAttribute('disabled');
                };

                displayQuestionDescription(listOfString, duration, () => {
                    disableAllButtons();
                    enableAllInputs();
                });
                displayQuestionDowntimer(amplifier * duration, () => {
                    enableAllButtons();
                    disableInput();
                });
            });

            document.addEventListener('stop-question', (event) => {
                clearAllHandlers();
            });
        })();

        Livewire.on('redirect to next subtest', () => {
            let counter = 5;
            waitingText = document.getElementById('waiting-text');

            const redirectionInterval = setInterval(() => {
                waitingText.textContent = `Tunggu Sebentar ${counter--}`;
                if (counter === 0) {
                    clearInterval(redirectionInterval);
                    $wire.submit();
                }
            }, 1000);
        });
    </script>
@endscript
