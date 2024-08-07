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
        // dd($this->subtest);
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
        <div class="flex w-1/2 items-center justify-center px-[70px]">
            “Semua penduduk pesisir pantai bermata pencaharian sebagai nelayan.
            Pak Bardi tinggal di pesisir pantai dan berdagang sembako”.
            Kesimpulan:
        </div>
        <div
            class="mt-[100px] flex w-1/2 flex-col items-center justify-center gap-y-5 px-[70px]"
        >
            <div class="flex gap-x-[20px] rounded-lg border px-3 py-[10px]">
                <input
                    type="checkbox"
                    name="test"
                    id=""
                    value="daadad"
                    class="block border border-[#E5E7EB]"
                />
                <label for="test" class="select-none text-sm">
                    Pak Bardi tinggal di pesisir pantai karenanya ia bermata
                    pencaharian sebagai nelayan
                </label>
            </div>
            <div class="flex gap-x-[20px] rounded-lg border px-3 py-[10px]">
                <input
                    type="checkbox"
                    name="test"
                    id=""
                    value="daadad"
                    class="block border border-[#E5E7EB]"
                />
                <label for="test" class="select-none text-sm">
                    Pak Bardi tinggal di pesisir pantai karenanya ia bermata
                    pencaharian sebagai nelayan
                </label>
            </div>
            <div class="flex gap-x-[20px] rounded-lg border px-3 py-[10px]">
                <input
                    type="checkbox"
                    name="test"
                    id=""
                    value="daadad"
                    class="block border border-[#E5E7EB]"
                />
                <label for="test" class="select-none text-sm">
                    Pak Bardi tinggal di pesisir pantai karenanya ia bermata
                    pencaharian sebagai nelayan
                </label>
            </div>
            <div class="flex gap-x-[20px] rounded-lg border px-3 py-[10px]">
                <input
                    type="checkbox"
                    name="test"
                    id=""
                    value="daadad"
                    class="block border border-[#E5E7EB]"
                />
                <label for="test" class="select-none text-sm">
                    Pak Bardi tinggal di pesisir pantai karenanya ia bermata
                    pencaharian sebagai nelayan
                </label>
            </div>
        </div>
    </div>
    {{-- footer --}}
    <div
        class="flex h-[100px] w-full items-center justify-between bg-white px-[42px]"
    >
        <button
            class="rounded-lg bg-[#E5E7EB] px-[16px] py-[14px] text-[15px] font-semibold"
        >
            Sebelumnya
        </button>
        <div class="justify-center text-center">
            <p class="text-sm font-semibold">Total test : 10</p>
            <select
                name=""
                id=""
                class="mt-[8px] h-[48px] w-[160px] rounded-lg"
            >
                <option value="" class="block p-2 font-bold">Soal ke 03</option>
                <option value="" class="block p-2 font-bold">Soal ke 03</option>
                <option value="" class="block p-2 font-bold">Soal ke 03</option>
            </select>
        </div>
        <button
            class="rounded-lg bg-[#1982D2] px-[16px] py-[14px] text-[15px] font-semibold text-white"
        >
            Selanjutnya
        </button>
    </div>
</div>
