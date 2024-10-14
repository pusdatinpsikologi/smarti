<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app')] class extends Component {
    public $breadcrumbs = [];
    public $image;

    public function mount()
    {
        $this->breadcrumbs = [
            (object) [
                'name' => 'Tes',
                'icon' => 'file-text',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Tambah Tes',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
    }
}; ?>

<div class="flex h-screen w-full flex-col gap-y-10 overflow-y-auto pl-9 pr-[56px]">
    <div class="pt-9">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
        <h1 class="mt-3 text-3xl font-bold">Kategori Tes Baru</h1>
    </div>

    {{-- project name --}}
    <div class="w-full">
        <p class="mb-[10px]" wire:click="debug">Nama Tes</p>
        <input
            type="text"
            name=""
            id=""
            value="Tes Intelligence (IQ)"
            style="border-width: 0 0 1px"
            class="w-full border border-[#E4E4E4] bg-transparent text-[30px] font-bold text-blue-ui outline-0 focus:outline-0 focus:ring-0"
            placeholder="Test Name..."
        />
    </div>
    {{-- upload cover img --}}
    <div class="w-full">
        <p class="mb-[30px] text-lg font-semibold">Upload Cover Photo</p>
        <div class="">
            <livewire:components.image-uploader :image="$image" />
        </div>
    </div>
</div>
