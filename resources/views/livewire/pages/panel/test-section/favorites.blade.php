<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Session;
use App\Services\MyTestServices;

new #[Layout('layouts.app')] class extends Component {
    private $testService;
    public $searchInput;
    public $favoriteTests = [];

    public function boot()
    {
        $this->testService = new MyTestServices();
    }

    public function mount()
    {
        $this->favoriteTests = $this->testService->getFavoriteTest();
        // dd($this->favoriteTests);
    }
}; ?>

<div class="flex h-full w-full flex-col gap-y-10 pl-8">
    <div class="">
        <h2 class="py-8 font-quicksand text-3xl font-bold">
            Tes Favorite Anda
        </h2>
        {{-- header --}}
        <div class="flex h-auto w-[90%] justify-between">
            {{-- search --}}
            <div class="relative">
                <x-icon-search
                    class="absolute bottom-[25px] left-[13px] h-[18px] w-[18px]"
                />
                <input
                    type="text"
                    class="h-[38px] w-[239px] border-gray-200 bg-transparent pl-[35px] text-[15px] font-medium outline-0 focus:ring-0"
                    placeholder="Cari Tes"
                    style="border-width: 0 0 1px"
                />
            </div>
            {{-- tab container --}}
            <div class="flex w-auto flex-col justify-end">
                <div class="mx-3 inline-flex flex-nowrap gap-x-[30px]">
                    <button
                        class="flex items-center text-[14px] font-medium text-blue-ui xl:text-[16px]"
                    >
                        <x-icon-clipboard-signature
                            class="mr-2 inline-block h-[16px] w-[16px] xl:h-[20px] xl:w-[20px]"
                        />
                        <p>Semua Tes</p>
                    </button>
                    <button
                        class="flex items-center text-[14px] font-medium xl:text-[16px]"
                    >
                        <x-icon-check-square
                            class="mr-2 inline-block h-[16px] w-[16px] xl:h-[20px] xl:w-[20px]"
                        />
                        <p>Tersedia</p>
                    </button>
                    <button
                        class="flex items-center text-[14px] font-medium xl:text-[16px]"
                    >
                        <x-icon-check-square
                            class="mr-2 inline-block h-[16px] w-[16px] xl:h-[20px] xl:w-[20px]"
                        />
                        <p>Selesai</p>
                    </button>
                </div>
                <div class="mt-2 flex h-[2px] justify-center bg-[#E5E7EB]">
                    <div
                        class="z-30 h-full w-1/3 bg-blue-ui transition-all duration-300"
                    ></div>
                </div>
            </div>
        </div>
    </div>
    <main class="w-full flex-1">
        <livewire:components.available-card
            :available-tests="$this->favoriteTests"
        />
    </main>
</div>
