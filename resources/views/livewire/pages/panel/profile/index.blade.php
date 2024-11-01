<?php

use Livewire\Attributes\Layout;

use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component {
    public function boot()
    {
    }

    public function mount()
    {
    }

    public function goToEditPage()
    {
        $this->redirectRoute('profile/edit', navigate: true);
    }
}; ?>

<div class="p-8">
    <div class="bottom-0">
        <x-buttons.primary-button type="button" wire:click="goToEditPage" class="p-2 text-white">
            Edit Data Profile
        </x-buttons.primary-button>
    </div>
</div>
