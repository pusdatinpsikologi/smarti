<section
    class="flex max-h-screen w-full flex-nowrap gap-0 overflow-hidden"
    x-data="{ isDescriptionDisplayedProperly: false }"
>
    <article
        class="w-full scroll-m-5 scroll-p-48 overflow-y-scroll py-44 pl-12 pr-24"
    >
        <h5
            class="w-fit rounded-full border border-badge-blue px-3.5 py-2.5 text-xs text-badge-blue"
        >
            Working Memory Capacity
        </h5>
        <br />
        <h6 class="text-base font-semibold">Instruksi</h6>
        <br />
        <p>
            {{ $questionsParagraph }}
        </p>

        <input
            type="hidden"
            value="{{ $questionsLists[$this->questionAt - 1]->description }}"
            name="description"
            id="description"
        />

        <div
            id="description_displayer"
            class="mx-auto mt-16 grid aspect-square h-32 w-32 select-none place-items-center rounded-[20px] border-2 bg-white shadow-text-input"
        >
            <p
                id="workingMemoryText"
                class="text-6xl font-medium uppercase"
            ></p>
        </div>

        <div
            id="working_memory_clock"
            class="mx-auto mt-14 hidden w-3/4 rounded-2xl border-2 bg-white py-7 text-center shadow-text-input"
        >
            <p class="text-gray-800">Mulai urutkan sekarang</p>
            <br />
            <p
                id="working_memory_timer"
                class="text-2xl font-bold text-blue-ui"
            >
                00:10
            </p>
        </div>

        <div
            x-text="
                () => {
                    window.addEventListener('reload-browser', (e) => {
                        location.reload()
                    })

                    window.addEventListener('show-answer', (e) => {
                        alert(JSON.stringify(e))
                    })

                    const Second = (x) => x * 1000
                    const description = document.querySelector('#description')
                    const listOfString = description.value.split('')

                    let currentIndex = 0
                    const displayText = document.getElementById('workingMemoryText')

                    clearInterval()
                    const displayTextInterval = setInterval(() => {
                        displayText.classList.toggle('opacity-0')

                        setTimeout(() => {
                            displayText.innerText = listOfString[currentIndex] ?? ''
                            displayText.classList.toggle('opacity-0')

                            if (currentIndex - 1 === listOfString.length) {
                                clearInterval(displayTextInterval)
                                isDescriptionDisplayedProperly = true

                                document
                                    .getElementById('description_displayer')
                                    .classList.add('hidden')
                                const clock = document.getElementById('working_memory_clock')
                                clock.classList.remove('hidden')

                                const timerTime = document.getElementById(
                                    'working_memory_timer',
                                )

                                const HOUR = 3600
                                const MINUTE = 60
                                const SECOND = 1
                                const EXAMINATION_TIME = 10
                                const Second = (initial) => initial * 1000

                                let remainingTime = EXAMINATION_TIME

                                const timer = document.getElementById('working_memory_timer')

                                const showTimer = (time, type) => {
                                    const _timer = (x, y) =>
                                        new Date(Second(time)).toISOString().substr(x, y)
                                    return time < HOUR ? _timer(14, 5) : _timer(11, 8)
                                }
                                const stopTimer = (timerInterval) => {
                                    remainingTime <= 0 && clearInterval(timerInterval)
                                }
                                const timeLeftDisplay = (currentTime) => {
                                    timer.innerText = showTimer(currentTime)
                                }

                                const timerDisplayInterval = setInterval(() => {
                                    remainingTime--
                                    timeLeftDisplay(remainingTime)
                                    stopTimer(timerDisplayInterval)
                                }, Second(1))
                            }

                            currentIndex = ++currentIndex
                        }, Second(1))
                    }, Second(3.5))
                }
            "
        ></div>
    </article>

    <form class="w-full pl-24 pr-12 pt-48">
        <h6 class="mt-14 text-base font-semibold">Penyelesaian</h6>
        <br />
        <p>Urutkan huruf lalu angka, sesuai urutan penyajian</p>

        <div class="mt-12 flex select-none gap-1.5" id="answer-form">
            @foreach (str_split($questionsLists[$this->questionAt - 1]->description) as $key => $item)
                <input
                    type="text"
                    step="1"
                    min="0"
                    max="9"
                    autocomplete="no"
                    pattern="\d*"
                    class="h-12 w-12 rounded-lg border-none text-center capitalize shadow-[1px_1px_3px_0px_hsla(0,0%,0%,0.17)_inset] disabled:opacity-50"
                    value="{{ substr($this->selectedAnswer, $key, 1) }}"
                    x-bind:disabled="!isDescriptionDisplayedProperly"
                />
            @endforeach
        </div>

        <input
            id="selectedAnswer"
            type="hidden"
            name="selectedAnswer"
            wire:model="selectedAnswer"
            class="uppercase"
        />
    </form>

    <div
        class="fixed bottom-0 flex h-[100px] w-full flex-wrap items-center justify-between border-t border-neutral-200 bg-white px-[42px]"
    >
        <button
            class="rounded-lg bg-blue-ui px-[16px] py-[14px] text-[15px] font-semibold text-white disabled:bg-gray-200 disabled:text-current"
            wire:click="previous"
            disabled
        >
            Sebelumnya
        </button>
        <fieldset class="text-center">
            <p class="mb-[10px] text-sm font-semibold">
                Total soal {{ $this->totalQuestions ?? '' }}
            </p>

            <article
                x-data="{ isDropdownOpen: false }"
                class="relative min-w-40 cursor-pointer rounded-lg border border-gray-200 bg-none font-medium shadow-text-input"
            >
                <ul
                    x-data="{ selectedQuestion: {{ $this->questionAt }} }"
                    x-show="isDropdownOpen"
                    class="absolute bottom-full left-0 z-20 max-h-[232px] w-[200%] -translate-y-2 overflow-x-scroll rounded-xl border border-gray-200 bg-white p-2 shadow-dropdown"
                >
                    @foreach ($this->questionsLists as $item)
                        <li
                            wire:click="selectQuestion({{ $item->order }})"
                            x-on:click="isDropdownOpen = false"
                            class="flex w-full items-center justify-between rounded-lg p-2 px-3 py-2 text-left hover:bg-gray-100"
                        >
                            <p class="text-sm font-medium tracking-[0.5%]">
                                Soal ke {{ $item->order }}
                            </p>

                            @if ($this->findAnswerByQuestionId($item->id) != false)
                                <x-icon-check class="text-blue-500" />
                            @endif
                        </li>
                    @endforeach
                </ul>

                <button
                    class="flex w-full items-center justify-between px-4 py-3.5"
                    x-on:click="isDropdownOpen = !isDropdownOpen"
                    x-bind:disabled="!isDescriptionDisplayedProperly"
                >
                    <p class="text-base font-medium tracking-[0.5%]">
                        Soal ke {{ $this->questionAt }}
                    </p>

                    <div class="absolute end-4 top-1/2 -translate-y-1/2">
                        <x-icon-chevrons-up-down class="h-4 w-4" />
                    </div>
                </button>
            </article>
        </fieldset>

        <button
            class="rounded-lg bg-blue-ui px-4 py-[14px] text-[15px] font-semibold text-white disabled:bg-gray-200 disabled:text-current"
            wire:click="next"
            x-bind:disabled="!isDescriptionDisplayedProperly"
        >
            Selanjutnya
        </button>
    </div>
</section>

@script
    <script>
        (() => {
            const inputs = document.querySelectorAll('#answer-form input');

            inputs.forEach((input, inputIndex) => {
                const firstInputIndex = inputIndex == 0;
                const lastInputIndex = inputs.length - 1;
                const nextInputIndex = inputIndex + 1;
                const prevInputIndex = inputIndex - 1;

                input.addEventListener('input', function () {
                    const nextInput = inputs[nextInputIndex];

                    const userIsTypingAnswerManually = input.value.length == 1;
                    const userIsPastedAnswerAutomatically =
                        input.value.length > 1;

                    if (
                        userIsTypingAnswerManually &&
                        nextInputIndex < inputs.length
                    ) {
                        nextInput.focus();
                    }

                    if (userIsPastedAnswerAutomatically) {
                        const splittedCharacters = input.value.split('');

                        for (
                            let characterIndex = 0;
                            characterIndex < splittedCharacters.length;
                            characterIndex++
                        ) {
                            const exceededInput =
                                characterIndex >= inputs.length;
                            if (exceededInput) break;

                            const currentInputIndex =
                                characterIndex + inputIndex;

                            let targetInput = inputs[currentInputIndex];
                            targetInput.value =
                                splittedCharacters[characterIndex];
                        }

                        const focusIndex = Math.min(
                            lastInputIndex,
                            inputIndex + splittedCharacters.length,
                        );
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
                            inputs[emptyInputIndex].value =
                                inputs[emptyInputIndex + 1].value;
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
                            inputs[currentInputIndex].value =
                                inputs[currentInputIndex + 1].value;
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
                const inputValue = Array.from(inputs).reduce(function (
                    answer,
                    input,
                ) {
                    answer += input.value.length ? input.value : ' ';
                    return answer;
                }, '');

                const selectedAnswer =
                    document.querySelector('#selectedAnswer');

                selectedAnswer.value = inputValue;
                selectedAnswer.dispatchEvent(new Event('input'));
            }
        })();
    </script>
@endscript
