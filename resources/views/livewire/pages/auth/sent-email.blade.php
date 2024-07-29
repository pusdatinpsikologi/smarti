<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.authentication')] class extends Component {
    //
};
?>

<div class="grid h-full place-items-center">
    <form
        action="{{ route('login') }}"
        class="mx-auto my-28 flex w-[400px] flex-col gap-12"
    >
        <h1 class="text-3xl font-bold">Email Terkirim</h1>
        <p>
            Tautan untuk mereset kata sandi telah dikirim ke email Anda. Silakan
            cek email Anda untuk instruksi lebih lanjut.
        </p>
        <x-primary-button class="w-full px-4 py-[14px] text-sm text-white">
            {{ __('Kembali ke Login') }}
        </x-primary-button>
    </form>
    <div class="fixed bottom-8 flex">
        <div class="fixed bottom-5 right-10">
            <livewire:components.need-help-button />
        </div>
    </div>
</div>
