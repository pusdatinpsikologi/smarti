<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.confirmation')] class extends Component {
    public function mount($id)
    {
    }
}; ?>

<section class="flex flex-wrap justify-between gap-10 p-6">
    <blockquote class="w-full">
        <hgroup class="inline-flex items-center gap-x-4">
            <div class="inline-flex items-center gap-x-2.5 text-blue-ui">
                <x-icon-clipboard />
                <span class="text-sm font-medium">Tes Anda</span>
            </div>
            <x-icon-chevron-right />
            <span class="text-black-ui">Tes Intelegensi (IQ)</span>
        </hgroup>

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">
            Persiapan Tes
        </h2>
    </blockquote>

    <article class="basis-5/12">
        
    </article>

    <article class="basis-6/12">
        
    </article>
</section>
