<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use App\Services\TestCategoryService;
use App\Services\TestComponentService;
use App\Services\TestService;
use App\Services\NormService;

new #[Layout('layouts.app')] class extends Component {
    private $testCategoryService;
    private $testService;
    private $normService;

    #[Url(as: 't')]
    public $tabSelected = 'test';

    public $tab;

    #[Url(as: 'c')]
    public $testCategoryParams;

    #[Url(as: 'cn')]
    public $normParams;

    public $itemsPerPage = 50;
    public $filter_number = [];

    public $list_of_test;
    public array $list_of_component = []; // array nya akan berubah sesuai pilihan user.
    public $selected_test_component;
    public $selected_test_id = '';
    public $selected_filter_number_test;
    public $selected_filter_number_test_category;
    public $selected_filter_number_norms;

    public $testCategories;
    public $testModalStatus;
    public $test_status = '';
    public $norms;

    public string $selectbox_test_component = 'selectbox test component';

    public $isConfirmationModalOpen = false;
    public $confirmation_message = '';

    public function boot(
        TestComponentService $testComponentService,
        TestCategoryService $testCategoryService,
        TestService $testService,
        NormService $normService,
    ) {
        $this->testComponentService = $testComponentService;
        $this->testCategoryService = $testCategoryService;
        $this->testService = $testService;
        $this->normService = $normService;
    }

    public function mount()
    {
        $this->list_of_test = $this->testService->getAllTests(null, $this->itemsPerPage);

        $this->testCategories = $this->testCategoryService->getAllTestCategory($this->itemsPerPage);
        $this->list_of_component = $this->testComponentService->getAllTestComponent();
        $this->norms = $this->normService->getAllNorm($this->itemsPerPage);

        $this->tab = [
            (object) [
                'key' => 'test',
                'label' => __('Tes Psikologi'),
                'icon' => 'list-todo-white',
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
                'counter' => true,
                'total_data' => $this->list_of_test->total,
            ],
            (object) [
                'key' => 'test-category',
                'label' => __('Kategori Tes'),
                'icon' => 'clipboard-signature',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
                'total_data' => $this->testCategories->total,
            ],
            (object) [
                'key' => 'norms',
                'label' => __('Norma Tes'),
                'icon' => 'clipboard-signature',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
                'total_data' => $this->norms->total,
            ],
        ];

        $this->selected_test_component = (object) [
            'id' => '',
            'name' => 'Pilih Komponen',
        ];

        $this->filter_number = [
            (object) [
                'id' => 5,
                'name' => '5',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 10,
                'name' => '10',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 15,
                'name' => '15',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 20,
                'name' => '20',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 30,
                'name' => '30',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 50,
                'name' => '50',
                'type' => 'filter-number',
            ],
        ];

        $this->selected_filter_number_test = (object) [
            'id' => 50,
            'name' => '50',
            'type' => 'filter-number',
        ];

        $this->selected_filter_number_test_category = (object) [
            'id' => 50,
            'name' => '50',
            'type' => 'filter-number',
        ];

        $this->selected_filter_number_norms = (object) [
            'id' => 50,
            'name' => '50',
            'type' => 'filter-number',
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
        if ($this->tabSelected === 'test') {
            $this->list_of_test = $this->testService->getAllTests($query, $this->itemsPerPage);
            $this->tab[0]->total_data = $this->list_of_test->total;
        }

        if ($this->tabSelected === 'test-category') {
            $this->testCategoryParams = $query;
            $this->testCategories = $this->testCategoryService->getAllTestCategory(
                $this->itemsPerPage,
                $this->testCategoryParams,
            );
            $this->tab[1]->total_data = $this->testCategories->total;
        }

        if ($this->tabSelected === 'norms') {
            $this->normParams = $query;
            $this->norms = $this->normService->getAllNorm($this->itemsPerPage, $this->normParams);
            $this->tab[2]->total_data = $this->norms->total;
        }
    }

    public function setFilterNumberName()
    {
        if ($this->tabSelected === 'test') {
            return $this->selected_filter_number_test->name;
        }
        if ($this->tabSelected === 'test-category') {
            return $this->selected_filter_number_test_category->name;
        }
        if ($this->tabSelected === 'norms') {
            return $this->selected_filter_number_norms->name;
        }
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        $this->itemsPerPage = (int) $option_id;

        if ($this->tabSelected === 'test' && $selectbox_id === 'filter-number') {
            $this->selected_filter_number_test = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
            $this->list_of_test = $this->testService->getAllTests(null, $this->itemsPerPage);
        }

        if ($this->tabSelected === 'test-category' && $selectbox_id === 'filter-number') {
            $this->selected_filter_number_test_category = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $this->testCategories = $this->testCategoryService->getAllTestCategory($this->itemsPerPage);
        }

        $this->selected_test_component = (object) [
            'id' => $option_id,
            'name' => $option_name,
        ];

        if ($this->tabSelected === 'norms' && $selectbox_id === 'filter-number') {
            $this->selected_filter_number_norms = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $this->norms = $this->normService->getAllNorm($this->itemsPerPage);
        }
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
            $this->redirectRoute('tests/components/add', navigate: true);
        } elseif ($this->tabSelected === 'test') {
            $this->redirectRoute('tests/add', navigate: true);
        } else {
            $this->redirectRoute('tests/norms/add', navigate: true);
        }
    }

    public function goToDetailPage($id)
    {
        $this->redirectRoute('tests/{id}/detail', $id, navigate: true);
    }

    public function showConfirmationModal(string $test_name, string $test_id, string $status)
    {
        $this->selected_test_id = $test_id;
        $this->test_status = $status;

        if ($status == 'deactivated') {
            $this->confirmation_message = "Apakah anda  ingin mengaktifkan $test_name ini?";
        }

        if ($status == 'activated') {
            $this->confirmation_message = "Apakah anda  ingin menonaktifkan $test_name ini?";
        }

        $this->isConfirmationModalOpen = true;
    }

    public function goToTestComponentEditPage($id)
    {
        $this->redirectRoute('tests/components/{id}/edit', $id, navigate: true);
    }

    public function goToNormEditPage($id)
    {
        $this->redirectRoute('tests/norms/{id}/edit', $id, navigate: true);
    }

    #[On('confirm')]
    public function confirm(bool|string $close, $data)
    {
        if ($close === 'close') {
            $this->isConfirmationModalOpen = false;
            return;
        }

        if ($close === true && $this->test_status == 'activated') {
            $this->testService->deactivateTestById($data);
            $this->dispatch(
                'show-toast-success',
                title: __('Aktivasi Tes'),
                description: __('Tes berhasil dinonaktifkan!'),
            );
            $this->list_of_test = $this->testService->getAllTests(null, $this->itemsPerPage);
        }

        if ($close === true && $this->test_status == 'deactivated') {
            $this->testService->activateTestById($data);
            $this->dispatch(
                'show-toast-success',
                title: __('Aktivasi Tes'),
                description: __('Tes berhasil diaktifkan!'),
            );
            $this->list_of_test = $this->testService->getAllTests(null, $this->itemsPerPage);
        }

        $this->isConfirmationModalOpen = false;
    }

    public function getButtonText()
    {
        if ($this->tabSelected == 'test-category') {
            return __('Tambah Kategori');
        } elseif ($this->tabSelected == 'test') {
            return __('Tambah Tes Psikologi');
        } else {
            return __('Tambah Norma');
        }
    }
}; ?>

<div class="flex w-full flex-col overflow-y-auto p-8 pb-5">
    <h2 class="py-8 font-quicksand text-3xl font-bold">{{ __('Tes Psikologi') }}</h2>

    <div class="mb-[30px] flex w-full justify-center">
        <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
    </div>

    <div class="py-8">
        <div class="flex h-fit w-full justify-between">
            <div class="flex">
                <livewire:components.search placeholder="{{ __('Cari Nama Tes') }}" />
                <div class="ml-[10px] min-w-[76px]" x-data="{ isDropdownOpen: false }">
                    <livewire:components.selectbox
                        :data_source="$filter_number"
                        :selected_option="$this->setFilterNumberName()"
                    />
                </div>
            </div>
            <x-buttons.primary-button
                class="transition-300 shrink-0 rounded-lg bg-blue-ui px-4 py-2 text-sm font-medium text-white hover:bg-slightly-dark-blue-ui"
                wire:click="redirectToAddHandler"
            >
                {{ $this->getButtonText() }}
            </x-buttons.primary-button>
        </div>
    </div>

    @if ($this->list_of_test->total === 0 && $this->tabSelected == 'test')
        <x-flex-empty-data-ui
            :message="'Anda belum memiliki Tes Psikologi'"
            :icon="'clipboard-colorfull'"
            :btnMsg="'Buat Paket Tes Baru'"
            :btnLink="'/tests/add'"
        />
    @endif

    @if (count($this->testCategories->categories) === 0 && $this->tabSelected == 'test-category')
        <x-flex-empty-data-ui
            :message="'Anda belum memiliki Kategori Tes'"
            :icon="'multiple-questions-card'"
            :btnMsg="'Buat Paket Tes Baru'"
            :btnLink="'/test/components/add'"
        />
        />
    @endif

    @if ($this->tabSelected === 'test')
        <x-toast-success />
        <div class="flex flex-wrap gap-6">
            @foreach ($this->list_of_test->tests as $test)
                <div
                    wire:key="{{ $test->id }}"
                    class="flex max-h-[430px] min-h-[430px] w-[320px] shrink-0 flex-col overflow-hidden rounded-lg border bg-white"
                >
                    <div class="relative h-[200px] max-h-[200px] w-full">
                        @if ($test->status === 'activated')
                            <x-badge
                                name="{{__('Aktif')}}"
                                class="absolute right-2 top-2 flex items-center gap-x-[5px] rounded-2xl border border-solid-green bg-smooth-green py-[6px] pl-2 pr-4 text-xs font-bold text-tertiary-green"
                                isUseIcon
                            >
                                <x-icon-test-checklist class="m-auto h-4 w-4" />
                            </x-badge>
                        @endif

                        <img
                            src="{{ $test->thumbnail ?? '/private/companies/company_default_thumbnail.jpg' }}"
                            alt="thumbnail test"
                            class="h-[200px] max-h-[200px] w-full object-cover"
                        />
                    </div>
                    <div class="flex w-full flex-1 flex-col gap-y-4 p-5">
                        <p class="text-base font-semibold">{{ $test->name }}</p>
                        <p class="text-sm font-normal text-secondary-gray">
                            {{ substr($test->description, 0, 100) }}
                        </p>
                        <div class="flex w-full flex-1 items-end">
                            <div class="h-[1px] w-full bg-soft-grey"></div>
                        </div>
                        <div class="flex items-end gap-x-[10px]">
                            <button
                                wire:click='goToDetailPage("{{ $test->id }}")'
                                class="transition-300 rounded-lg bg-[#DBEAFE] px-3 py-2 text-[15px] font-medium text-blue-ui hover:bg-blue-200"
                            >
                                {{ __('Detail Tes') }}
                            </button>
                            <button
                                wire:click='showConfirmationModal("{{ $test->name }}", "{{ $test->id }}" , "{{ $test->status }}")'
                                @class([
                                    'transition-300 rounded-lg px-3 py-2 text-[15px] font-semibold',
                                    'bg-soft-red text-tertiary-red hover:bg-red-200' => $test->status == 'activated',
                                    'bg-smooth-green text-tertiary-green hover:bg-green-200' => $test->status == 'deactivated',
                                ])
                            >
                                {{ $test->status == 'activated' ? __('Deaktivasi') : __('Aktivasi') }}
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if ($this->tabSelected == 'test-category')
        <div class="flex h-full flex-col gap-[15px]">
            @foreach ($this->testCategories->categories as $index => $category)
                <div
                    class="h-fit w-full rounded-xl border"
                    wire:key="{{ $category->id }}"
                    x-data="{ isCollapsed: false }"
                >
                    <div class="flex h-[74px] w-full overflow-hidden rounded-xl border bg-white shadow-sm">
                        <div class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#FFD503]">
                            <x-icon-puzzle class="h-6 w-6" />
                        </div>
                        <div class="flex h-full w-full items-center justify-between p-5 hover:bg-[#FFFEF7]">
                            <div class="flex gap-3">
                                <p class="flex-1 text-sm font-semibold text-[#1F2937]">{{ $category->name }}</p>
                                <x-icon-pencil-line
                                    class="my-auto h-5 w-5 cursor-pointer text-[#1F2937]"
                                    wire:click="goToTestComponentEditPage('{{ $category->id }}')"
                                />
                            </div>
                            <div class="flex items-center">
                                <x-icon-list-line class="mr-2" />
                                <p class="mr-10 text-sm">{{ $category->total_component }} {{ __('Komponen') }}</p>
                                <div
                                    x-on:click="isCollapsed = ! isCollapsed"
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
                        <div class="h-fit w-full rounded-xl border border-light-blue bg-[#D9ECFB] px-[30px] pt-[15px]">
                            @foreach ($category->components as $component)
                                <div class="flex h-[46px] w-full items-center gap-x-5" wire:key="{{ $component->id }}">
                                    <div class="relative flex h-full flex-1 items-center">
                                        <p class="text-sm font-medium text-secondary-gray">
                                            {{ $component->name }}
                                        </p>
                                        <div class="absolute bottom-0 h-[1px] w-full bg-light-blue"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if ($this->tabSelected == 'norms')
        <div class="flex h-full flex-col gap-[15px]">
            @foreach ($this->norms->list as $index => $norm)
                <div
                    class="h-fit w-full rounded-xl border"
                    wire:key="{{ $norm->id }}"
                    x-data="{ isCollapsed: false }"
                >
                    <div class="flex h-[74px] w-full overflow-hidden rounded-xl border bg-white shadow-sm">
                        <div class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#FFD503]">
                            <x-icon-puzzle class="h-6 w-6" />
                        </div>
                        <div class="flex h-full w-full items-center justify-between p-5 hover:bg-[#FFFEF7]">
                            <div class="flex gap-3">
                                <p class="flex-1 text-sm font-semibold text-[#1F2937]">{{ $norm->name }}</p>
                                <x-icon-pencil-line
                                    class="my-auto h-5 w-5 cursor-pointer text-[#1F2937]"
                                    wire:click="goToNormEditPage('{{ $norm->id }}')"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if ($this->isConfirmationModalOpen)
        <livewire:components.confirmation-modal
            :message="$this->confirmation_message"
            :data="$this->selected_test_id"
        />
    @endif
</div>
