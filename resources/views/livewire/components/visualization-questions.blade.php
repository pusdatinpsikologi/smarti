<div class="flex w-full flex-nowrap gap-0 overflow-auto">
    <div class="m-auto w-full">
        <div class="absolute left-10 top-52">
            <x-badge name="Visualization" class="w-fit px-3.5 py-2.5 text-xs" />
        </div>
        <img src="{{ $this->question->attachment }}" alt="Visualization question image" class="m-auto w-1/4" />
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
                    for="visualization-{{ $choice->id }}"
                    wire:key="{{ $choice->id }}"
                    class="flex h-[130px] w-[130px] cursor-pointer select-none items-center justify-center overflow-hidden rounded-2xl bg-white shadow-lg has-[:checked]:border has-[:checked]:border-[#3F79C5] has-[:checked]:bg-[#E6F1FF]"
                >
                    <input
                        type="radio"
                        name="visualization"
                        id="visualization-{{ $choice->id }}"
                        value="{{ explode('.', basename($choice->image_url))[0] }}"
                        wire:model="selectedAnswer"
                        class="hidden"
                        {{ $this->selectedAnswer == explode('.', basename($choice->image_url))[0] ? 'checked' : '' }}
                    />
                    <img
                        src="{{ $choice->image_url }}"
                        class="h-3/4 w-3/4 object-contain object-center mix-blend-multiply"
                        alt="Visualization Image Options"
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

    <div x-data="{ isModalOpen: $wire.entangle('isModalOpen') }">
        <div
            x-show="isModalOpen"
            class="absolute bottom-0 left-0 right-0 top-0 z-40 flex h-screen w-full items-center justify-center bg-black/30 backdrop-blur-md"
        >
            <div
                class="rouded-xl flex flex-col items-center justify-center gap-5 rounded-xl bg-white px-[50px] py-10"
                onclick="event.stopPropagation()"
            >
                <p class="font-quicksand text-lg font-bold">
                    {{ __('Waktu sudah habis') }}
                </p>
                <x-buttons.primary-button
                    id="btn-fullscreen"
                    type="button"
                    :disabled="false"
                    wire:click="submit"
                    class="h-[46px] w-full rounded-md bg-blue-ui text-[15px] font-semibold text-white"
                >
                    {{ __('Simpan Jawaban') }}
                </x-buttons.primary-button>
            </div>
        </div>
    </div>
</div>
