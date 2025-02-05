<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.authentication')] class extends Component {
    //
};
?>

<div class="grid h-full place-items-center">
    <div class="mx-auto my-28 flex w-[400px] flex-col gap-12">
        <h1 class="text-3xl font-bold">Email Terkirim</h1>
        <p>
            Tautan untuk mereset kata sandi telah dikirim ke email Anda. Silakan cek email Anda untuk instruksi lebih
            lanjut.
        </p>
        <x-buttons.primary-button
            class="w-full bg-blue-ui px-4 py-[14px] text-sm text-white"
            href="/login"
            wire:navigate
        >
            {{ __('Kembali ke Login') }}
        </x-buttons.primary-button>
    </div>
    {{--
        <div class="fixed bottom-8 flex">
        <div class="fixed bottom-5 right-10">
        <livewire:components.need-help-button />
        </div>
        </div>
    --}}
</div>
