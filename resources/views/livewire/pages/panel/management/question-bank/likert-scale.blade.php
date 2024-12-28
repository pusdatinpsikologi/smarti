<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use App\Services\questionServices;

new #[Layout('layouts.app')] class extends Component {
    private $questionServices;

    #[Locked]
    public $questionId;

    #[Locked]
    public $questionCode;

    public $breadcrumbs = [];
    public $question;
    public $updated_at;
    public $updated_by;

    public $likert_scale_settings;
    public $inputs = [];
    public $uniqueId = 0;
    public $selected_dimension = [];
    public $selected_scales = [];
    public $selected_category;
    public $questionType;

    public $level = [];
    public $minimum_scales = [];
    public $maximum_scales = [];

    public $selected_level;
    public $selected_minimum_scale;
    public $selected_maximum_scale;

    public $categories = [];
    public $dimensions = [];
    public $scales = [];
    public $isScaleNameIsSame;

    public $level_one_questions;
    public $level_two_questions;

    public function boot(questionServices $questionServices)
    {
        $this->questionServices = $questionServices;
    }

    public function mount($id)
    {
        $this->questionId = $id;

        $this->breadcrumbs = [
            (object) [
                'name' => 'Bank Soal',
                'icon' => 'user',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Detil Soal',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->question = $this->questionServices->getQuestionById($this->questionId);
        $this->questionCode = $this->question->code;

        $this->updated_at = date_format(new DateTime($this->question->updated_at), 'd/m/y');
        $this->updated_by = $this->question->updated_by;
        $this->likert_scale_settings = $this->question->likert_scale_settings[0];

        $this->level = [
            (object) [
                'id' => '1',
                'name' => '1',
                'type' => 'level',
            ],
            (object) [
                'id' => '2',
                'name' => '2',
                'type' => 'level',
            ],
        ];

        $this->minimum_scales = [
            (object) [
                'id' => 1,
                'name' => '1',
                'type' => 'minimum-scale',
            ],
            (object) [
                'id' => 2,
                'name' => '2',
                'type' => 'minimum-scale',
            ],
            (object) [
                'id' => 3,
                'name' => '3',
                'type' => 'minimum-scale',
            ],
            (object) [
                'id' => 4,
                'name' => '4',
                'type' => 'minimum-scale',
            ],
            (object) [
                'id' => 5,
                'name' => '5',
                'type' => 'minimum-scale',
            ],
            (object) [
                'id' => 6,
                'name' => '6',
                'type' => 'minimum-scale',
            ],
        ];

        $this->maximum_scales = [
            (object) [
                'id' => 1,
                'name' => '1',
                'type' => 'maximum-scale',
            ],
            (object) [
                'id' => 2,
                'name' => '2',
                'type' => 'maximum-scale',
            ],
            (object) [
                'id' => 3,
                'name' => '3',
                'type' => 'maximum-scale',
            ],
            (object) [
                'id' => 4,
                'name' => '4',
                'type' => 'maximum-scale',
            ],
            (object) [
                'id' => 5,
                'name' => '5',
                'type' => 'maximum-scale',
            ],
            (object) [
                'id' => 6,
                'name' => '6',
                'type' => 'maximum-scale',
            ],
        ];

        $this->selected_level = (object) [
            'id' => $this->likert_scale_settings->level,
            'name' => $this->likert_scale_settings->level,
            'type' => 'level',
        ];

        $this->selected_minimum_scale = (object) [
            'id' => $this->likert_scale_settings->minimum_scale,
            'name' => $this->likert_scale_settings->minimum_scale,
            'type' => 'minimum-scale',
        ];

        $this->selected_maximum_scale = (object) [
            'id' => $this->likert_scale_settings->maximum_scale,
            'name' => $this->likert_scale_settings->maximum_scale,
            'type' => 'maximum-scale',
        ];

        $this->level_one_questions = $this->likert_scale_settings->level_one_questions;
        $this->level_two_questions = $this->likert_scale_settings->level_two_questions;

        $this->categories = [
            (object) [
                'id' => 1,
                'name' => 'Normative-Activity Preferences & Perceived Competence (A)',
                'type' => 'category',
            ],
            (object) [
                'id' => 2,
                'name' => 'Normative-Occupation Preferences (PL)',
                'type' => 'category',
            ],
        ];

        $this->category_prefix = $this->question->choices->items[0]->item_code;
        $item_code = substr($this->category_prefix, 0, 2);

        $this->selected_category = (object) [
            'id' => $item_code,
            'name' =>
                $item_code === 'PL'
                    ? 'Normative-Occupation Preferences (PL)'
                    : 'Normative-Activity Preferences & Perceived Competence (A)',
            'type' => 'category',
        ];

        foreach ($this->question->choices->items as $index => $item) {
            $this->dimensions[$index] = $this->questionServices->getListOfDimension();
            $this->scales[$index] = $this->questionServices->getListOfScales($this->getDimensionName($item->item_code));

            $this->selected_dimension[] = (object) [
                'id' => $this->getDimensionName($item->item_code),
                'name' => $this->getDimensionName($item->item_code),
            ];

            $this->selected_scales[] = (object) [
                'id' => $this->getScaleName($item->item_code),
                'name' => $this->getScaleName($item->item_code),
            ];

            $this->inputs[] = (object) [
                'id' => $item->id,
                'dimension' => $this->getDimensionName($item->item_code),
                'scale' => $this->getScaleName($item->item_code),
                'item_code' => $item->item_code,
                'item_name' => $item->text,
            ];
        }
    }

    public function getDimensionName($item_code): string
    {
        if (str_contains($item_code, 'MN') || str_contains($item_code, 'SF')) {
            return 'People-Data';
        }

        if (str_contains($item_code, 'AR') || str_contains($item_code, 'HL')) {
            return 'People-Ideas';
        }

        if (str_contains($item_code, 'BD') || str_contains($item_code, 'DP')) {
            return 'Things-Data';
        }

        if (str_contains($item_code, 'MC') || str_contains($item_code, 'NO')) {
            return 'Things-Ideas';
        }

        if (
            str_contains($item_code, 'BV') ||
            str_contains($item_code, 'CR') ||
            str_contains($item_code, 'MW') ||
            str_contains($item_code, 'PS') ||
            str_contains($item_code, 'QC')
        ) {
            return 'Low Prestige';
        }

        if (
            str_contains($item_code, 'FA') ||
            str_contains($item_code, 'BY') ||
            str_contains($item_code, 'IF') ||
            str_contains($item_code, 'SC') ||
            str_contains($item_code, 'SS')
        ) {
            return 'High Prestige';
        }
    }

    public function getScaleName($item_code)
    {
        switch ($item_code) {
            case str_contains($item_code, 'SF'):
                return 'Social Facilitating';
                break;
            case str_contains($item_code, 'MN'):
                return 'Managing';
                break;
            case str_contains($item_code, 'FA'):
                return 'Financial Analysis';
                break;
            case str_contains($item_code, 'BV'):
                return 'Basic Service';
                break;
            case str_contains($item_code, 'HL'):
                return 'Helping';
                break;
            case str_contains($item_code, 'AR'):
                return 'Artistic';
                break;
            case str_contains($item_code, 'SS'):
                return 'Social Sciences';
                break;
            case str_contains($item_code, 'PS'):
                return 'Personal Service';
                break;
            case str_contains($item_code, 'BD'):
                return 'Business Detail';
                break;
            case str_contains($item_code, 'DP'):
                return 'Data Processing';
                break;
            case str_contains($item_code, 'BY'):
                return 'Business Systems';
                break;
            case str_contains($item_code, 'QC'):
                return 'Quality Control';
                break;
            case str_contains($item_code, 'NO'):
                return 'Nature/Outdoor';
                break;
            case str_contains($item_code, 'MC'):
                return 'Mechanical';
                break;
            case str_contains($item_code, 'SC'):
                return 'Science';
                break;
            case str_contains($item_code, 'CR'):
                return 'Construction/Repair';
                break;
            case str_contains($item_code, 'IF'):
                return 'Influence';
                break;
            case str_contains($item_code, 'MW'):
                return 'Manual Work';
                break;
        }
    }

    public function resetFilledInput()
    {
        $this->inputs = [];
        $this->selected_dimension = [];
        $this->selected_scales = [];

        $this->inputs[] = (object) [
            'id' => 0,
            'dimension' => '',
            'scale' => '',
            'item_code' => '',
            'item_name' => '',
        ];

        $this->selected_dimension[] = (object) [
            'id' => '',
            'name' => 'Pilih',
        ];

        $this->selected_scales[] = (object) [
            'id' => '',
            'name' => 'Pilih',
        ];
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        if ($selectbox_id === 'level') {
            $this->selected_level = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }

        if ($selectbox_id === 'category') {
            $this->selected_category = (object) [
                'id' => $option_id,
                'name' => $option_name,
                'type' => 'category',
            ];

            if (count($this->inputs) > 1 || $this->inputs[0]->item_code !== '') {
                $this->resetFilledInput();
            }
        }
    }

    public function selectDimension($index, string $name)
    {
        $this->selected_dimension[$index] = (object) [
            'id' => $name,
            'name' => $name,
        ];

        $this->inputs[$index]->dimension = $name;
        $this->scales[$index] = $this->questionServices->getListOfScales($name);
    }

    public function selectScales($index, string $name)
    {
        $this->selected_scales[$index] = (object) [
            'id' => $name,
            'name' => $name,
        ];

        $this->inputs[$index]->scale = $name;
        $category_prefix = str_contains($this->selected_category->name, 'Activity') ? 'A' : 'PL';

        if ($category_prefix === 'PL') {
            $this->inputs[$index]->item_code = $this->questionServices->getLatestNormativeOccupationPrefix(
                $category_prefix,
                $this->getScaleAbbrevations($this->selected_scales[$index]->name),
            );
        }

        if ($category_prefix === 'A') {
            $this->inputs[$index]->item_code = $this->questionServices->getLatestNormativeActivityPerceivedPrefix(
                $category_prefix,
                $this->getScaleAbbrevations($this->selected_scales[$index]->name),
            );
        }
    }

    public function getScaleAbbrevations($scale)
    {
        switch ($scale) {
            case 'Social Facilitating':
                return 'SF';
                break;
            case 'Managing':
                return 'MN';
                break;
            case 'Financial Analysis':
                return 'FA';
                break;
            case 'Basic Service':
                return 'BV';
                break;
            case 'Helping':
                return 'HL';
                break;
            case 'Artistic':
                return 'AR';
                break;
            case 'Social Sciences':
                return 'SS';
                break;
            case 'Personal Service':
                return 'PS';
                break;
            case 'Business Detail':
                return 'BD';
                break;
            case 'Data Processing':
                return 'DP';
                break;
            case 'Business Systems':
                return 'BY';
                break;
            case 'Quality Control':
                return 'QC';
                break;
            case 'Nature/Outdoor':
                return 'NO';
                break;
            case 'Mechanical':
                return 'MC';
                break;
            case 'Science':
                return 'SC';
                break;
            case 'Construction/Repair':
                return 'CR';
                break;
            case 'Influence':
                return 'IF';
                break;
            case 'Manual Work':
                return 'MW';
                break;
        }
    }

    public function addInput($index)
    {
        $increment_index = $index + 1;
        $this->dimensions[$increment_index] = $this->questionServices->getListOfDimension();
        $this->scales[$increment_index] = $this->questionServices->getListOfScales();

        $this->selected_dimension[] = (object) [
            'id' => '',
            'name' => 'Pilih',
        ];

        $this->selected_scales[] = (object) [
            'id' => '',
            'name' => 'Pilih',
        ];

        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'dimension' => '',
            'scale' => '',
            'item_code' => '',
            'item_name' => '',
        ];
    }

    public function removeInput($index)
    {
        unset($this->inputs[$index]);
        $this->inputs = array_values($this->inputs);
    }

    public function checkScaleNameIsSame($inputs)
    {
        $scales = array_map(fn ($item) => $item->scale, $inputs);
        $item_code = array_map(fn ($item) => $item->item_code, $inputs);

        if (count($scales) !== count(array_unique($scales)) && count($item_code) !== count(array_unique($item_code))) {
            return true;
        }
        return false;
    }

    public function save()
    {
        $this->isScaleNameIsSame = $this->checkScaleNameIsSame($this->inputs);
        dd($this->inputs);
    }

    public function backToDetailPage()
    {
        $this->redirectRoute('question/{id}/detail', $this->questionId, navigate: true);
    }
}; ?>

<div class="h-screen w-full gap-5 overflow-y-auto pl-8 pr-[56px] pt-8">
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

    <div class="flex flex-col gap-[30px]">
        <div class="flex flex-col gap-[10px]">
            <h2 class="mt-[10px] flex items-center gap-x-4 font-quicksand text-3xl font-bold">
                Kode Soal : {{ $this->questionCode }}
                <x-badge
                    :name="'Most-Least'"
                    class="bg-[#DBEAFE] px-3 py-2 font-inter text-xs font-medium text-blue-ui"
                />
            </h2>

            <p class="text-sm text-secondary-gray">
                <span>Update Terakhir :</span>
                <span class="font-bold">{{ $this->updated_by }} - {{ $this->updated_at }}</span>
            </p>
        </div>

        <div class="flex flex-col gap-5">
            <div class="flex w-28 flex-col gap-1" x-data="{ isDropdownOpen: false }">
                <p class="text-[14px] font-semibold">Tingkat</p>
                <livewire:components.selectbox :data_source="$level" :selected_option="$selected_level->name" />
            </div>
            <div class="flex w-full gap-x-5">
                <div class="flex w-1/2 flex-col gap-1">
                    <x-forms.input-label for="first_level" :value="__('Pertanyaan Tingkat 1')" class="font-semibold" />
                    <x-forms.text-input
                        type="text"
                        name="first_level"
                        disabled="{{ $selected_level->id === '' ? 'disabled' : '' }}"
                        wire:model="level_one_questions"
                    />
                </div>

                @if ($selected_level->id === '2')
                    <div class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label
                            for="second_level"
                            :value="__('Pertanyaan Tingkat 2')"
                            class="font-semibold"
                        />
                        <x-forms.text-input type="text" name="second_level" wire:model="level_two_questions" />
                    </div>
                @endif
            </div>
            <div class="flex flex-col gap-1">
                <p class="text-sm font-semibold">Skala</p>
                <div class="flex gap-x-5">
                    <div class="z-20 flex w-28 flex-col" x-data="{ isDropdownOpen: false }">
                        <livewire:components.selectbox
                            :data_source="$minimum_scales"
                            :selected_option="$selected_minimum_scale->name"
                            disabled="{{ $selected_level->id === '' ? 'disabled' : '' }}"
                        />
                    </div>
                    <p class="self-center">s/d</p>
                    <div class="z-20 flex w-28 flex-col" x-data="{ isDropdownOpen: false }">
                        <livewire:components.selectbox
                            :data_source="$maximum_scales"
                            :selected_option="$selected_maximum_scale->name"
                            disabled="{{ $selected_level->id === '' || $selected_minimum_scale->id === '' || $selected_minimum_scale->id === '6' ? 'disabled' : '' }}"
                        />
                    </div>
                </div>
            </div>
            <hr />

            <div class="w-96">
                <livewire:components.selectbox :data_source="$categories" :selected_option="$selected_category->name" />
            </div>

            <div class="grid w-full gap-1 rounded-lg border border-light-blue bg-[#D9ECFB] p-[30px]">
                <div class="grid w-full grid-cols-12 gap-4 text-sm font-medium">
                    <span class="col-span-2">{{ __('Dimensi') }}</span>
                    <span class="col-span-3">{{ __('Skala') }}</span>
                    <span class="col-span-2">{{ __('Kode Item') }}</span>
                    <span>Item</span>
                </div>

                @foreach ($this->inputs as $index => $input)
                    <div class="mb-2 grid grid-cols-12 gap-4" wire:key="input-{{ $input->id }}">
                        <div x-data="{ isSelectBoxOpen: false }" class="col-span-2">
                            <div
                                x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
                                @class([
                                    'relative flex h-[47px] w-[165px] items-center justify-between gap-2 rounded-lg border px-4 text-sm font-medium text-secondary-gray',
                                    'pointer-events-none bg-[#F8FAFC]' => $selected_category->id === '',
                                    'cursor-pointer bg-white' => $selected_category->id !== '',
                                ])
                            >
                                <p>{{ $selected_dimension[$index]->name }}</p>

                                <ul
                                    class="medium-scrollbar min-h-f it absolute left-0 top-[45px] z-40 flex max-h-[250px] w-full flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                                    x-show="isSelectBoxOpen"
                                >
                                    @foreach ($dimensions[$index] as $item)
                                        <li
                                            class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-medium-gray"
                                            wire:click="selectDimension('{{ $index }}', '{{ $item->name }}')"
                                        >
                                            {{ $item->name }}
                                        </li>
                                    @endforeach
                                </ul>
                                <x-icon-chevrons-up-down class="h-4 w-4" />
                            </div>
                        </div>

                        <div x-data="{ isSelectBoxOpen: false }" class="col-span-3">
                            <div
                                x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
                                @class([
                                    'relative flex h-[47px] w-full items-center justify-between gap-2 rounded-lg border px-4 text-sm font-medium text-secondary-gray',
                                    'pointer-events-none bg-[#F8FAFC]' => $selected_dimension[$index]->id === '',
                                    'cursor-pointer bg-white' => $selected_dimension[$index]->id !== '',
                                ])
                            >
                                <p>{{ $selected_scales[$index]->name }}</p>

                                <ul
                                    class="medium-scrollbar min-h-f it absolute left-0 top-[45px] z-40 flex max-h-[250px] w-full flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                                    x-show="isSelectBoxOpen"
                                >
                                    @foreach ($scales[$index] as $item)
                                        <li
                                            class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-medium-gray"
                                            wire:click="selectScales('{{ $index }}', '{{ $item->name }}')"
                                        >
                                            {{ $item->name }}
                                        </li>
                                    @endforeach
                                </ul>
                                <x-icon-chevrons-up-down class="h-4 w-4" />
                            </div>
                        </div>

                        <input
                            type="text"
                            disabled
                            wire:model.defer="inputs.{{ $index }}.item_code"
                            class="col-span-2 w-full cursor-not-allowed rounded-lg border border-gray-300 bg-[#F8FAFC] text-base font-medium text-gray-600"
                        />

                        <input
                            type="text"
                            wire:model.defer="inputs.{{ $index }}.item_name"
                            @class([
                                'col-span-4 w-full rounded-lg border border-gray-300 text-base font-medium text-gray-600',
                                'pointer-events-none bg-[#F8FAFC]' => $inputs[$index]->item_code === '',
                                'bg-white' => $inputs[$index]->item_code !== '',
                            ])
                        />

                        @if ($index === count($inputs) - 1)
                            <x-buttons.primary-button
                                wire:click="addInput({{$index}})"
                                class="w-20 border-none bg-transparent"
                                type="button"
                            >
                                <x-icon-plus class="h-7 w-7 text-gray-700" />
                            </x-buttons.primary-button>
                        @else
                            <x-buttons.primary-button
                                type="button"
                                wire:click.prevent="removeInput({{ $index }})"
                                class="border-none bg-transparent"
                            >
                                <x-icon-trash-2 class="h-7 w-7 text-solid-red" />
                            </x-buttons.primary-button>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="my-2 flex gap-2">
            <x-buttons.primary-button
                class="h-fit rounded-lg bg-blue-ui px-4 py-3 text-[15px] font-semibold text-white hover:bg-blue-600"
                wire:click="save"
            >
                Simpan Soal Baru
            </x-buttons.primary-button>

            <button
                class="transition-300 h-fit px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                wire:click="backToDetailPage"
            >
                Batal
            </button>
        </div>
    </div>
</div>
