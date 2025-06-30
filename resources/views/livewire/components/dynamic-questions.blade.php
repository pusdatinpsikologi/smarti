<div class="flex w-full items-center justify-center">
    <div class="flex w-full flex-col items-center px-20">
        @if ($this->question->type === 'Skala Likert' || $this->question->type === 'Most-Least')
            <div class="grid w-full grid-cols-2 gap-10">
                <div class="my-auto flex-1">
                    @if ($this->question->description === 'Tidak Tersedia' && $this->question->instruction_description !== '')
                        {!! $this->question->instruction_description !!}
                    @else
                        {!! $this->question->description !!}
                    @endif
                </div>

                @if ($this->question->type === 'Skala Likert')
                    <div class="flex flex-1 flex-col gap-1">
                        <div class="flex w-full flex-col gap-2 text-[15px]">
                            <div>
                                <p class="font-semibold">
                                    {{ $this->question->settings->level_description->{'1'}->name }}
                                </p>
                            </div>
                            <div class="flex w-full justify-end">
                                <div class="flex flex-1 gap-4 rounded-xl bg-[#0369A1] px-5 py-1 text-white">
                                    @if ($this->question->settings->scale_on_row)
                                        @foreach ($this->question->settings->scale_description as $key => $scale)
                                            <div class="flex flex-1 items-center justify-center">{{ $key }}</div>
                                        @endforeach
                                    @endif

                                    @if ($this->question->settings->scale_on_table)
                                        @foreach ($this->question->settings->scale_description as $key => $scale)
                                            <div class="flex flex-1 items-center justify-center">
                                                {{ $scale->name }}
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                            @if ($this->question->settings->scale_on_row)
                                <div class="flex w-full justify-between">
                                    <div class="flex w-full flex-1 justify-between gap-4">
                                        @php
                                            $scale_description_length = count((array) $this->question->settings->scale_description);
                                        @endphp

                                        @foreach ($this->question->settings->scale_description as $key => $scale)
                                            <span class="text-black-ui">
                                                @if ($loop->first || $loop->iteration === $scale_description_length)
                                                    {{ $scale->name }}
                                                @endif
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="mb-2 flex w-full rounded-xl border">
                            <div class="flex w-full bg-[#EDF6FF] px-4 py-[10px]">
                                <div class="flex w-full flex-1 justify-between">
                                    @foreach ($this->question->settings->scale_description as $index => $scale)
                                        <div
                                            class="flex flex-1 items-center justify-center"
                                            wire:key="{{ $currentQuestionId . '-' . $index }}"
                                        >
                                            <input
                                                type="radio"
                                                class="h-6 w-6 cursor-pointer"
                                                id="scale-{{ $index }}"
                                                name="like[{{ $currentQuestionId }}]"
                                                value="{{ $index }}"
                                                wire:model.live="likert_scale"
                                            />
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($this->question->type === 'Most-Least')
                    <div class="space-y-5 p-5">
                        <h6 class="w-full text-right text-sm">
                            <span class="inline-block w-1/5 text-center">{{ $this->question->settings->most }}</span>
                            <span class="inline-block w-1/5 text-center">{{ $this->question->settings->least }}</span>
                        </h6>

                        @foreach ($this->question->choices->items as $key => $choice)
                            <li
                                wire:key="choice-{{ $choice->id }}"
                                class="grid select-none grid-cols-5 divide-x overflow-hidden rounded-xl border text-sm text-gray-800"
                            >
                                <div class="col-span-3 bg-white px-5 py-2.5">
                                    {!! $choice->text !!}
                                </div>

                                <label
                                    for="most-{{ $choice->id }}"
                                    class="col-span-1 grid cursor-pointer place-items-center bg-blue-100 has-[:disabled]:cursor-not-allowed"
                                >
                                    <input
                                        type="radio"
                                        name="most_least.{{ $choice->id }}"
                                        id="most-{{ $choice->id }}"
                                        value="0"
                                        wire:model.live="most_least.{{ $choice->item_code }}"
                                        class="h-6 w-6 cursor-pointer"
                                    />
                                </label>

                                <label
                                    for="least-{{ $choice->id }}"
                                    class="col-span-1 grid cursor-pointer place-items-center bg-red-100 has-[:disabled]:cursor-not-allowed"
                                >
                                    <input
                                        type="radio"
                                        name="most_least.{{ $choice->id }}"
                                        id="least-{{ $choice->id }}"
                                        value="1"
                                        wire:model.live="most_least.{{ $choice->item_code }}"
                                        class="h-6 w-6 cursor-pointer"
                                    />
                                </label>
                            </li>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if ($this->question->type === 'Pilihan Ganda' || $this->question->type === 'Essay')
            <div class="flex w-[60%] flex-col gap-4 text-center">
                {!! $this->question->description !!}

                @if ($this->question->attachment !== null)
                    <div class="m-auto">
                        <img
                            src="{{ $this->question->attachment }}"
                            alt="Image Question"
                            class="h-full w-48 rounded-lg"
                        />
                    </div>
                @endif

                @if ($this->question->type === 'Essay')
                    @php
                        $ellipsis_count = substr_count($this->question->description, '...');
                    @endphp

                    @if ($ellipsis_count > 0)
                        <div class="flex gap-2">
                            @for ($i = 0; $i < $ellipsis_count; $i++)
                                <x-forms.text-input
                                    id="multiple_essay.{{ $i }}"
                                    wire:model.live="multiple_essay.{{ $i }}"
                                    type="text"
                                    id="{{ $i }}"
                                />
                            @endfor
                        </div>
                    @else
                        <textarea
                            id="another-technical-problem"
                            class="h-[120px] rounded-lg border border-soft-grey"
                            wire:model.live="essay"
                        ></textarea>
                    @endif
                @endif

                @if ($this->question->type === 'Pilihan Ganda')
                    @foreach ($question->choices->items as $choice)
                        <label
                            for="{{ $choice->id }}"
                            wire:key="{{ $choice->id }}"
                            class="group flex w-full shrink-0 select-none items-center gap-x-[20px] rounded-lg border px-3 py-[10px] transition-all duration-100 has-[:checked]:bg-[#C7E7FF]"
                        >
                            <div
                                class="grid h-5 min-h-5 w-5 min-w-5 place-items-center rounded border bg-white group-has-[:checked]:border-badge-blue group-has-[:checked]:bg-badge-blue"
                            >
                                <x-icon-check class="h-full w-full text-white" />
                            </div>
                            @if ($choice->text !== null)
                                <input
                                    type="radio"
                                    name="{{ $choice->id }}"
                                    id="{{ $choice->id }}"
                                    wire:model.live="multiple_choice"
                                    value="{{ $choice->text }}"
                                    class="hidden"
                                    {{ ($this->multiple_choice == $choice->text) !== null ? 'checked' : '' }}
                                />
                                {{ $choice->text }}
                            @endif

                            @if ($choice->image_url !== null)
                                <input
                                    type="radio"
                                    name="{{ $choice->id }}"
                                    id="{{ $choice->id }}"
                                    wire:model.live="multiple_choice"
                                    value="{{ $choice->image_url }}"
                                    class="hidden"
                                    {{ ($this->multiple_choice == $choice->image_url) !== null ? 'checked' : '' }}
                                />
                                <img
                                    src="{{ $choice->image_url }}"
                                    class="h-24 w-24 rounded-lg object-contain object-center"
                                    alt="Image Options"
                                />
                            @endif
                        </label>
                    @endforeach
                @endif
            </div>
        @endif

        @if ($this->question->type === 'Pilihan Ganda Bacaan')
            <div class="flex max-h-[500px] w-[60%] flex-col gap-4 overflow-y-auto">
                <p class="font-semibold">Judul Bacaan: {{ $question->literature_title }}</p>
                <p class="font-semibold">Bacaan: {!! $question->literature_content !!}</p>
                {!! $this->question->description !!}

                @foreach ($question->choices->items as $choice)
                    <label
                        for="{{ $choice->id }}"
                        wire:key="{{ $choice->id }}"
                        class="group flex w-full shrink-0 select-none items-center gap-x-[20px] rounded-lg border px-3 py-[10px] transition-all duration-100 has-[:checked]:bg-[#C7E7FF]"
                    >
                        <div
                            class="grid h-5 min-h-5 w-5 min-w-5 place-items-center rounded border bg-white group-has-[:checked]:border-badge-blue group-has-[:checked]:bg-badge-blue"
                        >
                            <x-icon-check class="h-full w-full text-white" />
                        </div>
                        <input
                            type="radio"
                            name="{{ $choice->id }}"
                            id="{{ $choice->id }}"
                            wire:model.live="multiple_choice"
                            value="{{ $choice->text }}"
                            class="hidden"
                            {{ ($this->multiple_choice == $choice->text) !== null ? 'checked' : '' }}
                        />
                        {{ $choice->text }}
                    </label>
                @endforeach
            </div>
        @endif

        @if ($this->question->type === 'Multi Pick')
            <div
                class="{{ $this->checkbox === true ? 'max-h-[500px]' : '' }} flex w-[70%] flex-col gap-5 overflow-y-auto p-4"
            >
                @if ($this->question->instruction_description !== '')
                    {!! $this->question->instruction_description !!}
                @endif

                @php
                    $items = $this->question->choices->items[0];
                @endphp

                <div class="flex gap-8">
                    @if (empty($items->radio_option))
                        <div class="my-auto">
                            <input
                                wire:model.live="checkbox"
                                id="checkbox"
                                type="checkbox"
                                class="h-5 w-5 cursor-pointer rounded accent-blue-ui disabled:cursor-not-allowed"
                            />
                        </div>
                    @endif

                    <div class="w-[80%]">
                        {!! $items->text !!}
                    </div>

                    @if (! empty($items->radio_option))
                        <div class="my-auto w-full">
                            <div class="grid select-none grid-cols-2">
                                <span class="text-center">{{ $items->radio_option[0] }}</span>
                                <span class="text-center">{{ $items->radio_option[1] }}</span>
                            </div>

                            <div
                                class="grid h-10 select-none grid-cols-2 divide-x overflow-hidden rounded-xl border text-sm text-gray-800"
                            >
                                <div class="flex items-center justify-center">
                                    <input
                                        type="radio"
                                        class="h-6 w-6 cursor-pointer"
                                        id="my-self"
                                        name="checkbox_options[{{ $currentQuestionId }}]"
                                        value="{{ $items->radio_option[0] }}"
                                        wire:model.live="checkbox_options"
                                    />
                                </div>
                                <div class="flex items-center justify-center">
                                    <input
                                        type="radio"
                                        class="h-6 w-6 cursor-pointer"
                                        id="others"
                                        name="checkbox_options[{{ $currentQuestionId }}]"
                                        value="{{ $items->radio_option[1] }}"
                                        wire:model.live="checkbox_options"
                                    />
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                @if (($this->checkbox === true || strtolower($this->checkbox_options) === 'ya') && ! empty($items->subquestions))
                    @foreach ($items->subquestions as $subquestion)
                        <div class="flex gap-2">
                            <div class="flex flex-col gap-5">
                                @if ($subquestion->mode === 'Pilihan Tunggal')
                                    <div class="w-full">
                                        {!! $subquestion->text !!}
                                    </div>

                                    <div class="flex gap-4">
                                        <div>
                                            <input
                                                type="radio"
                                                class="h-6 w-6 cursor-pointer"
                                                id="my-self"
                                                name="radio_confirmation[{{ $currentQuestionId }}]"
                                                value="{{ $subquestion->options[0]->text }}"
                                                wire:model.live="radio_confirmation"
                                            />
                                            {{ $subquestion->options[0]->text }}
                                        </div>

                                        <div>
                                            <input
                                                type="radio"
                                                class="h-6 w-6 cursor-pointer"
                                                id="my-self"
                                                name="radio_confirmation[{{ $currentQuestionId }}]"
                                                value="{{ $subquestion->options[1]->text }}"
                                                wire:model.live="radio_confirmation"
                                            />
                                            {{ $subquestion->options[1]->text }}
                                        </div>
                                    </div>
                                @endif

                                @if ($subquestion->mode === 'Pilihan Lebih dari satu' && strtolower($this->radio_confirmation) === 'ya')
                                    <div class="w-full">
                                        {!! $subquestion->text !!}
                                    </div>

                                    <div class="flex flex-col gap-4">
                                        @foreach ($subquestion->options as $key => $option)
                                            <div wire:key="{{ $key }}" class="flex gap-2">
                                                <input
                                                    type="checkbox"
                                                    class="my-auto h-5 w-5 cursor-pointer rounded accent-blue-ui disabled:cursor-not-allowed"
                                                    name="multiple_checkbox{{ $key }}"
                                                    id="multiple_checkbox{{ $key }}"
                                                    value="{{ $option->text }}"
                                                    wire:model.live="multiple_checkbox"
                                                />
                                                <div class="my-auto">
                                                    {{ $option->text }}
                                                </div>

                                                @if ($loop->last && str_contains(strtolower($option->text), 'lainnya'))
                                                    <x-forms.text-input
                                                        type="text"
                                                        id="other_options"
                                                        name="other_options"
                                                        wire:model="other_options"
                                                    />
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        @endif

        <div
            class="fixed bottom-0 z-20 flex h-[100px] w-full flex-wrap items-center justify-between border-t border-neutral-200 bg-white px-[42px]"
        >
            <button
                class="rounded-lg bg-soft-blue px-[16px] py-[14px] text-[15px] font-semibold disabled:cursor-not-allowed disabled:bg-gray-200"
                wire:click="moveToPreviousQuestion"
                {{ $this->questionAt === 1 || ! $this->is_back_to_previous_question ? 'disabled' : '' }}
            >
                Sebelumnya
            </button>
            <fieldset class="text-center">
                <p class="mb-[10px] text-sm font-semibold">Total soal {{ $this->totalQuestions ?? '' }}</p>

                <livewire:components.selectbox-questions :questions="$questionList" :question-at="$questionAt" />
            </fieldset>

            <x-buttons.primary-button
                type="button"
                wire:loading.attr="disabled"
                class="rounded-lg bg-blue-ui px-4 py-[14px] text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
                wire:click="{{$this->questionAt === $this->totalQuestions ? 'submit' : 'moveToNextQuestion'}}"
                :disabled="!$this->allInputsFilled"
            >
                {{ $this->questionAt === $this->totalQuestions ? 'Submit' : 'Selanjutnya' }}
            </x-buttons.primary-button>
        </div>

        <div
            wire:show="isModalOpen"
            wire:cloak
            class="fixed bottom-0 left-0 right-0 top-0 z-40 flex h-screen w-full items-center justify-center bg-black/40 backdrop-blur-md"
        >
            <div
                class="rouded-xl flex w-1/3 flex-col gap-2 rounded-xl bg-white px-[50px] py-10 text-center"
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

    @script
        <script>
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
</div>
