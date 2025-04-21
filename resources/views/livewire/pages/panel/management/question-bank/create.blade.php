<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    public $questionType;
    public $breadcrumbs = [];

    public function mount($type)
    {
        $this->questionType = $type;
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

<div class="flex h-full w-full flex-col overflow-y-auto p-8">
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
    <h2 class="mb-[30px] mt-[10px] flex items-center gap-x-4 font-quicksand text-3xl font-bold">
        {{ __('Buat Soal Baru') }}
        <x-badge
            name="{{__('Tipe Soal')}}: {{ __($this->questionType) }}"
            class="border-badge-outline-blue bg-[#DBEAFE] px-3 py-2 font-inter text-xs font-medium text-blue-ui"
        />
    </h2>

    @switch($questionType)
        @case('Pilihan Ganda')
            <livewire:components.multiple-choice-question :questionType="$questionType" />

            @break
        @case('Essay')
            <livewire:components.essay-question :questionType="$questionType" />

            @break
        @case('Most-Least')
            <livewire:components.most-least-question :questionType="$questionType" />

            @break
        @case('Skala Likert')
            <livewire:components.likert-scale-question :questionType="$questionType" />

            @break
        @case('Pilihan Ganda Bacaan')
            <livewire:components.multiple-choice-reading-question :questionType="$questionType" />

            @break
        @case('Multi Pick')
            <livewire:components.multi-pick-question :questionType="$questionType" />

            @break
    @endswitch
</div>
