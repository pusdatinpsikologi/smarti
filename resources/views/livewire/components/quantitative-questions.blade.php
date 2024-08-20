<section class="flex w-full flex-nowrap gap-0">
    <article class="w-full pl-12 pr-24 pt-28">
        <h5
            class="w-fit rounded-full border border-badge-blue px-3.5 py-2.5 text-xs text-badge-blue"
        >
            Quantitative
        </h5>
        <br />
        <div class="ml-10 mt-[42px] h-[375px] w-full">
            <div
                class="h-full w-full bg-contain bg-center bg-no-repeat"
                style="
                    background-image: url({{ $this->allQuestions[$this->questionAt - 1]->description }});
                "
            ></div>
        </div>
    </article>

    <article class="mb-10 w-full pl-24 pr-32 pt-28">
        <h6 class="mt-14 text-base font-semibold">Penyelesaian</h6>
        <br />
        <p>
            {{ $this->questionInfo->instructions }}
        </p>
        <input
            type="number"
            name="answer"
            id="answer"
            class="mt-5 w-full rounded-lg border-black/25"
        />
    </article>
</section>
