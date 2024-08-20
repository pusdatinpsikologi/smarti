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

    <article class="mb-10 w-full pl-24 pr-12 pt-28">
        <h6 class="mt-14 text-base font-semibold">Penyelesaian</h6>
        <br />
        <p>
            {{ $this->questionInfo->instructions }}
            Pilih bentuk yang sesuai, untuk mengisi kolom kosong pada gambar
            sebelah kiri
        </p>
        <div class="mx-auto mt-[48px] flex w-[300px] flex-wrap gap-5">
            <label
                for="test1"
                class="z-10 flex h-[130px] w-[130px] items-center justify-center overflow-hidden rounded-2xl bg-white shadow-lg has-[:checked]:border has-[:checked]:border-[#3F79C5] has-[:checked]:bg-[#E6F1FF]"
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
                class="z-10 flex h-[130px] w-[130px] items-center justify-center overflow-hidden rounded-2xl bg-white shadow-lg has-[:checked]:border has-[:checked]:border-[#3F79C5] has-[:checked]:bg-[#E6F1FF]"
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
                class="z-10 flex h-[130px] w-[130px] items-center justify-center overflow-hidden rounded-2xl bg-white shadow-lg has-[:checked]:border has-[:checked]:border-[#3F79C5] has-[:checked]:bg-[#E6F1FF]"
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
                class="z-10 flex h-[130px] w-[130px] items-center justify-center overflow-hidden rounded-2xl bg-white shadow-lg has-[:checked]:border has-[:checked]:border-[#3F79C5] has-[:checked]:bg-[#E6F1FF]"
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
</section>
