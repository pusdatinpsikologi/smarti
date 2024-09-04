<section class="flex w-full items-center justify-center pt-24">
    {{--
        <div class="flex w-full flex-col items-center gap-x-14 px-36">
        <blockquote class="w-full flex-1 text-gray-800">
        <h5 class="text-base font-semibold">Instruksi</h5>
        <br />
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
        <menu
        x-data="{ isLiked: false, isDisliked: false }"
        class="w-full space-y-5"
        >
        <h6 class="w-full text-right">
        <span class="inline-block w-1/5 text-center">Disukai</span>
        <span class="inline-block w-1/5 text-center">
        Tidak Disukai
        </span>
        </h6>
        
        @foreach ($questionsLists[$this->questionAt - 1]->choices as $key => $choice)
        <li
        class="grid select-none grid-cols-5 divide-x overflow-hidden rounded-xl border text-gray-800"
        >
        <p class="col-span-3 px-5 py-2.5">
        {{ $choice->description }}
        </p>
        <label
        for="__{{ $choice->id }}"
        class="col-span-1 grid cursor-pointer place-items-center bg-white has-[:checked]:bg-blue-100"
        >
        <input
        id="__{{ $choice->id }}"
        name="like"
        type="radio"
        x-on:change="isLiked = '{{ $choice->id }}'"
        x-bind:disabled="isDisliked === '{{ $choice->id }}'"
        />
        </label>
        <label
        for="{{ $choice->id }}__"
        class="col-span-1 grid cursor-pointer place-items-center bg-white has-[:checked]:bg-red-100"
        >
        <input
        id="{{ $choice->id }}__"
        name="dislike"
        type="radio"
        x-on:change="isDisliked = '{{ $choice->id }}'"
        x-bind:disabled="isLiked === '{{ $choice->id }}'"
        />
        </label>
        </li>
        @endforeach
        </menu>
        </div>
    --}}
    <section class="w-full bg-[#F7FBFF] px-16">
        <blockquote class="mt-52 max-w-[500px] flex-1 text-gray-800">
            <h6 class="text-base font-semibold">Instruksi</h6>
            <br />
            {{-- instruction --}}
            <p class="text-base font-normal">
                Instruksi Pilih angka 1-6 mengenai seberapa suka dan yakin Anda
                untuk melakukan aktivitas-aktivitas berikut ini:
            </p>
        </blockquote>
        {{-- indicator --}}
        <div class="mb-2 flex w-full select-none flex-col items-end text-[15px]">
            <div class="mx-6 flex gap-x-[50px] pb-[13px] font-normal text-[#1F2937]">
                <p class="text-center">
                    Seberapa
                    <b class="text-[#0369A1]">Suka</b>
                    <br />
                    Anda dengan aktivitas ini
                </p>
                <p class="text-center">
                    Seberapa
                    <b class="text-[#16A34A]">Yakin</b>
                    <br />
                    Anda dengan aktivitas ini
                </p>
            </div>
            <div class="flex font-[400] text-white">
                <div class="flex gap-x-[25px] rounded-l-xl bg-[#0369A1] px-[25px] py-1">
                    <p>1</p>
                    <p>2</p>
                    <p>3</p>
                    <p>4</p>
                    <p>5</p>
                    <p>6</p>
                </div>
                <div class="flex gap-x-[25px] rounded-r-xl bg-[#16A34A] px-[25px] py-1">
                    <p>1</p>
                    <p>2</p>
                    <p>3</p>
                    <p>4</p>
                    <p>5</p>
                    <p>6</p>
                </div>
            </div>
        </div>

        <section class="flex w-full gap-x-[97px] pb-[150px]">
            <div class="w-[150px h-10">
                <h3 class="mb-[6px] text-base font-semibold text-[#374151]">
                    Ketentuan
                </h3>
                <ol class="text-[12px]">
                    <li>1 = Sangat Tidak Suka/Yakin</li>
                    <li>2 = Tidak Suka / Yakin</li>
                    <li>3 = Agak Tidak Suka / Yakin</li>
                    <li>4 = Agak Suka / Yakin</li>
                    <li>5 = Suka / Yakin</li>
                    <li>6 = Sangat Suka / Yakin</li>
                </ol>
            </div>
            {{-- choice container --}}
            <div class="min-w-0 flex-1">
                @foreach ($this->questionsLists[$this->questionAt - 1]->choices as $item)
                    <div class="mb-2 flex overflow-hidden rounded-xl border">
                        <div
                            class="thin-scrollbar z-30 flex-1 select-none overflow-x-scroll whitespace-nowrap px-[20px] py-[10px] text-[14px]">
                            {{ $item->description }}
                        </div>
                        <div class="flex w-[455px]">
                            <label for="radio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                class="flex h-full flex-1 items-center gap-x-[19px] border-x bg-[#EDF6FF] px-[16px]">
                                <input type="radio"
                                    name="radio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="1" />
                                <input type="radio"
                                    name="radio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="2" />
                                <input type="radio"
                                    name="radio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="3" />
                                <input type="radio"
                                    name="radio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="4" />
                                <input type="radio"
                                    name="radio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="5" />
                                <input type="radio"
                                    name="radio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="6" />
                            </label>

                            <label for="wadio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                class="flex h-full flex-1 items-center gap-x-[19px] bg-[#E9FFF1] px-[16px]">
                                <input type="radio"
                                    name="wadio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="1" />
                                <input type="radio"
                                    name="wadio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="2" />
                                <input type="radio"
                                    name="wadio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="3" />
                                <input type="radio"
                                    name="wadio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="4" />
                                <input type="radio"
                                    name="wadio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="5" />
                                <input type="radio"
                                    name="wadio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="6" />
                            </label>
                        </div>
                    </div>
                @endforeach

                {{-- @for ($i = 0; $i <= 6; $i++)
                    <div class="mb-2 flex overflow-hidden rounded-xl border">
                        <div
                            class="thin-scrollbar z-30 flex-1 select-none overflow-x-scroll whitespace-nowrap px-[20px] py-[10px] text-[14px]"
                        >
                            Lorem ipsum dolor, sit amet consectetur adipisicing
                            elit
                        </div>
                        <div class="flex w-[455px]">
                            <label
                                for="radio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                class="flex h-full flex-1 items-center gap-x-[19px] border-x bg-[#EDF6FF] px-[16px]"
                            >
                                <input
                                    type="radio"
                                    name="radio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="1"
                                />
                                <input
                                    type="radio"
                                    name="radio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="2"
                                />
                                <input
                                    type="radio"
                                    name="radio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="3"
                                />
                                <input
                                    type="radio"
                                    name="radio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="4"
                                />
                                <input
                                    type="radio"
                                    name="radio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="5"
                                />
                                <input
                                    type="radio"
                                    name="radio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="6"
                                />
                            </label>

                            <label
                                for="wadio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                class="flex h-full flex-1 items-center gap-x-[19px] bg-[#E9FFF1] px-[16px]"
                            >
                                <input
                                    type="radio"
                                    name="wadio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="1"
                                />
                                <input
                                    type="radio"
                                    name="wadio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="2"
                                />
                                <input
                                    type="radio"
                                    name="wadio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="3"
                                />
                                <input
                                    type="radio"
                                    name="wadio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="4"
                                />
                                <input
                                    type="radio"
                                    name="wadio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="5"
                                />
                                <input
                                    type="radio"
                                    name="wadio-{{ $this->questionsLists[$this->questionAt - 1]->order }}"
                                    id="6"
                                />
                            </label>
                        </div>
                    </div>
                @endfor --}}
            </div>
        </section>
    </section>

    <div
        class="fixed bottom-0 z-50 flex h-[100px] w-full flex-wrap items-center justify-between border-t border-neutral-200 bg-white px-[42px]">
        <button
            class="rounded-lg bg-blue-ui px-[16px] py-[14px] text-[15px] font-semibold text-white disabled:bg-gray-200 disabled:text-current"
            wire:click="previous">
            Sebelumnya
        </button>
        <fieldset class="text-center">
            <p class="mb-[10px] text-sm font-semibold">
                Total soal {{ $this->totalQuestions ?? '' }}
            </p>

            <article x-data="{ isDropdownOpen: false }"
                class="relative min-w-40 cursor-pointer rounded-lg border border-gray-200 bg-none font-medium shadow-text-input">
                <ul x-data="{ selectedQuestion: {{ $this->questionAt }} }" x-show="isDropdownOpen"
                    class="absolute bottom-full left-0 z-20 max-h-[232px] w-[200%] -translate-y-2 overflow-x-scroll rounded-xl border border-gray-200 bg-white p-2 shadow-dropdown">
                    @foreach ($this->questionsLists as $item)
                        <li wire:click="selectQuestion({{ $item->order }})" x-on:click="isDropdownOpen = false"
                            class="flex w-full items-center justify-between rounded-lg p-2 px-3 py-2 text-left hover:bg-gray-100">
                            <p class="text-sm font-medium tracking-[0.5%]">
                                Soal ke {{ $item->order }}
                            </p>

                            @if ($this->findAnswerByQuestionId($item->id) != false)
                                <x-icon-check class="text-blue-500" />
                            @endif
                        </li>
                    @endforeach
                </ul>

                <button class="flex w-full items-center justify-between px-4 py-3.5"
                    x-on:click="isDropdownOpen = !isDropdownOpen" x-bind:disabled="!isDescriptionDisplayedProperly">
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
            wire:click="next" x-bind:disabled="!isDescriptionDisplayedProperly">
            Selanjutnya
        </button>
    </div>
</section>
