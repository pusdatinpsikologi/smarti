<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout("layouts.authentication")] class extends Component {
    //
};
?>

<div class="h-full grid place-items-center">
    <form action="{{ route("login") }}" class="flex flex-col gap-12 w-[400px] mx-auto my-28">
        <h1 class="text-3xl font-bold">Email Terkirim</h1>
        <p>Tautan untuk mereset kata sandi telah dikirim ke email Anda. Silakan cek email Anda untuk instruksi lebih lanjut.</p>
        <livewire:components.preline-button name="Kembali ke Login" type="submit" />
    </form>
    <div class="fixed bottom-8 flex">
        <div class="fixed bottom-5 right-10">
            <livewire:components.need-help-button />
        </div>
    </div>
</div>
