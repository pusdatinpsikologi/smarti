<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component {
    public function mount($id)
    {
    }
}; ?>

<section class="grid grid-cols-12 gap-10 p-5">
    <blockquote class="col-span-12">
        <hgroup class="inline-flex items-center gap-x-4">
            <div class="inline-flex items-center gap-x-2.5 text-blue-ui">
                <x-icon-clipboard />
                <span class="text-sm font-medium">Tes Anda</span>
            </div>
            <x-icon-chevron-right />
            <span class="text-black-ui">Detil</span>
        </hgroup>

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">
            Tes Intelegensi (IQ)
        </h2>
    </blockquote>

    <article class="col-span-4">
        <figure class="overflow-clip rounded-xl">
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
    </article>

    <article class="col-span-8"></article>
</section>
