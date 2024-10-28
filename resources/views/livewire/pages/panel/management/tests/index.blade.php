<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use App\Services\TestCategoryService;
use App\Services\TestComponentService;
use App\Services\TestService;

new #[Layout('layouts.app')] class extends Component {
    private $testCategoryService;
    private $testService;

    #[Url(as: 't')]
    public $tabSelected = 'test';

    public $tab;

    #[Url(as: 'c')]
    public $testCategoryParams;

    public $itemsPerPage = 5;
    public $filter_number = [5, 10, 15, 20, 30, 50];

    public array $list_of_test = [];
    public array $list_of_component = []; // array nya akan berubah sesuai pilihan user.
    public $selected_test_component;

    public $testCategories;
    public $testModalStatus;

    public string $selectbox_test_component = 'selectbox test component';

    public function boot(
        TestComponentService $testComponentService,
        TestCategoryService $testCategoryService,
        TestService $testService,
    ) {
        $this->testComponentService = $testComponentService;
        $this->testCategoryService = $testCategoryService;
        $this->testService = $testService;
    }

    public function mount()
    {
        $this->list_of_test = $this->testService->getAllTests();
        $this->testCategories = $this->testCategoryService->getAllTestCategory($this->itemsPerPage);
        $this->list_of_component = $this->testComponentService->getAllTestComponent();

        $this->tab = [
            (object) [
                'key' => 'test',
                'label' => 'Tes Psikologi',
                'icon' => 'list-todo-white',
                'counter' => false,
                'arrayToCount' => 0,
            ],
            (object) [
                'key' => 'test-category',
                'label' => 'Kategori Tes',
                'icon' => 'clipboard-signature',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
                'arrayToCount' => $this->testCategories->total,
            ],
        ];

        $this->selected_test_component = (object) [
            'id' => '',
            'name' => 'Pilih Komponen',
        ];
    }

    #[On('changeTab')]
    function changeTab($tab)
    {
        $this->tabSelected = $tab;
    }

    #[On('search something')]
    function search(string $query)
    {
        if ($this->tabSelected === 'test-category') {
            $this->testCategoryParams = $query;
            $this->testCategories = $this->testCategoryService->getAllTestCategory(
                $this->itemsPerPage,
                $this->testCategoryParams,
            );
        }
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id)
    {
        $this->selected_test_component = (object) [
            'id' => $option_id,
            'name' => $option_name,
        ];
    }

    public function addComponent()
    {
        if ($this->selected_test_component->name === 'Pilih Komponen') {
            return;
        }

        $this->selected_test_component = (object) [
            'id' => '',
            'name' => 'Pilih Komponen',
        ];
    }

    public function redirectToAddHandler()
    {
        if ($this->tabSelected == 'test-category') {
            redirect('/tests/components/add');
        } else {
            redirect('/tests/add');
        }
    }
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Tes Psikologi</h2>

    <div class="flex w-full items-end justify-center">
        <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
    </div>

    <div class="p-8">
        <div class="flex h-fit w-full justify-between">
            <div class="flex">
                <livewire:components.search placeholder="{{ __('Cari Tes') }}" />
                <div class="ml-[10px] min-w-[76px] max-w-fit" x-data="{ isDropdownOpen: false }">
                    <livewire:components.custom-selectbox
                        :selectedOption="$this->itemsPerPage"
                        :options="$this->filter_number"
                        :key="'filterByNumber'"
                    />
                </div>
            </div>
            <x-buttons.primary-button
                class="shrink-0 rounded-lg bg-blue-ui px-4 py-2 text-sm font-medium text-white"
                wire:click="redirectToAddHandler"
            >
                {{ $this->tabSelected == 'test-category' ? 'Tambah Kategori' : 'Tambah Tes Psikologi' }}
            </x-buttons.primary-button>
        </div>
    </div>

    @if (count($this->list_of_test) === 0 && $this->tabSelected == 'test')
        <x-flex-empty-data-ui
            :message="'Anda belum memiliki Tes Psikologi'"
            :icon="'clipboard-colorfull'"
            :btnMsg="'Buat Paket Tes Baru'"
            :btnLink="'/tests/add'"
            class="mt-9"
        />
    @endif

    @if (count($this->testCategories->categories) === 0 && $this->tabSelected == 'test-category')
        <x-flex-empty-data-ui
            :message="'Anda belum memiliki Kategor Tes'"
            :icon="'multiple-questions-card'"
            :btnMsg="'Buat Paket Tes Baru'"
            :btnLink="'/test/components/add'"
            class="mt-9"
        />
        />
    @endif

    @if ($this->tabSelected === 'test')
        <div class="px-8">
            @foreach ($this->list_of_test as $test)
                <div
                    wire:key="{{ $test->id }}"
                    class="flex max-h-fit min-h-[430px] w-[320px] shrink-0 flex-col overflow-hidden rounded-lg border bg-white"
                >
                    <div class="relative h-[225px] w-full">
                        @if ($test->status === 'activated')
                            <div
                                class="absolute right-3 top-3 flex items-center gap-x-[5px] rounded-2xl bg-[#CCFBF1] py-[6px] pl-2 pr-4 text-xs font-medium text-tertiary-green"
                            >
                                <x-icon-check class="h-[12px] w-[12px] text-tertiary-green" />
                                Aktif
                            </div>
                        @endif

                        <img src="{{ $test->thumbnail }}" alt="thumbnail test" class="h-full w-full object-cover" />
                    </div>
                    <div class="flex w-full flex-1 flex-col gap-y-4 p-5">
                        <p class="text-base font-semibold">{{ $test->name }}</p>
                        <p class="text-justify text-sm font-normal">
                            {{ $test->description }}
                        </p>
                        <div class="flex w-full flex-1 items-end">
                            <div class="h-[1px] w-full bg-[#E5E7EB]"></div>
                        </div>
                        <div class="flex items-end gap-x-[10px]">
                            <button class="rounded-lg bg-[#DBEAFE] px-3 py-2 text-[15px] font-medium text-blue-ui">
                                Detil Tes
                            </button>
                            <button
                                @class([
                                    'rounded-lg px-3 py-2 text-[15px] font-semibold',
                                    'bg-soft-red text-tertiary-red' => $test->status == 'activated',
                                    'bg-[#CCFBF1] text-tertiary-green' => $test->status == 'deactivated',
                                ])
                            >
                                {{ $test->status == 'activated' ? 'Deaktivasi' : 'Aktivasi' }}
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if ($this->tabSelected == 'test-category')
        <div class="flex flex-col gap-[15px] px-8">
            @foreach ($this->testCategories->categories as $index => $category)
                <div
                    class="h-fit w-full rounded-xl border"
                    wire:key="{{ $category->id }}"
                    x-data="{ isCollapsed: false }"
                >
                    <div class="flex h-[74px] w-full overflow-hidden rounded-xl border bg-white shadow-sm">
                        <div class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#FFD503]">
                            <x-icon-puzzle />
                        </div>
                        <div
                            class="flex h-full w-full cursor-pointer items-center p-5 hover:bg-[#FFFEF7]"
                            x-on:click="isCollapsed = ! isCollapsed"
                        >
                            <p class="flex-1 text-xl font-semibold text-[#1F2937]">{{ $category->name }}</p>
                            <div class="flex items-center">
                                <x-icon-list-line class="mr-2" />
                                <p class="mr-10">{{ $category->total_component }} Komponen</p>
                                <div
                                    class="transition-transform duration-500 ease-in-out"
                                    :class="isCollapsed ?'rotate-90 ' : 'rotate-0'"
                                >
                                    <x-icon-chevron-right
                                        height="17"
                                        class="h-[35px] w-[35px] cursor-pointer text-[#1F2937]"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="max-h-[500px] w-full rounded-xl bg-white p-[30px]"
                        x-show="isCollapsed"
                        wire:key="{{ $category->id }}"
                    >
                        <div class="h-fit w-full rounded-xl border border-[#ADDBFF] bg-[#D9ECFB] px-[30px] pt-[15px]">
                            @foreach ($category->components as $component)
                                <div class="flex h-[46px] w-full items-center gap-x-5" wire:key="{{ $component->id }}">
                                    <div class="relative flex h-full flex-1 items-center">
                                        <p class="text-[15px] font-medium text-[#6B7280]">{{ $component->name }}</p>
                                        <div class="absolute bottom-0 h-[1px] w-full bg-[#ADDBFF]"></div>
                                    </div>
                                    <x-icon-eye class="text-[#1F2937]" />
                                    <x-icon-trash-2 class="text-solid-red" />
                                </div>
                            @endforeach

                            <div class="mb-[30px] mt-[15px] flex h-[46px] w-full items-center gap-x-5">
                                <div class="flex-1" x-data="{ isDropdownOpen: false }">
                                    <livewire:components.selectbox
                                        wire:key="{{ $component->id }}"
                                        :data_source="$list_of_component"
                                        :selected_option="$selected_test_component->name"
                                    />
                                </div>
                                <x-icon-eye class="text-[#1F2937]" />
                                <x-icon-plus
                                    class="{{ $this->selected_test_component->name === 'Pilih Komponen' ? 'cursor-not-allowed' : 'cursor-pointer' }} h-5 w-5 text-[#14B8A6]"
                                    wire:click="addComponent"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
