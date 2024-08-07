<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\Session;

use App\Services\myTests\MyTestServices;

new #[Layout('layouts.confirmation')] class extends Component {
    #[Locked]
    public string $subtestId;

    private $testServices;
    public $subtest;

    public string $answer;

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount($id, $subtestId)
    {
        $this->subtestId = $subtestId;
        $this->subtest = $this->testServices->getSubtestById(
            $id,
            $this->subtestId,
        );
    }

    public function saveAnswer()
    {
        $allAnswer = session('answer', []);
        $currentAnswer = (object) [
            'subtestId' => $this->subtestId,
            'questionId' => 1,
            'answer' => $this->answer,
        ];
        $allAnswer[] = $currentAnswer;
        session(['answer' => $allAnswer]);
    }

    public function showResult()
    {
        $this->testServices->getAllAnswer();
    }
}; ?>

<section
    class="flex min-h-screen w-full select-none flex-wrap justify-between gap-x-14 gap-y-10 p-10"
>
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
</section>
