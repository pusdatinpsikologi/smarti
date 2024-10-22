<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use App\Services\TestCategoryService;
use App\Services\TestComponentService;

new #[Layout('layouts.app')] class extends Component {
    private $testCategoryService;

    public $tabSelected;
    public $tab;
    public $data = true;
    public $selectboxOption;
    public $selectedOption;

    public $test = [];
    public array $list_of_component = []; // array nya akan berubah sesuai pilihan user.
    public $selected_test_component;

    public $testCategories;
    public $testModalStatus;
    public $testCatgoryFake;

    public string $selectbox_test_component = 'selectbox test component';

    public function boot(TestComponentService $testComponentService, TestCategoryService $testCategoryService)
    {
        $this->testComponentService = $testComponentService;
        $this->testCategoryService = $testCategoryService;
    }

    public function mount()
    {
        $this->testCategories = $this->testCategoryService->getAllTestCategory();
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

        $this->tabSelected = $this->tab[0]->key;
        for ($i = 1; $i <= 10; $i++) {
            $this->selectboxOption[] = $i;
        }
        for ($i = 1; $i <= 6; $i++) {
            $this->testCatgoryFake[] = $i;
        }
        foreach ($this->testCatgoryFake as $i => $value) {
            $this->test[$i + 1] = 'default value ' . ($i + 1);
        }
        foreach ($this->testCatgoryFake as $i => $value) {
            $this->testModalStatus[$i + 1] = false;
        }
        $this->selectedOption = $this->selectboxOption[0];
    }

    #[On('changeTab')]
    function changeTab($tab)
    {
        $this->tabSelected = $tab;
    }

    #[On('search something')]
    function search(string $query)
    {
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

    public function openAccordion($index)
    {
        if (! $this->testModalStatus) {
            return;
        }
        $this->testModalStatus[$index] = ! $this->testModalStatus[$index];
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
                        :selectedOption="$this->selectedOption"
                        :options="$this->selectboxOption"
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

    @if (! $this->data && $this->tabSelected == 'test')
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
        {{--
            <div class="flex h-fit w-full flex-wrap gap-[30px]">
            @for ($i = 0; $i < 20; $i++)
            <div
            class="flex max-h-fit min-h-[430px] w-[320px] shrink-0 flex-col overflow-hidden rounded-lg border bg-white"
            >
            <div class="relative h-[225px] w-full">
            @if (false)
            <div
            class="absolute right-3 top-3 flex items-center gap-x-[5px] rounded-2xl bg-[#CCFBF1] py-[6px] pl-2 pr-4 text-xs font-medium text-[#115E59]"
            >
            <x-icon-check class="h-[12px] w-[12px] text-[#115E59]" />
            Aktif
            </div>
            @endif
            
            <img
            src="/private/thumbnails/career-interest-test.jpg"
            alt="thumbnail test"
            class="h-full w-full object-cover"
            />
            </div>
            <div class="flex w-full flex-1 flex-col gap-y-4 p-5">
            <p class="text-base font-semibold">Tes Intelegensi (IQ)</p>
            <p class="text-sm font-normal">
            Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang
            mencakup kemampuan verbal, numerik, dan spasial.
            </p>
            <div class="flex w-full flex-1 items-end">
            <div class="h-[1px] w-full bg-[#E5E7EB]"></div>
            </div>
            <div class="flex items-end gap-x-[10px]">
            <button class="rounded-lg bg-[#DBEAFE] px-3 py-2 text-[15px] font-medium text-blue-ui">
            Detil Tes
            </button>
            <button
            class="{{ true ? 'bg-[#CCFBF1] text-[#115E59]' : 'bg-soft-red text-[#991B1B]' }} rounded-lg px-3 py-2 text-[15px] font-medium"
            >
            {{ true ? 'Aktifasi' : 'Deaktifasi' }}
            </button>
            </div>
            </div>
            </div>
            @endfor
            </div>
        --}}
    @endif

    @if ($this->tabSelected == 'test-category')
        <div class="flex flex-col gap-[15px] p-8">
            @foreach ($this->testCategories->categories as $index => $category)
                <div class="h-fit w-full rounded-xl border" wire:key="{{ $category->id }}">
                    <div class="flex h-[74px] w-full overflow-hidden rounded-xl border bg-white shadow-sm">
                        <div class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#FFD503]">
                            <x-icon-puzzle />
                        </div>
                        <div class="flex h-full w-full items-center p-5 hover:bg-[#FFFEF7]">
                            <p class="flex-1 text-xl font-semibold text-[#1F2937]">{{ $category->name }}</p>
                            <div class="flex items-center">
                                <x-icon-list-line class="mr-2" />
                                <p class="mr-10">{{ $category->total_component }} Komponen</p>
                                <div class=""></div>
                                <x-icon-chevron-right
                                    height="17"
                                    class="text-[#1F2937] h-[35px] w-[35px] transition-300 cursor-pointer {{ $this->testModalStatus[$index + 1] ? 'rotate-90' : '' }}"
                                    wire:click="openAccordion('{{ $index + 1 }}')"
                                />
                            </div>
                        </div>
                    </div>
                    <div
                        class="{{ $this->testModalStatus[$index + 1] ? '' : 'hidden' }} w-full rounded-xl bg-white p-[30px]"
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
