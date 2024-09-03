<section class="flex w-full items-center justify-center pt-24">
    <div class="flex w-full flex-col items-center gap-x-14 px-36">
        <blockquote class="w-full flex-1 text-gray-800">
            <h5 class="text-base font-semibold">Instruksi</h5>
            <br>
            <div id="instruction" class="space-y-5"></div>
            <div class="hidden">
                {{ $questionsParagraph }}
            </div>
            <div
                class="text-base font-normal"
                x-text="
                    () => {
                        const instruction = document.getElementById('instruction')
                        const instruction_text = instruction.nextElementSibling.innerText
                        const instructionTitle = document.createElement('h6')

                        const [instruction_title, ...instruction_content] = instruction_text
                            .trim()
                            .replace(/\n/g, '')
                            .split('-\t')

                        instructionTitle.innerText = instruction_title
                        const container = document.createElement('div')

                        instruction.innerHTML += `<h6>${instruction_title}</h6>`

                        instruction_content.forEach((content) => {
                            instruction.innerHTML += `<p class='text-gray-800'>${content}</p>`
                        })
                    }
                "
            ></div>
        </blockquote>
        <menu class="w-full space-y-5">
            <h6 class="w-full text-right">
                <span class="inline-block w-1/5 text-center">Disukai</span>
                <span class="inline-block w-1/5 text-center">
                    Tidak Disukai
                </span>
            </h6>

            <li
                class="grid select-none grid-cols-5 divide-x overflow-hidden rounded-xl border text-gray-800"
            >
                <p class="col-span-3 px-5 py-2.5">Membaca Novel Misteri</p>
                <label
                    for="+1"
                    class="col-span-1 grid cursor-pointer place-items-center bg-white has-[:checked]:bg-blue-100"
                >
                    <input id="+1" type="radio" />
                </label>
                <label
                    for="-1"
                    class="col-span-1 grid cursor-pointer place-items-center bg-white has-[:checked]:bg-red-100"
                >
                    <input id="-1" type="radio" />
                </label>
            </li>

            <li
                class="grid select-none grid-cols-5 divide-x overflow-hidden rounded-xl border text-gray-800"
            >
                <p class="col-span-3 px-5 py-2.5">Menonton Film</p>
                <label
                    for="+2"
                    class="col-span-1 grid cursor-pointer place-items-center bg-white has-[:checked]:bg-blue-100"
                >
                    <input id="+2" type="radio" />
                </label>
                <label
                    for="-2"
                    class="col-span-1 grid cursor-pointer place-items-center bg-white has-[:checked]:bg-red-100"
                >
                    <input id="-2" type="radio" />
                </label>
            </li>

            <li
                class="grid select-none grid-cols-5 divide-x overflow-hidden rounded-xl border text-gray-800"
            >
                <p class="col-span-3 px-5 py-2.5">Membersihkan Rumah</p>
                <label
                    for="+3"
                    class="col-span-1 grid cursor-pointer place-items-center bg-white has-[:checked]:bg-blue-100"
                >
                    <input id="+3" type="radio" />
                </label>
                <label
                    for="-3"
                    class="col-span-1 grid cursor-pointer place-items-center bg-white has-[:checked]:bg-red-100"
                >
                    <input id="-3" type="radio" />
                </label>
            </li>

            <li
                class="grid select-none grid-cols-5 divide-x overflow-hidden rounded-xl border text-gray-800"
            >
                <p class="col-span-3 px-5 py-2.5">Mencuci Kendaraan</p>
                <label
                    for="+4"
                    class="col-span-1 grid cursor-pointer place-items-center bg-white has-[:checked]:bg-blue-100"
                >
                    <input id="+4" type="radio" />
                </label>
                <label
                    for="-4"
                    class="col-span-1 grid cursor-pointer place-items-center bg-white has-[:checked]:bg-red-100"
                >
                    <input id="-4" type="radio" />
                </label>
            </li>

            <li
                class="grid select-none grid-cols-5 divide-x overflow-hidden rounded-xl border text-gray-800"
            >
                <p class="col-span-3 px-5 py-2.5">Bercocok Tanam</p>
                <label
                    for="+5"
                    class="col-span-1 grid cursor-pointer place-items-center bg-white has-[:checked]:bg-blue-100"
                >
                    <input id="+5" type="radio" />
                </label>
                <label
                    for="-5"
                    class="col-span-1 grid cursor-pointer place-items-center bg-white has-[:checked]:bg-red-100"
                >
                    <input id="-5" type="radio" />
                </label>
            </li>
        </menu>
    </div>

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
