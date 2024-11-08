<div class="flex w-full items-center justify-center pt-24">
    <div class="flex w-full flex-col items-center gap-x-14 px-36">
        <blockquote class="w-full flex-1 text-gray-800">
            <br />
            <div id="instruction" class="space-y-5"></div>
            <div class="hidden">
                {{ $this->question->description }}
            </div>
        </blockquote>
        <menu
            x-data="{
                isLiked: false,
                isDisliked: false,
                likedAndDisliked: @entangle('likedAndDisliked'),
            }"
            class="w-full max-w-screen-xl space-y-5"
        >
            <h6 class="w-full text-right">
                <span class="inline-block w-1/5 text-center">Disukai</span>
                <span class="inline-block w-1/5 text-center">Tidak Disukai</span>
            </h6>

            @foreach ($this->question->choices->items as $key => $choice)
                <li class="grid select-none grid-cols-5 divide-x overflow-hidden rounded-xl border text-gray-800">
                    <p class="col-span-3 px-5 py-2.5">
                        {{ $choice->text }}
                    </p>

                    <label
                        for="__{{ $choice->id }}"
                        class="col-span-1 grid cursor-pointer place-items-center bg-white has-[:disabled]:cursor-not-allowed has-[:checked]:bg-blue-100 has-[:disabled]:opacity-50"
                    >
                        <input
                            id="__{{ $choice->id }}"
                            wire:model="selectedLike"
                            name="like"
                            type="radio"
                            x-on:change="isLiked = '{{ $choice->id }}'"
                            x-bind:disabled="isDisliked === '{{ $choice->id }}'"
                            value="{{ json_encode($choice) }}"
                        />
                    </label>
                    <label
                        for="{{ $choice->id }}__"
                        class="col-span-1 grid cursor-pointer place-items-center bg-white has-[:disabled]:cursor-not-allowed has-[:checked]:bg-red-100 has-[:disabled]:opacity-50"
                    >
                        <input
                            id="{{ $choice->id }}__"
                            wire:model="selectedDislike"
                            name="dislike"
                            type="radio"
                            x-on:change="isDisliked = '{{ $choice->id }}'"
                            x-bind:disabled="isLiked === '{{ $choice->id }}'"
                            value="{{ json_encode($choice) }}"
                        />
                    </label>
                </li>
            @endforeach
        </menu>
    </div>

    <div
        class="fixed bottom-0 z-50 flex h-[100px] w-full flex-wrap items-center justify-between border-t border-neutral-200 bg-white px-[42px]"
    >
        <button
            class="rounded-lg bg-blue-ui px-[16px] py-[14px] text-[15px] font-semibold text-white disabled:bg-gray-200 disabled:text-current"
            wire:click="moveToPreviousQuestion"
        >
            Sebelumnya
        </button>
        <fieldset class="text-center">
            <p class="mb-[10px] text-sm font-semibold">Total soal {{ $this->totalQuestions ?? '' }}</p>

            <livewire:components.selectbox-questions :questions="$questionList" :question-at="$questionAt" />
        </fieldset>
        <button
            class="rounded-lg bg-blue-ui px-4 py-[14px] text-[15px] font-semibold text-white disabled:bg-gray-200 disabled:text-current"
            wire:click="moveToNextQuestion"
        >
            Selanjutnya
        </button>
    </div>
</div>
