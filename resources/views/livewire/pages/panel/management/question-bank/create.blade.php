<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    public $testType;
    public $breadcrumbs = [];
    public function boot()
    {
    }
    public function mount($type)
    {
        $this->testType = $type;
        $this->breadcrumbs = [
            (object) [
                'name' => 'Bank Soal',
                'icon' => 'user',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Tambah Soal',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/question-bank', navigate: true);
    }
}; ?>

<div class="flex h-screen w-full flex-col overflow-y-auto pl-8 pr-[56px] pb-5 first:py-8 ">
    {{-- title  & Breadcrumbs --}}
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
    <h2 class="font-quicksand text-3xl font-bold flex items-center gap-x-4 mt-[10px]">
        Buat Soal Baru <x-badge :name="'Tipe Soal: ' . $this->testType"
            class="text-blue-ui bg-[#DBEAFE] text-xs font-medium px-3 font-inter py-2" />
    </h2>
    <div class="w-[175px] flex flex-col" x-data="{ isDropdownOpen: false }">
        <p class="text-[14px] font-semibold">Level Soal</p>
        <livewire:components.custom-selectbox :selectedOption="'Mudah'" :options="['Mudah', 'Susah']" modalStyle='full' />
    </div>
</div>
