<div class="flex w-full flex-nowrap gap-0">
    <div class="m-auto w-full">
        <div class="relative bottom-28 left-10">
            <x-badge name="Induction" class="w-fit px-3.5 py-2.5 text-xs" />
        </div>
        <img src="{{ $this->question->attachment }}" alt="Induction question image" class="m-auto w-3/4" />
    </div>

    <div class="m-auto w-full pl-20 pr-10">
        <h6 class="mt-14 text-base font-semibold">Penyelesaian</h6>
        <br />
        <p class="select-none font-[400] text-[#1F2937]">
            {!! $this->question->description !!}
        </p>
        <div class="mx-auto mt-[48px] flex h-fit w-[450px] flex-wrap gap-5">
            @foreach ($this->question->choices->items as $choice)
                <label
                    for="induction-{{ $choice->id }}"
                    wire:key="{{ $choice->id }}"
                    class="flex h-[130px] w-[130px] cursor-pointer select-none items-center justify-center overflow-hidden rounded-2xl bg-white shadow-lg has-[:checked]:border has-[:checked]:border-[#3F79C5] has-[:checked]:bg-[#E6F1FF]"
                >
                    <input
                        type="radio"
                        name="induction"
                        id="induction-{{ $choice->id }}"
                        value="{{ explode('.', basename($choice->image_url))[0] }}"
                        wire:model.defer="selectedAnswer"
                        class="hidden"
                        {{ $this->selectedAnswer == explode('.', basename($choice->image_url))[0] ? 'checked' : '' }}
                    />
                    <img
                        src="{{ $choice->image_url }}"
                        class="h-1/2 w-1/2 object-contain object-center mix-blend-multiply"
                        alt="Induction Image Options"
                    />
                </label>
            @endforeach
        </div>
    </div>

    <div
        class="fixed bottom-0 flex h-[100px] w-full flex-wrap items-center justify-between border-t border-neutral-200 bg-white px-[42px]"
    >
        <button
            class="has-[:disabled]: rounded-lg bg-gray-200 px-[16px] py-[14px] text-[15px] font-semibold"
            wire:click="moveToPreviousQuestion"
        >
            Sebelumnya
        </button>

        <fieldset class="text-center">
            <p class="mb-[10px] text-sm font-semibold">Total soal {{ $this->totalQuestions ?? '' }}</p>

            <livewire:components.selectbox-questions :questions="$questionList" :question-at="$questionAt" />
        </fieldset>

        <x-buttons.primary-button
            type="button"
            class="rounded-lg bg-blue-ui px-4 py-[14px] text-[15px] font-semibold text-white"
            wire:click="{{$this->questionAt === $this->totalQuestions ? 'submit' : 'moveToNextQuestion'}}"
        >
            {{ $this->questionAt === $this->totalQuestions ? 'Submit' : 'Selanjutnya' }}
        </x-buttons.primary-button>
    </div>
</div>
