<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    public $testType;
    public $breadcrumbs = [];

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

    public function modalHandler($path)
    {
        $this->$path = ! $this->$path;
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/question-bank', navigate: true);
    }
}; ?>

<div class="flex h-screen w-full flex-col overflow-y-auto pb-5 pl-8 pr-[56px] first:py-8">
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
    <h2 class="mb-[30px] mt-[10px] flex items-center gap-x-4 font-quicksand text-3xl font-bold">
        Buat Soal Baru
        <x-badge
            :name="'Tipe Soal: ' . $this->testType"
            class="bg-[#DBEAFE] px-3 py-2 font-inter text-xs font-medium text-blue-ui"
        />
    </h2>

    @switch($this->testType)
        @case('Pilihan Ganda')
            <livewire:components.multiple-choice-question />

            @break
        @case('Essay')
            <livewire:components.essay-question />

            @break
        @case('Most-Least')
            <livewire:components.most-least-question />

            @break
        @case('Skala Likert')
            <livewire:components.likert-scale-question />

            @break
        @case('Pilihan Ganda Bacaan')
            <livewire:components.multiple-choice-reading-question />

            @break
    @endswitch
</div>
