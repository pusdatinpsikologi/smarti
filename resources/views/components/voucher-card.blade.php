@props([
    'purchased_test',
])

<article
    class="mb-4 flex w-1/3 min-w-80 flex-1 max-w-80 cursor-pointer gap-4 overflow-clip rounded-xl border bg-white"
    wire:click="redirectToVoucherDetail('{{ $purchased_test->id }}')"
>
    <figure class="">
        <picture>
            <source
                media="(width >= 0px)"
                srcset="/images/test-thumbnail-test_intelegensi_(IQ).jpg"
            />
            <img
                src="/images/test-thumbnail-test_intelegensi_(IQ).jpg"
                alt="Thumbnail - Test Intelegensi (IQ)"
            />
        </picture>
    </figure>

    <menu>
        <h5></h5>
        <h6></h6>
        <dl>

        </dl>
        <hr>
        <button></button>
    </menu>
</article>
