<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\DTO\Questions\UpdateMultipick;
use App\Services\QuestionServices;
use Livewire\Attributes\On;
use Livewire\Attributes\Locked;

new #[Layout('layouts.app')] class extends Component {
    private $questionService;
    public $content;

    #[Locked]
    public $questionCode;

    #[Locked]
    public $questionId;

    public $breadcrumbs = [];
    public $question;
    public $updated_at;
    public $updated_by;

    public $inputs = [];
    public $uniqueId = 0;

    public $subquestion_inputs = [];

    public $uniqueOptionId = 0;

    public $attachment;
    public $isShowAttachment = false;

    public $showLevelValidationMessage;
    public $showContentValidationMessage;
    public $showTextValidationMessage;
    public $show_radio_button_options = false;

    public $selected_question_level;
    public $selected_option_type;
    public $selected_option_type_child = [];
    public $options_type = [];
    public $selected_option_questions = [];

    public $first_radio_button;
    public $second_radio_button;
    public $all_options_questions = [];
    public $isDeleteModalOpen = false;
    public $delete_message = '';

    public function boot(QuestionServices $questionServices)
    {
        $this->questionService = $questionServices;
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
                'name' => 'Detail Soal',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->question = $this->questionService->getQuestionById($this->questionId);
        $this->questionCode = $this->question->code;

        $this->updated_at = date_format(new DateTime($this->question->updated_at), 'd/m/y');
        $this->updated_by = $this->question->updated_by;

        $this->getInitializeDataAfterMount();
        $this->delete_message = 'soal dengan kode' . ' ' . $this->questionCode;
    }

    public function getInitializeDataAfterMount()
    {
        $items = $this->question->choices->items[0];
        $this->show_radio_button_options = false;
        $this->content = $items->text;

        $this->options_type = [
            (object) [
                'id' => '1',
                'name' => __('Pilihan Tunggal'),
                'type' => 'option-type',
            ],
            (object) [
                'id' => '2',
                'name' => __('Pilihan Lebih dari satu'),
                'type' => 'option-type',
            ],
        ];

        if (count($items->radio_option) > 0) {
            $this->show_radio_button_options = true;
            $this->selected_option_type = (object) [
                'id' => '1',
                'name' => __('Pilihan Tunggal'),
                'type' => 'option-type',
            ];

            $this->first_radio_button = $items->radio_option[0];
            $this->second_radio_button = $items->radio_option[1];
        } else {
            $this->selected_option_type = (object) [
                'id' => '2',
                'name' => __('Pilihan Lebih dari satu'),
                'type' => 'option-type',
            ];
        }

        if ($items->subquestions) {
            $this->subquestion_inputs = array_map(
                function ($subquestion, $key) {
                    return (object) [
                        'id' => $key,
                        'title' => $subquestion['title'],
                        'text' => $subquestion['text'],
                        'mode' => $subquestion['mode'],
                        'show_option_questions' => $subquestion['show_option_questions'],
                        'options' => array_map(
                            function ($option, $key) {
                                return (object) [
                                    'id' => $key,
                                    'mode' => $option['mode'],
                                    'text' => $option['text'],
                                ];
                            },
                            $subquestion['options'],
                            array_keys($subquestion['options']),
                        ),
                        'option_question' => isset($subquestion['option_question'])
                            ? $subquestion['option_question']
                            : null,
                    ];
                },
                $items->subquestions,
                array_keys($items->subquestions),
            );

            foreach ($this->subquestion_inputs as $index => $subquestion) {
                $this->selected_option_type_child[$index] = (object) [
                    'id' => $subquestion->mode,
                    'name' => $subquestion->mode,
                ];

                $this->all_options_questions[$index] = [
                    (object) [
                        'id' => $subquestion->option_question,
                        'name' => $subquestion->option_question,
                        'type' => 'option-question',
                    ],
                    (object) [
                        'id' => $subquestion->option_question,
                        'name' => $subquestion->option_question,
                        'type' => 'option-question',
                    ],
                ];

                $this->selected_option_questions[$index] = (object) [
                    'id' => $subquestion->option_question,
                    'name' => $subquestion->option_question,
                ];
            }
        }
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        if ($selectbox_id === 'option-type') {
            $this->selected_option_type = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $this->show_radio_button_options = false;
            $this->subquestion_inputs = [];

            if ($option_id === '1') {
                $this->show_radio_button_options = true;
                $this->reset('first_radio_button');
                $this->reset('second_radio_button');
            }
        }
    }

    #[On('content already changed')]
    public function checkContentUpdate()
    {
        if ($this->content !== null) {
            $this->showContentValidationMessage = false;
        }
    }

    public function addInput()
    {
        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'text' => '',
        ];
    }

    public function removeInput($index)
    {
        $this->uniqueId--;
        unset($this->inputs[$index]);

        $this->inputs = array_values($this->inputs);
        foreach ($this->inputs as $i => $input) {
            $this->inputs[$i]->id = $i;
        }
    }

    public function addSubQuestionInput()
    {
        $this->selected_option_questions[] = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];

        $this->subquestion_inputs[] = (object) [
            'id' => count($this->subquestion_inputs),
            'title' => 'Subsoal' . ' ' . count($this->subquestion_inputs) + 1,
            'text' => '',
            'mode' => '',
            'show_option_questions' => false,
            'options' => [],
        ];

        if (count($this->subquestion_inputs) > 1) {
            foreach ($this->subquestion_inputs as $index => $subquestion) {
                if ($index >= 0) {
                    if ($subquestion->mode === '') {
                        $this->selected_option_type_child[$index] = (object) [
                            'id' => '',
                            'name' => __('Pilih'),
                        ];
                        $this->selected_option_questions[$index] = (object) [
                            'id' => '',
                            'name' => __('Pilih'),
                        ];
                    }
                }
            }
        } else {
            foreach ($this->subquestion_inputs as $index => $subquestion) {
                $this->selected_option_type_child[$index] = (object) [
                    'id' => '',
                    'name' => __('Pilih'),
                ];
                $this->selected_option_questions[$index] = (object) [
                    'id' => '',
                    'name' => __('Pilih'),
                ];
            }
        }
    }

    public function removeSubQuestionInput($index)
    {
        $last_index = count($this->subquestion_inputs) - 1;
        unset($this->subquestion_inputs[$index]);
        $this->subquestion_inputs = array_values($this->subquestion_inputs);

        if ($index === $last_index) {
            return;
        }

        foreach ($this->subquestion_inputs as $i => $input) {
            $this->subquestion_inputs[$i]->id = $i;
            $this->subquestion_inputs[$i]->title = 'Subsoal' . ' ' . $i + 1;
            $this->subquestion_inputs[$i]->text = '';
            $this->subquestion_inputs[$i]->mode = '';
            $this->subquestion_inputs[$i]->show_option_questions = false;
            $this->subquestion_inputs[$i]->options = [];
            $this->selected_option_type_child[$i] = (object) [
                'id' => '',
                'name' => __('Pilih'),
            ];
            $this->selected_option_questions[$i] = (object) [
                'id' => '',
                'name' => __('Pilih'),
            ];
        }
    }

    public function filterSubQuestionInputs($index)
    {
        $filtered_subquestion_inputs = array_values(
            array_filter($this->subquestion_inputs, function ($subquestion) use ($index) {
                return $subquestion->id <= $this->subquestion_inputs[$index]->id;
            }),
        );

        foreach ($filtered_subquestion_inputs as $i => $input) {
            $filtered_subquestion_inputs[$i]->id = $i;
        }

        return $filtered_subquestion_inputs;
    }

    public function selectOptionTypeChild($index, string $name)
    {
        $this->selected_option_type_child[$index] = (object) [
            'id' => $name,
            'name' => $name,
        ];

        $this->subquestion_inputs[$index]->mode = $name;
        $this->subquestion_inputs[$index]->options = [];

        $subquestion_before =
            $this->subquestion_inputs[$index]->id === 0 ? 0 : $this->subquestion_inputs[$index]->id - 1;

        $this->subquestion_inputs = $this->filterSubQuestionInputs($index);

        if ($name === 'Pilihan Lebih dari satu') {
            $this->uniqueOptionId = 0;
            $this->subquestion_inputs[$index]->options[] = (object) [
                'id' => $this->uniqueOptionId++,
                'text' => '',
                'mode' => $this->selected_option_type_child[$index]->name,
            ];
        }

        if ($name === 'Pilihan Tunggal') {
            $this->subquestion_inputs[$index]->options = [
                (object) [
                    'id' => 0,
                    'title' => $this->subquestion_inputs[$index]->title . ' ' . 'Opsi 1',
                    'text' => '',
                    'mode' => $this->selected_option_type_child[$index]->name,
                ],
                (object) [
                    'id' => 1,
                    'title' => $this->subquestion_inputs[$index]->title . ' ' . 'Opsi 2',
                    'text' => '',
                    'mode' => $this->selected_option_type_child[$index]->name,
                ],
            ];
        }

        if ($this->subquestion_inputs[$index]->id > 0) {
            if ($this->subquestion_inputs[$subquestion_before]->mode === 'Pilihan Tunggal') {
                $this->subquestion_inputs[$index]->show_option_questions = true;

                $this->all_options_questions[$index] = [
                    (object) [
                        'id' => $this->subquestion_inputs[$subquestion_before]->options[0]->title,
                        'name' => $this->subquestion_inputs[$subquestion_before]->options[0]->title,
                        'type' => 'option-question',
                    ],
                    (object) [
                        'id' => $this->subquestion_inputs[$subquestion_before]->options[1]->title,
                        'name' => $this->subquestion_inputs[$subquestion_before]->options[1]->title,
                        'type' => 'option-question',
                    ],
                ];

                if ($this->selected_option_type->name === 'Pilihan Lebih dari satu') {
                    if ($subquestion_before > 0) {
                        $last_item_with_options = null;
                        foreach (array_reverse($this->subquestion_inputs) as $item) {
                            if (isset($item->option_question)) {
                                $last_item_with_options = $item;
                                break;
                            }
                        }

                        $not_assigned_options = array_values(
                            array_filter($this->all_options_questions[$last_item_with_options->id], function (
                                $item,
                            ) use ($last_item_with_options) {
                                return $item->id !== $last_item_with_options->option_question;
                            }),
                        );

                        foreach ($not_assigned_options as $options) {
                            array_unshift($this->all_options_questions[$index], $options);
                        }
                    }
                }

                if ($this->selected_option_type->name === 'Pilihan Tunggal') {
                    if ($subquestion_before >= 0) {
                        $last_item_with_options = null;
                        foreach (array_reverse($this->subquestion_inputs) as $item) {
                            if (isset($item->option_question)) {
                                $last_item_with_options = $item;
                                break;
                            }
                        }

                        $not_assigned_options = array_values(
                            array_filter($this->all_options_questions[$last_item_with_options->id], function (
                                $item,
                            ) use ($last_item_with_options) {
                                return $item->id !== $last_item_with_options->option_question;
                            }),
                        );

                        foreach ($not_assigned_options as $options) {
                            array_unshift($this->all_options_questions[$index], $options);
                        }
                    }
                }
            } else {
                $this->subquestion_inputs[$index]->show_option_questions = false;
            }
        } else {
            if ($this->selected_option_type->name === 'Pilihan Tunggal') {
                $this->subquestion_inputs[$index]->show_option_questions = true;

                if ($this->selected_option_type->name === 'Pilihan Tunggal') {
                    $this->all_options_questions[$index] = [
                        (object) [
                            'id' => 'Soal Opsi 1',
                            'name' => 'Soal Opsi 1',
                            'type' => 'option-question',
                        ],
                        (object) [
                            'id' => 'Soal Opsi 2',
                            'name' => 'Soal Opsi 2',
                            'type' => 'option-question',
                        ],
                    ];
                }
            } else {
                $this->subquestion_inputs[$index]->show_option_questions = false;
            }
        }
    }

    public function selectOptionQuestions($index, string $name)
    {
        $this->selected_option_questions[$index] = (object) [
            'id' => $name,
            'name' => $name,
        ];
        $this->subquestion_inputs[$index]->option_question = $name;
    }

    public function addSubQuestionOptions($index)
    {
        $this->subquestion_inputs[$index]->options[] = (object) [
            'id' => $this->uniqueOptionId++,
            'text' => '',
            'mode' => $this->selected_option_type_child[$index]->name,
        ];
    }

    public function removeSubQuestionOption($index, $option_index)
    {
        $this->uniqueOptionId--;
        unset($this->subquestion_inputs[$index]->options[$option_index]);

        $this->subquestion_inputs[$index]->options = array_values($this->subquestion_inputs[$index]->options);

        foreach ($this->subquestion_inputs[$index]->options as $i => $option) {
            $this->subquestion_inputs[$index]->options[$i]->id = $i;
            $this->all_options_questions[$index] = [];
        }
    }

    public function checkIfAllInputValid()
    {
        if ($this->content === null || $this->content === '<p></p>') {
            $this->showContentValidationMessage = true;
            return false;
        }
    }

    public function save()
    {
        $all_input_valid = $this->checkIfAllInputValid();
        if ($all_input_valid === false) {
            return;
        }

        $radioOptions = [];
        if ($this->selected_option_type->name === 'Pilihan Tunggal') {
            if ($this->first_radio_button !== null && $this->second_radio_button !== null) {
                $radioOptions = [$this->first_radio_button, $this->second_radio_button];
            }
        }

        $newQuestion = new UpdateMultipick($this->questionId, $this->content, $radioOptions, $this->subquestion_inputs);

        $this->questionService->updateMultipickQuestion($newQuestion);
        $this->redirectRoute('question-bank', navigate: true);
    }

    public function cancel()
    {
        $this->redirectRoute('question-bank', navigate: true);
    }

    public function showDeleteModal()
    {
        $this->isDeleteModalOpen = true;
    }

    #[On('delete')]
    public function deleteQuestion($title, $data, $close)
    {
        if (! $close) {
            $this->questionService->deleteQuestionById($data);
            $this->redirectRoute('question-bank', navigate: true);
        }
        $this->isDeleteModalOpen = false;
    }
}; ?>

<div class="w-full gap-5 overflow-y-auto pl-8 pr-[56px] pt-8">
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

    <div class="flex flex-col gap-4">
        <div class="flex flex-col gap-[10px]">
            <h2 class="mt-[10px] flex items-center gap-x-4 font-quicksand text-3xl font-bold">
                {{ __('Kode Soal') }} : {{ $this->questionCode }}
                <x-badge
                    name="{{__('Most-Least')}}"
                    class="border-badge-outline-blue bg-[#DBEAFE] px-3 py-2 font-inter text-xs font-medium text-blue-ui"
                />
            </h2>

            <p class="text-sm text-secondary-gray">
                <span>{{ __('Update Terakhir') }} :</span>
                <span class="font-bold">{{ $this->updated_by }} - {{ $this->updated_at }}</span>
            </p>
        </div>

        <div class="flex flex-col gap-14">
            <div class="flex flex-col gap-5">
                <p class="text-sm text-secondary-gray">
                    {{ __('Multipick dapat berupa pilihan tunggal atau pilihan lebih dari satu.') }}
                </p>

                <div class="w-[250px]">
                    <livewire:components.selectbox
                        :data_source="$options_type"
                        :selected_option="$selected_option_type->name"
                    />
                </div>

                <div class="flex w-full flex-col gap-2">
                    <p class="text-[14px] font-semibold">{{ __('Konten Soal') }}</p>
                    <x-tiptap-editor wire:model="content"></x-tiptap-editor>
                    @if ($showContentValidationMessage)
                        <p class="space-y-1 text-sm text-red-600 dark:text-red-400">{{ __('Silahkan isi') }}</p>
                    @endif
                </div>

                <div wire:show="show_radio_button_options" class="flex flex-col space-y-5">
                    <div class="flex gap-4">
                        <div class="pt-8">
                            <input type="radio" class="my-auto h-5 w-5 cursor-not-allowed" disabled />
                        </div>

                        <div class="w-full">
                            <x-forms.input-label
                                for="first_radio_button"
                                :value="__('Opsi 1')"
                                class="font-semibold"
                            />
                            <x-forms.text-input
                                id="first_radio_button"
                                class="mt-1 w-full"
                                type="text"
                                name="first_radio_button"
                                autocomplete="off"
                                wire:model="first_radio_button"
                            />
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="pt-8">
                            <input type="radio" class="my-auto h-5 w-5 cursor-not-allowed" disabled />
                        </div>

                        <div class="w-full">
                            <x-forms.input-label
                                for="first_radio_button"
                                :value="__('Opsi 2')"
                                class="font-semibold"
                            />
                            <x-forms.text-input
                                id="second_radio_button"
                                class="mt-1 w-full"
                                type="text"
                                name="second_radio_button"
                                autocomplete="off"
                                wire:model="second_radio_button"
                            />
                        </div>
                    </div>
                </div>

                <div class="flex justify-between">
                    <p class="my-auto font-semibold">{{ __('Subsoal (Opsional)') }}</p>
                    <hr />
                    <x-buttons.primary-button
                        wire:click="addSubQuestionInput"
                        class="transition-300 rounded-lg border border-blue-ui bg-blue-ui bg-transparent px-3 py-3 text-[15px] font-medium text-blue-ui hover:bg-blue-200"
                        wire:loading.attr="disabled"
                    >
                        {{ __('Tambah Subsoal') }}
                    </x-buttons.primary-button>
                </div>

                <hr />

                @if (! empty($this->subquestion_inputs))
                    @foreach ($this->subquestion_inputs as $index => $subquestion_input)
                        <div class="flex gap-2">
                            <div
                                class="mb-2 flex flex-1 flex-col gap-4 rounded-lg border border-light-blue bg-[#D9ECFB] p-[30px]"
                            >
                                <p class="font-bold">{{ __('Subsoal ' . $index + 1) }}</p>

                                <div x-data="{ isSelectBoxOpen: false }">
                                    <div
                                        x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
                                        class="relative flex h-[47px] w-[250px] cursor-pointer items-center justify-between gap-2 rounded-lg border bg-white px-4 text-sm font-medium text-secondary-gray"
                                        ,
                                    >
                                        <p>{{ $selected_option_type_child[$index]->name }}</p>

                                        <ul
                                            wire:key="option_type_child-{{ $index }}"
                                            class="medium-scrollbar min-h-f it absolute left-0 top-[45px] z-40 flex max-h-[250px] w-full flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                                            x-show="isSelectBoxOpen"
                                        >
                                            @foreach ($options_type as $item)
                                                <li
                                                    class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-medium-gray"
                                                    wire:click="selectOptionTypeChild('{{ $index }}', '{{ $item->name }}')"
                                                >
                                                    {{ $item->name }}
                                                </li>
                                            @endforeach
                                        </ul>
                                        <x-icon-chevrons-up-down class="h-4 w-4" />
                                    </div>
                                </div>

                                @if ($subquestion_input->show_option_questions)
                                    <div class="w-80">
                                        <p class="mb-2 text-sm font-semibold">{{ __('Pilih Opsi') }}</p>
                                        <div x-data="{ isSelectBoxOpen: false }">
                                            <div
                                                x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
                                                class="relative flex h-[47px] w-[250px] cursor-pointer items-center justify-between gap-2 rounded-lg border bg-white px-4 text-sm font-medium text-secondary-gray"
                                                ,
                                            >
                                                <p>{{ $selected_option_questions[$index]->name }}</p>

                                                <ul
                                                    wire:key="option_questions-{{ $index }}"
                                                    class="medium-scrollbar min-h-f it absolute left-0 top-[45px] z-40 flex max-h-[250px] w-full flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                                                    x-show="isSelectBoxOpen"
                                                >
                                                    @foreach ($all_options_questions[$index] as $item)
                                                        <li
                                                            class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-medium-gray"
                                                            wire:click="selectOptionQuestions('{{ $index }}', '{{ $item->name }}')"
                                                        >
                                                            {{ $item->name }}
                                                        </li>
                                                    @endforeach
                                                </ul>
                                                <x-icon-chevrons-up-down class="h-4 w-4" />
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="flex w-full flex-col gap-2">
                                    <p class="text-sm font-semibold">{{ __('Konten Subsoal') }}</p>
                                    <x-tiptap-editor wire:model="subquestion_inputs.{{ $index }}.text" />
                                </div>

                                <div class="flex flex-1 flex-col gap-6">
                                    @if ($subquestion_inputs[$index]->mode === 'Pilihan Tunggal')
                                        @foreach ($subquestion_inputs[$index]->options as $option_index => $option)
                                            <div class="flex gap-4">
                                                <input
                                                    type="radio"
                                                    class="my-auto h-5 w-5 cursor-not-allowed"
                                                    disabled
                                                />
                                                <input
                                                    id="options.{{ $option_index }}"
                                                    type="text"
                                                    autocomplete="off"
                                                    wire:model="subquestion_inputs.{{ $index }}.options.{{ $option_index }}.text"
                                                    class="block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-500 focus:ring-blue-500 disabled:cursor-not-allowed disabled:opacity-50 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                                                />
                                            </div>
                                        @endforeach
                                    @endif

                                    @if ($subquestion_inputs[$index]->mode === 'Pilihan Lebih dari satu')
                                        @foreach ($subquestion_inputs[$index]->options as $option_index => $option)
                                            <div class="flex gap-4">
                                                <input
                                                    type="checkbox"
                                                    disabled
                                                    class="my-auto h-5 w-5 rounded accent-blue-ui"
                                                />
                                                <input
                                                    id="options.{{ $option_index }}"
                                                    type="text"
                                                    autocomplete="off"
                                                    wire:model="subquestion_inputs.{{ $index }}.options.{{ $option_index }}.text"
                                                    class="block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-500 focus:ring-blue-500 disabled:cursor-not-allowed disabled:opacity-50 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                                                />

                                                @if ($option_index === count($subquestion_inputs[$index]->options) - 1)
                                                    <x-buttons.primary-button
                                                        wire:click="addSubQuestionOptions({{ $index }})"
                                                        class="border-none bg-transparent"
                                                    >
                                                        <x-icon-plus class="h-7 w-7 text-gray-700" />
                                                    </x-buttons.primary-button>
                                                @else
                                                    <x-buttons.primary-button
                                                        wire:click.prevent="removeSubQuestionOption({{ $index }}, {{  $option_index}})"
                                                        class="border-none bg-transparent"
                                                    >
                                                        <x-icon-trash-2 class="h-7 w-7 cursor-pointer text-solid-red" />
                                                    </x-buttons.primary-button>
                                                @endif
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                            <x-buttons.primary-button
                                wire:click.prevent="removeSubQuestionInput({{ $index }})"
                                class="border-none bg-transparent"
                            >
                                <x-icon-trash-2 class="h-7 w-7 cursor-pointer text-solid-red" />
                            </x-buttons.primary-button>
                        </div>
                    @endforeach
                @endif
            </div>

            <div class="flex gap-2">
                <x-buttons.primary-button
                    wire:click="save"
                    class="transition-300 h-fit rounded-lg bg-blue-ui px-4 py-[14px] text-[15px] text-white hover:bg-slightly-dark-blue-ui"
                    wire:loading.attr="disabled"
                >
                    {{ __('Simpan Soal Baru') }}
                </x-buttons.primary-button>

                <x-buttons.primary-button
                    class="transition-300 h-fit border-none px-4 py-[14px] text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                    wire:click="cancel"
                >
                    {{ __('Batal') }}
                </x-buttons.primary-button>
            </div>

            <hr class="mb-2" />
            <div class="mx-auto my-4">
                <x-buttons.primary-button
                    type="button"
                    wire:click="showDeleteModal"
                    class="transition-300 flex h-fit items-center gap-x-[10px] rounded-lg border border-none bg-[#E9F5FF] bg-transparent px-3 py-3 text-[15px] text-medium-red hover:bg-red-200"
                >
                    <x-icon-trash-2 class="h-6 w-6" />
                    <span class="text-[15px] font-semibold">{{ __('Hapus Soal') }}</span>
                </x-buttons.primary-button>
            </div>
        </div>
    </div>

    @if ($this->isDeleteModalOpen)
        <livewire:components.delete-modal
            title="{{ __('Soal') }}"
            :message="$this->delete_message"
            :data="$this->questionId"
        />
    @endif
</div>
