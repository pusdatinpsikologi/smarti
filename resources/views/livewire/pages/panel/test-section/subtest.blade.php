<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\Session;
use App\Services\myTests\MyTestServices;

new #[Layout('layouts.test')] class extends Component {
    #[Locked]
    public string $testId;

    #[Locked]
    public string $subtestId;

    private $testServices;
    public $subtest;

    public string $answer;
    public $selectedAnswer;
    public $questions;
    public $questionAt = 1;

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount($id, $subtestId)
    {
        $this->testId = $id;
        $this->subtestId = $subtestId;
        $this->subtest = $this->testServices->getSubtestById(
            $id,
            $this->subtestId,
        );
        // get detail
        if (
            isset(
                $this->subtest->questions[$this->subtest->order - 1]->detail[
                    $this->questionAt - 1
                ],
            )
        ) {
            $this->questions =
                $this->subtest->questions[$this->subtest->order - 1]->detail[
                    $this->questionAt - 1
                ];
        }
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
    public function next()
    {
        // dd($this->subtest);
        $this->questionAt = $this->questionAt + 1;
        if ($this->questionAt >= count($this->questions->choices)) {
            $this->subtest->order = $this->subtest->order + 1;
            $this->questionAt = 1;
        }
        if (
            isset(
                $this->subtest->questions[$this->subtest->order - 1]->detail[
                    $this->questionAt - 1
                ],
            )
        ) {
            $this->questions =
                $this->subtest->questions[$this->subtest->order - 1]->detail[
                    $this->questionAt - 1
                ];
        }
        return;
        // todo save jawaban ke session ,nomer pertanyaan , object jawaban
    }
    public function previous()
    {
        $this->questionAt = $this->questionAt - 1;
        if (1 >= $this->questionAt + 1) {
            return;
        }
        $this->questions =
            $this->subtest->questions[$this->subtest->order - 1]->detail[
                $this->questionAt - 1
            ];
    }

    public function calculateSubtestScore()
    {
        $this->testServices->calculateSubtestScore(
            $this->testId,
            $this->subtestId,
        );
    }
}; ?>

<div class="flex h-[100vh] flex-col">
    {{-- header --}}
    <div class="h-[100px] w-full bg-white px-[42px] py-[20px]">
        <p class="text-sm font-semibold">Tes Intelegensi (IQ)</p>
        <h2 class="font-quicksand text-3xl font-bold">Similarities</h2>
    </div>
    {{-- content --}}
    <div class="relative flex flex-1">
        {{-- camera & timer --}}
        {{--
            <div class="absolute h-[100px] w-full overflow-scroll">
            {{ $this->subtest->questions[$this->subtest->order - 1]->main_paragraph }}
            </div>
        --}}
        <div class="absolute left-1/2 flex h-full flex-col">
            <div
                class="-left-[1/2] absolute -top-7 h-[160px] w-[240px] -translate-x-1/2 transform rounded-lg bg-[#E5E7EB]"
            ></div>
            <div
                class="-left-[1/2] relative mt-[150px] flex h-[28px] w-[66px] -translate-x-1/2 transform items-center justify-center rounded-lg border border-[#E5E7EB] bg-white text-center text-[12px] shadow-sm"
            >
                01:20
            </div>
            <div class="w-[1px] flex-1 bg-[#E5E7EB]"></div>
        </div>
        {{-- question --}}
        <div
            class="flex h-full w-1/2 flex-col items-center justify-center gap-y-5 px-[100px]"
        >
            <p class="h-[300px] w-full overflow-x-hidden overflow-y-scroll">
                {{ $this->subtest->questions[$this->subtest->order - 1]->main_paragraph }}
            </p>
            <p>
                {{ $this->questions->description ?? '' }}
            </p>
        </div>
        <div
            class="mt-[100px] flex w-1/2 flex-col items-center justify-center gap-y-5 px-[70px]"
        >
            @foreach ($this->questions->choices as $item)
                <label
                    for="{{ $item->id }}"
                    class="group flex w-full select-none items-center gap-x-[20px] rounded-lg border px-3 py-[10px] transition-all duration-100 has-[:checked]:bg-[#C7E7FF]"
                >
                    <div
                        class="flex h-[16px] w-[16px] items-center justify-center rounded-md border bg-white group-has-[:checked]:bg-[#2563EB]"
                    >
                        <x-icon-checklist class="text-white" />
                    </div>

                    <input
                        type="radio"
                        name="{{ $item->id }}"
                        id="{{ $item->id }}"
                        wire:model="selectedAnswer"
                        value="{{ $item->id }}"
                        class="hidden"
                    />

                    {{ $item->text }}
                </label>
            @endforeach

            {{-- <p>{{ $item->text }}</p> --}}
        </div>
    </div>
    {{-- footer --}}
    <div
        class="flex h-[100px] w-full items-center justify-between bg-white px-[42px]"
    >
        <button
            class="has-[:disabled]: rounded-lg bg-[#E5E7EB] px-[16px] py-[14px] text-[15px] font-semibold"
            wire:click="previous()"
        >
            Sebelumnya
        </button>
        <div class="justify-center text-center">
            <p class="text-sm font-semibold">Total test : 10</p>
            <select
                name=""
                id=""
                class="col-start-1 row-start-1 appearance-none bg-slate-50 dark:bg-slate-800"
            >
                <option value="" class="block appearance-none p-2 font-bold">
                    Soal ke 03
                </option>
                <option value="" class="block p-2 font-bold">Soal ke 03</option>
                <option value="" class="block p-2 font-bold">Soal ke 03</option>
            </select>
        </div>
        <button
            class="rounded-lg bg-[#1982D2] px-[16px] py-[14px] text-[15px] font-semibold text-white"
            wire:click="next()"
        >
            Selanjutnya
        </button>
    </div>
</div>
