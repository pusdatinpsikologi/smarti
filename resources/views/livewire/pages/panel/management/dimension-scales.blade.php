<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use App\Services\CompanyService;
use App\Services\DimensionScaleServices;

new #[Layout('layouts.app')] class extends Component {
    private $companyService;
    private $dimensionScaleService;

    public $breadcrumbs = [];

    public array $list_of_company = [];
    public $selected_company;
    public $questionType;

    public $all_dimension;
    public $all_scale;
    public $offset = 50;
    public $filter_number = [];
    public $selected_filter_number_dimension;
    public $selected_filter_number_scale;

    #[Url(as: 't')]
    public $tabSelected = 'dimensions';

    public $tab;

    #[Url(as: 's')]
    public $scaleParams;

    public function boot()
    {
        $this->companyService = new CompanyService();
        $this->dimensionScaleService = new DimensionScaleServices();
    }

    public function mount()
    {
        $this->all_dimension = $this->dimensionScaleService->getAllDimensionByParams($this->offset);
        $this->all_scale = $this->dimensionScaleService->getAllScaleByParams($this->offset);

        $this->questionType = request('type');
        $this->list_of_company = $this->companyService->getAllCompany();

        $this->breadcrumbs = [
            (object) [
                'name' => 'Bank Soal',
                'icon' => 'user',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Dimensi dan Skala',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->selected_company = (object) [
            'id' => 'general',
            'name' => __('Umum'),
        ];

        array_push(
            $this->list_of_company,
            (object) [
                'id' => 'general',
                'name' => __('Umum'),
                'type' => 'company-selectbox',
            ],
        );

        $this->tab = [
            (object) [
                'key' => 'dimensions',
                'label' => __('Dimensi'),
                'icon' => 'list-todo-white',
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
                'counter' => true,
                'total_data' => $this->all_dimension->total,
            ],
            (object) [
                'key' => 'scales',
                'label' => __('Skala'),
                'icon' => 'clipboard-signature',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
                'total_data' => $this->all_scale->total,
            ],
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

        $this->selected_filter_number_dimension = (object) [
            'id' => 50,
            'name' => '50',
            'type' => 'filter-number',
        ];

        $this->selected_filter_number_scale = (object) [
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

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        if ($selectbox_id === 'company-selectbox') {
            $this->selected_company = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            if ($option_id === 'general') {
                $this->all_dimension = $this->dimensionScaleService->getAllDimensionByParams($this->offset);
                return;
            }
            $this->all_dimension = $this->dimensionScaleService->getAllDimensionByParams($this->offset, $option_id);
        }

        $this->offset = (int) $option_id;

        if ($this->tabSelected === 'dimensions' && $selectbox_id === 'filter-number') {
            $this->selected_filter_number_dimension = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
            $this->all_dimension = $this->dimensionScaleService->getAllDimensionByParams($this->offset);
        }

        if ($this->tabSelected === 'scales' && $selectbox_id === 'filter-number') {
            $this->selected_filter_number_scale = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
            $this->all_scale = $this->dimensionScaleService->getAllScaleByParams($this->offset);
        }
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        if ($this->questionType === 'most-least-create') {
            $this->redirectIntended('/question/Most-Least/create', navigate: true);
        }
    }
}; ?>

<div>
    <div class="p-8">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
    </div>

    <div class="flex w-full items-end justify-center">
        <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
    </div>

    <div class="p-8">
        <div class="flex h-fit w-full justify-between">
            <div class="flex gap-4">
                <div x-data="{ isDropdownOpen: false }" class="w-72">
                    <livewire:components.selectbox
                        :data_source="$list_of_company"
                        :selected_option="$selected_company->name"
                    />
                </div>

                <div class="min-w-[76px]" x-data="{ isDropdownOpen: false }">
                    <livewire:components.selectbox
                        :data_source="$filter_number"
                        :selected_option="$this->tabSelected === 'dimensions' ? $this->selected_filter_number_dimension->name : $this->selected_filter_number_scale->name"
                    />
                </div>
            </div>

            <x-buttons.primary-button
                class="transition-300 shrink-0 rounded-lg bg-blue-ui px-4 py-2 text-sm font-medium text-white hover:bg-slightly-dark-blue-ui"
                wire:click="redirectToAddHandler"
            >
                {{ __('Tambah Dimensi') }}
            </x-buttons.primary-button>
        </div>
    </div>

    @if ($this->tabSelected === 'dimensions')
        <div class="flex h-full flex-col gap-[15px] px-8">
            @foreach ($this->all_dimension->dimensions as $index => $dimension)
                <div
                    class="h-fit w-full rounded-xl border"
                    wire:key="{{ $dimension->id }}"
                    x-data="{ isCollapsed: false }"
                >
                    <div class="flex h-[74px] w-full overflow-hidden rounded-xl border bg-white shadow-sm">
                        <div class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#FFD503]">
                            <x-icon-puzzle class="h-6 w-6" />
                        </div>
                        <div class="flex h-full w-full items-center justify-between p-5 hover:bg-[#FFFEF7]">
                            <div class="flex gap-3">
                                <p class="flex-1 text-sm font-semibold text-[#1F2937]">{{ $dimension->name }}</p>
                                <x-icon-pencil-line
                                    class="my-auto h-5 w-5 cursor-pointer text-[#1F2937]"
                                    wire:click="goToTestComponentEditPage('{{ $dimension->id }}')"
                                />
                            </div>
                            <div class="flex items-center">
                                <x-icon-list-line class="mr-2" />
                                <p class="mr-10 text-sm">{{ $dimension->total_scales }} {{ __('Skala') }}</p>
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
                        wire:key="{{ $dimension->id }}"
                    >
                        <div class="h-fit w-full rounded-xl border border-light-blue bg-[#D9ECFB] px-[30px] pt-[15px]">
                            @foreach ($dimension->scales as $scale)
                                <div class="flex h-[46px] w-full items-center gap-x-5" wire:key="{{ $scale->id }}">
                                    <div class="relative flex h-full flex-1 items-center">
                                        <p class="text-sm font-medium text-secondary-gray">
                                            {{ $scale->name }}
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

    @if ($this->tabSelected === 'scales')
        <div class="flex h-full flex-col gap-[15px] px-8">
            @foreach ($this->all_scale->scales as $index => $scale)
                <div
                    class="h-fit w-full rounded-xl border"
                    wire:key="{{ $scale->id }}"
                    x-data="{ isCollapsed: false }"
                >
                    <div class="flex h-[74px] w-full overflow-hidden rounded-xl border bg-white shadow-sm">
                        <div class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#FFD503]">
                            <x-icon-puzzle class="h-6 w-6" />
                        </div>
                        <div class="flex h-full w-full items-center justify-between p-5 hover:bg-[#FFFEF7]">
                            <div class="flex gap-3">
                                <p class="flex-1 text-sm font-semibold text-[#1F2937]">{{ $scale->name }}</p>
                                <x-icon-pencil-line
                                    class="my-auto h-5 w-5 cursor-pointer text-[#1F2937]"
                                    wire:click="goToTestComponentEditPage('{{ $scale->id }}')"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
