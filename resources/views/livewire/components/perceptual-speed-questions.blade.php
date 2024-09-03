<section class="flex h-auto w-full flex-nowrap gap-0 overflow-x-auto">
    <article class="w-1/2 py-44 pl-12 pr-24">
        <h5
            class="w-fit rounded-full border border-badge-blue px-3.5 py-2.5 text-xs text-badge-blue"
        >
            Perceptual Speed
        </h5>
        <br />
        <div class="ml-10 mt-[42px] h-[375px] w-full">
            <div
                class="h-full w-full bg-contain bg-center bg-no-repeat"
                style="
                    background-image: url({{ $this->questionsLists[$this->questionAt - 1]->description }});
                "
            ></div>
        </div>
    </article>

    <article
        class="no-scrollbar mb-10 ml-[50px] w-1/2 cursor-ns-resize overflow-y-scroll py-44 pl-24 pr-32"
    >
        <h6 class="mt-14 text-base font-semibold">Penyelesaian</h6>
        <br />
        <p>
            {{ $this->questionsParagraph }}
        </p>
        <div class="mx-auto mt-[48px] flex w-[300px] flex-wrap gap-5">
            <label
                for="test1"
                class="flex h-[130px] w-[130px] cursor-pointer items-center justify-center overflow-hidden rounded-2xl bg-white shadow-lg has-[:checked]:border has-[:checked]:border-[#3F79C5] has-[:checked]:bg-[#E6F1FF]"
            >
                <input type="radio" name="test" id="test1" class="hidden" />
                <div
                    class="h-1/2 w-1/2 bg-cover"
                    style="
                        background-image: url('/images/quantitative/quantitative-choice.png');
                    "
                ></div>
            </label>
            <label
                for="test2"
                class="flex h-[130px] w-[130px] cursor-pointer items-center justify-center overflow-hidden rounded-2xl bg-white shadow-lg has-[:checked]:border has-[:checked]:border-[#3F79C5] has-[:checked]:bg-[#E6F1FF]"
            >
                <input type="radio" name="test" id="test2" class="hidden" />
                <div
                    class="h-1/2 w-1/2 bg-cover"
                    style="
                        background-image: url('/images/quantitative/quantitative-choice.png');
                    "
                ></div>
            </label>
            <label
                for="test3"
                class="flex h-[130px] w-[130px] cursor-pointer items-center justify-center overflow-hidden rounded-2xl bg-white shadow-lg has-[:checked]:border has-[:checked]:border-[#3F79C5] has-[:checked]:bg-[#E6F1FF]"
            >
                <input type="radio" name="test" id="test3" class="hidden" />
                <div
                    class="h-1/2 w-1/2 bg-cover"
                    style="
                        background-image: url('/images/quantitative/quantitative-choice.png');
                    "
                ></div>
            </label>
            <label
                for="test4"
                class="flex h-[130px] w-[130px] cursor-pointer items-center justify-center overflow-hidden rounded-2xl bg-white shadow-lg has-[:checked]:border has-[:checked]:border-[#3F79C5] has-[:checked]:bg-[#E6F1FF]"
            >
                <input type="radio" name="test" id="test4" class="hidden" />
                <div
                    class="h-1/2 w-1/2 bg-cover"
                    style="
                        background-image: url('/images/quantitative/quantitative-choice.png');
                    "
                ></div>
            </label>
        </div>
    </article>

    <div
        class="fixed bottom-0 flex h-[100px] w-full flex-wrap items-center justify-between border-t border-neutral-200 bg-white px-[42px]"
    >
        <button
            class="has-[:disabled]: rounded-lg bg-gray-200 px-[16px] py-[14px] text-[15px] font-semibold"
            wire:click="previous"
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

                            <x-icon-check class="text-blue-500" />
                        </li>
                    @endforeach
                </ul>

                <button
                    class="flex w-full items-center justify-between px-4 py-3.5"
                    x-on:click="isDropdownOpen = !isDropdownOpen"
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
            class="rounded-lg bg-blue-ui px-4 py-[14px] text-[15px] font-semibold text-white"
            wire:click="next"
        >
            Selanjutnya
        </button>
    </div>
</section>
