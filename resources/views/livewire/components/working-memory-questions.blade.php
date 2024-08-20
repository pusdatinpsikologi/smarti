<section class="flex w-full flex-nowrap gap-0">
    <article class="w-full pl-12 pr-24 pt-28">
        <h5
            class="w-fit rounded-full border border-badge-blue px-3.5 py-2.5 text-xs text-badge-blue"
        >
            Working Memory Capacity
        </h5>
        <br />
        <h6 class="text-base font-semibold">Instruksi</h6>
        <br />
        <p>
            Anda akan disajikan sederet angka dan huruf secara bergiliran. Tugas
            Anda adalah mengingat dan menuliskan kembali urutan angka dan huruf
            tersebut dengan menuliskan huruf terlebih dahulu kemudian diikuti
            dengan angka. Urutan tersebut mengikuti urutan kemunculan angka dan
            huruf pada layar.
        </p>

        <div
            class="mx-auto mt-16 grid h-32 w-32 select-none place-items-center rounded-[20px] border-2 bg-white shadow-text-input"
        >
            <p
                id="workingMemoryText"
                class="text-6xl font-medium uppercase"
            ></p>
        </div>
    </article>

    <article class="w-full pl-24 pr-12 pt-28">
        <h6 class="mt-14 text-base font-semibold">Penyelesaian</h6>
        <br />
        <p>Urutkan huruf lalu angka, sesuai urutan penyajian</p>

        <form class="mt-12 flex select-none gap-1.5" id="answer-form">
            <input
                type="text"
                step="1"
                min="0"
                max="9"
                autocomplete="no"
                pattern="\d*"
                class="h-12 w-12 rounded-lg border-none text-center capitalize shadow-[1px_1px_3px_0px_hsla(0,0%,0%,0.17)_inset]"
            />
            <input
                type="text"
                step="1"
                min="0"
                max="9"
                autocomplete="no"
                pattern="\d*"
                class="h-12 w-12 rounded-lg border-none text-center capitalize shadow-[1px_1px_3px_0px_hsla(0,0%,0%,0.17)_inset]"
            />
            <input
                type="text"
                step="1"
                min="0"
                max="9"
                autocomplete="no"
                pattern="\d*"
                class="h-12 w-12 rounded-lg border-none text-center capitalize shadow-[1px_1px_3px_0px_hsla(0,0%,0%,0.17)_inset]"
            />
            <input
                type="text"
                step="1"
                min="0"
                max="9"
                autocomplete="no"
                pattern="\d*"
                class="h-12 w-12 rounded-lg border-none text-center capitalize shadow-[1px_1px_3px_0px_hsla(0,0%,0%,0.17)_inset]"
            />
            <input
                type="text"
                step="1"
                min="0"
                max="9"
                autocomplete="no"
                pattern="\d*"
                class="h-12 w-12 rounded-lg border-none text-center capitalize shadow-[1px_1px_3px_0px_hsla(0,0%,0%,0.17)_inset]"
            />
            <input
                type="text"
                step="1"
                min="0"
                max="9"
                autocomplete="no"
                pattern="\d*"
                class="h-12 w-12 rounded-lg border-none text-center capitalize shadow-[1px_1px_3px_0px_hsla(0,0%,0%,0.17)_inset]"
            />
            <input
                type="text"
                step="1"
                min="0"
                max="9"
                autocomplete="no"
                pattern="\d*"
                class="h-12 w-12 rounded-lg border-none text-center capitalize shadow-[1px_1px_3px_0px_hsla(0,0%,0%,0.17)_inset]"
            />
            <input
                type="text"
                step="1"
                min="0"
                max="9"
                autocomplete="no"
                pattern="\d*"
                class="h-12 w-12 rounded-lg border-none text-center capitalize shadow-[1px_1px_3px_0px_hsla(0,0%,0%,0.17)_inset]"
            />
            <input
                type="text"
                step="1"
                min="0"
                max="9"
                autocomplete="no"
                pattern="\d*"
                class="h-12 w-12 rounded-lg border-none text-center capitalize shadow-[1px_1px_3px_0px_hsla(0,0%,0%,0.17)_inset]"
            />
        </form>
        <input type="hidden" name="answer" />

        <div class="mt-4">
            <span>Jawaban Anda:</span>
            <span id="answer" class="uppercase"></span>
        </div>
    </article>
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

                document.querySelector('input[name=answer]').value = inputValue;
                document.querySelector('#answer').innerText = inputValue
                    .trim()
                    .split('')
                    .join(' - ');
            }
        })();

        const Second = (x) => x * 1000;
        const listOfString = ['a', 'b', 'c', 'd'];
        const displayTime = Second(2.5);
        const fadeTime = Second(1);

        let currentIndex = 0;
        const displayText = document.getElementById('workingMemoryText');

        function showNextCharacter() {
            displayText.classList.toggle('opacity-0');

            setTimeout(() => {
                displayText.innerText = listOfString[currentIndex];
                displayText.classList.toggle('opacity-0');

                currentIndex = (currentIndex + 1) % listOfString.length;
            }, fadeTime);
        }

        setInterval(showNextCharacter, displayTime + fadeTime);

        showNextCharacter();
    </script>
@endscript
