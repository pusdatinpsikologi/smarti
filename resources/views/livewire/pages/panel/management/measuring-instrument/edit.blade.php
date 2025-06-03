<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use App\Enums\QuestionType;
use App\Services\QuestionServices;
use App\Services\QuestionCategoryService;
use App\Services\MeasuringInstrumentService;
use App\DTO\MeasuringInstrument\UpdateMeasuringInstrument;
use App\DTO\MeasuringInstrument\CreateInstruction;

new #[Layout('layouts.app')] class extends Component {
    private $measuringInstrumentService;
    private $questionCategoryService;
    private $questionService;

    public string $measuringInstrumentId;

    #[Validate('required', message: 'Silahkan isi Nama Alat Ukur')]
    public $measuringInstrumentName;
    public $selectedQuestionType;

    public $attachment;
    public $isShowAttachment = false;

    public $existing_measuring_instruments;

    public $breadcrumbs = [];
    public $questionTypeOptions;
    public $selectedInstructions = null;
    public $list_of_instruction;
    public $questionType;
    public $selected_question_index = null;

    #[Validate('required')]
    public $instructionTitle;

    #[Validate('required')]
    public $instructionContent;

    public $isAddingQuestions = false;
    public $question_type = null;

    // modal
    public $selectInstructionsModalState = false;
    public $deleteModalState;
    public $showDeleteQuestionModal = false;
    public $deleteModalData;
    public $selectQuestionModalState = false;
    public $selectSampleQuestionModalState = false;
    public $showAllQuestionTypes = false;
    public $selectInstructionsArray;
    public $question;
    public $question_types;
    public $isCreateNewInstructions;
    public $selectedQuestions;
    public $selectedSampleQuestions;
    public $list_of_question;
    public $showSampleQuestionValidationMessage = false;
    public $showContentValidationMessage = false;

    #[Url(as: 'q')]
    public $queryParamQuestion;

    public $showQuestionTypeValidationMessage = false;
    public $showQuestionsValidationMessage = false;

    public function boot(
        MeasuringInstrumentService $measuringInstrumentService,
        QuestionServices $questionService,
        QuestionCategoryService $questionCategoryService,
    ) {
        $this->measuringInstrumentService = $measuringInstrumentService;
        $this->questionService = $questionService;
        $this->questionCategoryService = $questionCategoryService;
    }

    public function setExistingMeasuringInstrumentData($id)
    {
        $this->existing_measuring_instruments = $this->measuringInstrumentService->getMeasuringInstrumentDetail($id);
        $this->measuringInstrumentName = $this->existing_measuring_instruments->name;
        $this->selectedQuestionType = $this->getQuestionType($this->existing_measuring_instruments->type);
        $this->list_of_instruction = $this->questionCategoryService->getInstructionByQuestionType(
            $this->existing_measuring_instruments->type,
        );

        $this->selectedInstructions = (object) [
            'id' => $this->existing_measuring_instruments->instruction_id,
            'title' => $this->existing_measuring_instruments->instruction_title,
            'description' => $this->existing_measuring_instruments->instruction_description,
            'sample_question_description' => $this->existing_measuring_instruments->sample_question_description,
            'sample_question_choices' => $this->existing_measuring_instruments->sample_question_choices,
            'sample_question_attachment' => $this->existing_measuring_instruments->sample_question_attachment,
            'sample_question_literature_title' =>
                $this->existing_measuring_instruments->sample_question_literature_title,
            'sample_question_literature_content' =>
                $this->existing_measuring_instruments->sample_question_literature_content,
        ];

        $this->selectedQuestions = $this->existing_measuring_instruments->questions;

        $this->list_of_question =
            $this->questionType->value !== 'Mixed'
                ? $this->questionService->getQuestionByCategory($this->questionType)
                : $this->questionService->getQuestionByCategory();

        foreach (array_column($this->selectedQuestions, 'code') as $code) {
            $this->list_of_question = array_map(function ($item) use ($code) {
                if ($item->code == $code) {
                    $item->isSelected = ! $item->isSelected;
                    $this->question = $item;
                }
                return $item;
            }, $this->list_of_question);
        }
    }

    public function mount($id)
    {
        $this->measuringInstrumentId = $id;
        $this->setExistingMeasuringInstrumentData($id);

        $this->breadcrumbs = [
            (object) [
                'name' => __('Alat Ukur'),
                'icon' => 'user',
                'is_current_page' => false,
            ],
            (object) [
                'name' => __('Ubah Alat Ukur'),
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->questionTypeOptions = [
            (object) [
                'key' => 'multiple_choice',
                'title' => __('Pilihan Ganda'),
                'icon' => 'list-line',
            ],
            (object) [
                'key' => 'multiple_choice_reading',
                'title' => __('Pilihan Ganda Bacaan'),
                'icon' => 'list-todo-white',
            ],
            (object) [
                'key' => 'essay',
                'title' => __('Essay'),
                'icon' => 'pencil-line',
            ],
            (object) [
                'key' => 'most_least',
                'title' => __('Most-Least'),
                'icon' => 'sparkles',
            ],
            (object) [
                'key' => 'likert_scale',
                'title' => __('Skala Likert'),
                'icon' => 'thumbs-up',
            ],
            (object) [
                'key' => 'multi-pick',
                'title' => __('Multi Pick'),
                'icon' => 'multi-pick',
            ],
            (object) [
                'key' => 'mixed',
                'title' => __('Mix Question'),
                'icon' => 'mix-question',
            ],
        ];

        $this->question_types = [
            (object) [
                'key' => 'multiple_choice',
                'title' => __('Pilihan Ganda'),
                'icon' => 'list-line',
            ],
            (object) [
                'key' => 'multiple_choice_reading',
                'title' => __('Pilihan Ganda Bacaan'),
                'icon' => 'list-todo-white',
            ],
            (object) [
                'key' => 'essay',
                'title' => __('Esai'),
                'icon' => 'pencil-line',
            ],
            (object) [
                'key' => 'most_least',
                'title' => __('Most-Least'),
                'icon' => 'sparkles',
            ],
            (object) [
                'key' => 'likert_scale',
                'title' => __('Skala Likert'),
                'icon' => 'thumbs-up',
            ],
            (object) [
                'key' => 'multi-pick',
                'title' => __('Multi Pick'),
                'icon' => 'multi-pick',
            ],
        ];
    }

    public function showModalQuestion()
    {
        if ($this->selectedQuestionType === 'mixed') {
            $this->showAllQuestionTypes = ! $this->showAllQuestionTypes;
        } else {
            $this->modalHandler('selectQuestionModalState');
        }
    }

    public function modalHandler($path, $question_type_selected = null)
    {
        $this->$path = ! $this->$path;
        $this->question_type =
            $question_type_selected === null
                ? $this->questionType
                : $this->getQuestionTypeMapping($question_type_selected);

        if ($this->questionType != null) {
            if ($this->questionType->value !== 'Mixed') {
                $this->list_of_question = $this->questionService->getQuestionByCategory($this->questionType->value);
                if (! empty($this->selectedQuestions)) {
                    $this->list_of_question = array_map(function ($item) {
                        foreach ($this->selectedQuestions as $selected_question) {
                            if ($item->id === $selected_question->id) {
                                $item->isSelected = ! $item->isSelected;
                            }
                        }
                        return $item;
                    }, $this->list_of_question);
                }
            }

            if ($this->questionType->value === 'Mixed') {
                $this->list_of_question = $this->questionService->getQuestionByCategory();
                if (! empty($this->selectedQuestions)) {
                    $this->list_of_question = array_map(function ($item) {
                        foreach ($this->selectedQuestions as $selected_question) {
                            if ($item->id === $selected_question->id) {
                                $item->isSelected = ! $item->isSelected;
                            }
                        }
                        return $item;
                    }, $this->list_of_question);
                }
            }

            $this->question = array_values(
                array_filter($this->list_of_question, function ($item) {
                    return $item->type === $this->question_type->value;
                }),
            )[0]; // always retrieve the first question

            $this->queryParamQuestion = '';
            $this->showContentValidationMessage = false;
            $this->showSampleQuestionValidationMessage = false;
        }
    }

    public function openInstructionModal()
    {
        $this->selectInstructionsModalState = true;
        if ($this->questionType != null) {
            $this->list_of_instruction = $this->questionCategoryService->getInstructionByQuestionType(
                $this->questionType->value,
            );

            $this->queryParamQuestion = '';
            $this->showContentValidationMessage = false;
            $this->showSampleQuestionValidationMessage = false;
        }
    }

    public function closeInstructionModal()
    {
        $this->selectInstructionsModalState = false;
    }

    public function closeQuestionsModal()
    {
        $this->selectQuestionModalState = false;
    }

    public function selectQuestionHandler($code)
    {
        $this->list_of_question = array_map(function ($item) use ($code) {
            if ($item->code == $code) {
                $item->isSelected = ! $item->isSelected;
                $this->question = $item;
            }
            return $item;
        }, $this->list_of_question);

        $selected_question = array_find($this->list_of_question, function ($item) use ($code) {
            return $item->code === $code;
        });

        if (empty($this->selectedQuestions)) {
            $this->selectedQuestions[] = $selected_question;
        } else {
            array_push($this->selectedQuestions, $selected_question);
        }
    }

    public function selectSampleQuestion($code)
    {
        $this->list_of_question = array_map(function ($item) use ($code) {
            if ($item->code == $code) {
                $item->isSelected = ! $item->isSelected;
                $this->question = $item;
            }
            return $item;
        }, $this->list_of_question);

        $this->selectedSampleQuestions = array_values(
            array_filter($this->list_of_question, function ($item) {
                return $item->isSelected;
            }),
        );
    }

    public function getQuestionType($type)
    {
        switch ($type) {
            case 'Pilihan Ganda':
                $this->questionType = QuestionType::MULTIPLE_CHOICE_TEXT;
                return 'multiple_choice';
                break;
            case 'Pilihan Ganda Bacaan':
                $this->questionType = QuestionType::MULTIPLE_CHOICE_IMAGE;
                return 'multiple_choice_reading';
                break;
            case 'Essay':
                $this->questionType = QuestionType::ESSAY;
                return 'essay';
                break;
            case 'Most-Least':
                $this->questionType = QuestionType::MOST_LEAST;
                return 'most_least';
                break;
            case 'Skala Likert':
                $this->questionType = QuestionType::LIKERT_SCALE;
                return 'likert_scale';
                break;
            case 'Multi Pick':
                $this->questionType = QuestionType::MULTIPICK;
                return 'multi-pick';
                break;
            case 'Mixed':
                $this->questionType = QuestionType::MIXED;
                return 'mixed';
                break;
        }
    }

    public function selectQuestionType()
    {
        switch ($this->selectedQuestionType) {
            case 'multiple_choice':
                $this->questionType = QuestionType::MULTIPLE_CHOICE_TEXT;
                break;
            case 'multiple_choice_reading':
                $this->questionType = QuestionType::MULTIPLE_CHOICE_IMAGE;
                break;
            case 'essay':
                $this->questionType = QuestionType::ESSAY;
                break;
            case 'most_least':
                $this->questionType = QuestionType::MOST_LEAST;
                break;
            case 'likert_scale':
                $this->questionType = QuestionType::LIKERT_SCALE;
                break;
        }

        $this->showQuestionTypeValidationMessage = false;
        $this->selectedQuestions = [];
        $this->selectedInstructions = null;
        $this->selectedSampleQuestions = [];
    }

    public function getQuestionTypeMapping($questionType)
    {
        switch ($questionType) {
            case 'multiple_choice':
                return QuestionType::MULTIPLE_CHOICE_TEXT;
                break;
            case 'multiple_choice_reading':
                return QuestionType::MULTIPLE_CHOICE_IMAGE;
                break;
            case 'essay':
                return QuestionType::ESSAY;
                break;
            case 'most_least':
                return QuestionType::MOST_LEAST;
                break;
            case 'likert_scale':
                return QuestionType::LIKERT_SCALE;
                break;
            case 'multi-pick':
                return QuestionType::MULTIPICK;
                break;
        }
    }

    public function displayQuestion($question_id)
    {
        $selected_question = array_find($this->list_of_question, function ($item) use ($question_id) {
            return $item->id === $question_id;
        });
        $this->question = $selected_question;
    }

    public function deleteQuestion($question_index)
    {
        $this->selected_question_index = $question_index;
        $this->showDeleteQuestionModal = true;
    }

    public function deleteModalHandler($instructionID, $instructionTitle)
    {
        $this->deleteModalData = (object) [
            'title' => 'Instruksi',
            'message' => $instructionTitle,
            'data' => $instructionID,
        ];

        $this->deleteModalState = true;
    }

    #[On('delete')]
    function delete(string $title, $data = null, bool $close = false)
    {
        if (! $close) {
            if ($data === 'delete-question') {
                unset($this->selectedQuestions[$this->selected_question_index]);
                $this->selectedQuestions = array_values($this->selectedQuestions);

                $this->showDeleteQuestionModal = false;
            } else {
                $this->selectedInstructions = null;
                $this->deleteModalState = false;
            }
        }

        $this->deleteModalState = false;
        $this->showDeleteQuestionModal = false;
    }

    #[On('search something')]
    public function searchQuestionsOrInstructions(string $query)
    {
        $this->queryParamQuestion = $query;

        if ($this->selectInstructionsModalState) {
            $this->list_of_instruction = $this->questionCategoryService->getInstructionByQuestionType(
                $this->questionType->value,
                $this->queryParamQuestion,
            );
        }

        $this->list_of_question = $this->questionService->getQuestionByCategory(
            $this->questionType->value === 'Mixed' ? null : $this->questionType->value,
            $this->queryParamQuestion,
        );

        if (! empty($this->selectedQuestions)) {
            $this->list_of_question = array_map(function ($item) {
                foreach ($this->selectedQuestions as $selected_question) {
                    if ($item->id === $selected_question->id) {
                        $item->isSelected = ! $item->isSelected;
                    }
                }
                return $item;
            }, $this->list_of_question);
        }
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('measuring-instrument/{id}/detail', $this->measuringInstrumentId, navigate: true);
    }

    public function selectInstruction($key)
    {
        $this->selectedInstructions = $this->list_of_instruction[$key];

        if ($this->isCreateNewInstructions) {
            $this->isCreateNewInstructions = ! $this->isCreateNewInstructions;
        }

        $this->closeInstructionModal();
    }

    public function rules()
    {
        return [
            'measuringInstrumentName' => 'required|min:5',
            'instructionTitle' => 'required|min:5',
            'instructionContent' => 'required|min:5',
        ];
    }

    public function validateAllRequiredField()
    {
        if ($this->questionType === null) {
            $this->showQuestionTypeValidationMessage = true;
            return false;
        }

        if ($this->selectedQuestions === null || empty($this->selectedQuestions)) {
            $this->showQuestionsValidationMessage = true;
            return false;
        }
    }

    public function save()
    {
        $all_field_is_valid = $this->validateAllRequiredField();
        if ($all_field_is_valid === false) {
            return;
        }

        $this->selectedQuestionIds = array_map(function ($item) {
            return $item->id;
        }, $this->selectedQuestions);

        if ($this->selectedQuestions) {
            $existingMeasuringInstrument = new UpdateMeasuringInstrument(
                $this->measuringInstrumentId,
                $this->questionType->value,
                $this->measuringInstrumentName,
                $this->selectedInstructions === null ? null : $this->selectedInstructions->id,
                array_values($this->selectedQuestionIds),
            );

            $this->measuringInstrumentService->updateMeasuringInstrument($existingMeasuringInstrument);
            $this->dispatch(
                'show-toast-success',
                title: __('Alat Ukur'),
                description: __('Alat Ukur berhasil diubah!'),
            );
            $this->dispatch('updated measuring instrument');
        }
    }

    public function createNewInstruction()
    {
        $this->reset('instructionTitle');
        $this->reset('instructionContent');
        $this->selectedSampleQuestions = null;
        $this->isCreateNewInstructions = ! $this->isCreateNewInstructions;

        if ($this->selectedInstructions) {
            $this->selectedInstructions = null;
        }
    }

    public function openSampleQuestionsModal()
    {
        $this->selectSampleQuestionModalState = true;
    }

    public function checkAllInputInstructionValid()
    {
        $this->validate([
            'instructionTitle' => 'required',
        ]);

        if ($this->instructionContent === null || $this->instructionContent === '<p></p>') {
            $this->showContentValidationMessage = true;
            return false;
        }

        if ($this->questionType->value !== 'Mixed' && empty($this->selectedSampleQuestions)) {
            $this->showSampleQuestionValidationMessage = true;
            return false;
        }
    }

    #[On('content already changed')]
    public function checkContentUpdate()
    {
        if ($this->instructionContent !== null) {
            $this->showContentValidationMessage = false;
        }
    }

    public function saveInstruction()
    {
        $all_input_valid = $this->checkAllInputInstructionValid();
        if ($all_input_valid === false) {
            return;
        }

        $new_instruction = new CreateInstruction(
            $this->instructionTitle,
            $this->instructionContent,
            $this->questionType,
            $this->selectedSampleQuestions === null ? null : $this->selectedSampleQuestions[0]->description,
            $this->selectedSampleQuestions === null ? null : $this->selectedSampleQuestions[0]->choices,
            $this->selectedSampleQuestions === null ? null : $this->selectedSampleQuestions[0]->attachment,
            $this->selectedSampleQuestions === null ? null : $this->selectedSampleQuestions[0]->literature_title,
            $this->selectedSampleQuestions === null ? null : $this->selectedSampleQuestions[0]->literature_content,
        );

        $this->selectedInstructions = $this->measuringInstrumentService->createInstruction($new_instruction);
        $this->reset('instructionTitle');
        $this->reset('instructionContent');
        $this->selectedSampleQuestions = [];
        $this->isCreateNewInstructions = false;
    }
}; ?>

<div
    @class([
        'h-screen' => $this->selectQuestionModalState || $this->selectSampleQuestionModalState || $this->selectInstructionsModalState,
        'flex w-full select-none flex-col overflow-y-auto pb-5 pl-8 pr-[56px] pt-8',
    ])
>
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

    <x-toast-success />

    <h2 class="mb-5 py-2 font-quicksand text-3xl font-bold">{{ __('Ubah Alat Ukur') }}</h2>
    <div class="*:mb-[30px]">
        <div class="w-full">
            <x-forms.input-label for="name" :value="__('Nama Alat Ukur')" class="font-semibold" />
            <x-forms.text-input
                wire:model="measuringInstrumentName"
                id="name"
                class="mt-1 block w-full"
                type="text"
                name="name"
                autofocus
                autocomplete="off"
            />
            <x-forms.input-error :messages="$errors->get('measuringInstrumentName')" class="mt-2" />
        </div>
        <div class="w-full">
            <p class="mb-[10px] text-[14px] font-semibold">{{ __('Tipe Soal') }}</p>
            <div class="mt-[10px] flex w-full gap-x-[10px]">
                @foreach ($this->questionTypeOptions as $item)
                    <label
                        for="question_type_{{ $item->key }}"
                        class="transition-300 group relative flex h-[125px] w-[125px] cursor-pointer select-none justify-center rounded-xl border-2 bg-white hover:border-blue-ui has-[:checked]:border-blue-ui has-[:checked]:*:text-blue-ui"
                    >
                        <input
                            type="radio"
                            name="question_type"
                            id="question_type_{{ $item->key }}"
                            wire:model.live="selectedQuestionType"
                            value="{{ $item->key }}"
                            class="peer hidden"
                            wire:click="selectQuestionType"
                        />
                        <x-dynamic-component
                            :component="'icon-' . $item->icon"
                            class="relative mb-[15px] mt-[25px] h-[35px] w-[35px] group-hover:text-blue-ui peer-checked:text-blue-ui"
                        />
                        <p
                            class="absolute top-[60%] text-center text-[13px] font-medium group-hover:text-blue-ui peer-checked:text-blue-ui"
                        >
                            {{ $item->title }}
                        </p>
                    </label>
                @endforeach
            </div>
            @if ($this->showQuestionTypeValidationMessage)
                <span class="error space-y-1 text-sm text-red-600 dark:text-red-400">
                    {{ __('Silahkan isi') }}
                </span>
            @endif
        </div>
        <x-cards.project-group-card
            :classNames="['card' => 'flex-col']"
            title="{{ __('Instruksi Pengerjaan') }}"
            description="{{ __('Pilih instruksi untuk alat ukur ini atau buat instruksi baru') }}"
        >
            <div class="flex w-full space-x-[10px]">
                <x-buttons.primary-button
                    :disabled="$this->selectedQuestionType === null ? true : false"
                    class="transition-300 flex h-fit w-fit items-center gap-x-[10px] rounded-lg border border-blue-ui bg-blue-ui bg-transparent px-3 py-3 text-[15px] font-medium text-blue-ui hover:bg-blue-200"
                    wire:click="openInstructionModal"
                >
                    {{ __('Pilih Instruksi') }}
                    <x-icon-chevron-right class="h-4 w-4" />
                </x-buttons.primary-button>

                <x-buttons.primary-button
                    :disabled="$this->selectedQuestionType === null ? true : false"
                    class="{{ $this->isCreateNewInstructions ? 'hidden' : '' }} h-fit w-fit  transition-300 rounded-lg border border-blue-ui bg-transparent px-3 py-3  bg-blue-ui  text-[15px] font-medium text-blue-ui hover:bg-blue-200"
                    wire:click="createNewInstruction"
                >
                    {{ __('Buat Instruksi Baru') }}
                </x-buttons.primary-button>
            </div>

            @if (! is_null($selectedInstructions) && $selectedInstructions->id !== null)
                <div class="mt-[15px] rounded-lg bg-[#F7FBFF] p-[30px]">
                    <div class="flex w-full justify-between">
                        <p class="text-lg font-semibold">{{ $selectedInstructions->title }}</p>
                        <div class="cursor-pointer rounded-full border-solid-red p-2 hover:border hover:bg-soft-red">
                            <x-icon-trash-2
                                class="h-6 w-6 cursor-pointer text-[#DC2626]"
                                wire:click="deleteModalHandler('{{ $selectedInstructions->id }}' , '{{ $selectedInstructions->title }}')"
                            />
                        </div>
                    </div>
                    <div class="mt-5">
                        <p class="mb-5 text-[15px] font-bold">{{ __('Detail Instruksi') }}</p>
                        <div class="question-desc">
                            {!! $selectedInstructions->description !!}
                        </div>
                    </div>

                    <hr class="my-5" />

                    @if ($this->questionType->value === 'Pilihan Ganda Bacaan')
                        <div>
                            <p class="mb-[10px] text-[15px] font-bold">{{ __('Detail Paragraf') }}</p>

                            <div class="flex flex-col gap-2 text-sm">
                                <p class="text-[#1F2937]">
                                    <span class="font-medium">{{ __('Judul Paragraf') }}</span>
                                    : {{ $selectedInstructions->sample_question_literature_title }}
                                </p>
                                <p class="text-[#1F2937]">
                                    <span class="font-medium">{{ __('Konten Paragraf') }}</span>
                                    : {!! $selectedInstructions->sample_question_literature_content !!}
                                </p>
                            </div>
                        </div>
                        <hr class="my-5" />
                    @endif

                    <div class="flex flex-col gap-2">
                        @if ($this->questionType->value !== 'Mixed')
                            <p class="text-[15px] font-bold">{{ __('Contoh Soal') }}</p>
                            <div class="question-desc">
                                {!! $selectedInstructions->sample_question_description !!}

                                @if (isset($selectedInstructions->sample_question_attachment))
                                    <div class="question-desc text-[#1F2937]">
                                        <img
                                            src="{{ $selectedInstructions->sample_question_attachment }}"
                                            alt="image"
                                            class="r h-fit w-72 object-cover"
                                        />
                                    </div>
                                @endif
                            </div>

                            <hr class="my-5" />
                        @endif

                        @if (! str_contains($this->questionType->value, 'Most-Least') && ! str_contains($this->questionType->value, 'Skala Likert') && ! str_contains($this->questionType->value, 'Mixed'))
                            <p class="mb-[10px] text-[15px] font-bold">{{ __('Pilihan Jawaban') }}</p>
                        @endif

                        @if (isset($selectedInstructions->sample_question_choices))
                            @if ($this->questionType->value === 'Pilihan Ganda' || $this->questionType->value === 'Pilihan Ganda Bacaan')
                                <div
                                    @class([
                                        'flex flex-wrap gap-3 gap-x-5 text-sm',
                                        'flex-col' => $selectedInstructions->sample_question_choices['items'][0]['text'] !== null,
                                    ])
                                >
                                    @foreach ($selectedInstructions->sample_question_choices['items'] as $item)
                                        @if ($item['text'] !== null)
                                            <div class="flex w-full gap-x-2">
                                                <div
                                                    wire:key="choice-{{ $item['id'] }}"
                                                    @class([
                                                        'text-sm',
                                                        'font-bold text-dark-green' => $item['checked'],
                                                    ])
                                                >
                                                    {{ ucfirst($item['text']) }}
                                                </div>
                                                <div>
                                                    @if ($item['checked'])
                                                        <p class="rounded-full bg-smooth-green p-1">
                                                            <x-icon-check class="h-3 w-3 text-tertiary-green" />
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif

                                        @if ($item['text'] === null)
                                            <div class="flex flex-col gap-y-2">
                                                <div
                                                    wire:key="{{ $item['id'] }}"
                                                    class="{{ $item['checked'] ? 'border-dark-green bg-smooth-green' : 'border-blue-ui ' }} rounded-lg border p-4"
                                                >
                                                    <img
                                                        src="{{ $item['image_url'] }}"
                                                        alt="image"
                                                        class="h-14 w-14 rounded-lg object-cover"
                                                    />
                                                </div>

                                                <div class="m-auto">
                                                    @if ($item['checked'])
                                                        <p class="h-fit w-fit rounded-full bg-smooth-green p-1">
                                                            <x-icon-check class="h-5 w-5 text-tertiary-green" />
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif

                            @if ($this->questionType->value === 'Essay')
                                <div class="flex h-fit w-full gap-2">
                                    <div class="text-sm font-bold text-dark-green">
                                        @if (is_array($selectedInstructions->sample_question_choices['answer']))
                                            @foreach ($selectedInstructions->sample_question_choices['answer'] as $answer)
                                                {{ $answer }}
                                            @endforeach
                                        @endif

                                        @if (! is_array($selectedInstructions->sample_question_choices['answer']))
                                            {{ $selectedInstructions->sample_question_choices['answer'] }}
                                        @endif
                                    </div>
                                    <div class="my-auto rounded-full bg-smooth-green p-1">
                                        <x-icon-check class="h-3 w-3 text-tertiary-green" />
                                    </div>
                                </div>
                            @endif

                            @if ($this->questionType->value === 'Most-Least' || $this->questionType->value === 'Skala Likert')
                                <div class="flex flex-col flex-wrap gap-3 gap-x-5 text-sm">
                                    <p class="text-[15px] font-bold">Item</p>

                                    @foreach ($selectedInstructions->sample_question_choices['items'] as $item)
                                        <div
                                            wire:key="{{ $item['id'] }}"
                                            class="rounded-xl border border-slight-grey px-5 py-[13px]"
                                        >
                                            <p>{!! $item['text'] !!}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            @endif

            @if ($this->isCreateNewInstructions)
                <div class="mt-[15px] rounded-lg bg-[#F7FBFF] p-[30px]">
                    <p class="mb-[10px] text-lg font-semibold">{{ __('Buat Instruksi Baru') }}</p>
                    <p class="mb-[10px] text-sm font-semibold">{{ __('Judul Instruksi') }}</p>
                    <input
                        type="text"
                        name="multiple_choice_text"
                        wire:model.live="instructionTitle"
                        class="w-full flex-1 rounded-lg border border-soft-grey text-[15px] font-medium text-secondary-gray"
                    />

                    <span class="space-y-1 text-sm text-red-600 dark:text-red-400">
                        @error('instructionTitle')
                            {{ __('Silahkan isi') }}
                        @enderror
                    </span>

                    <div class="relative mt-5 w-full">
                        <p class="mb-[10px] text-sm font-semibold">{{ __('Detail Instruksi') }}</p>
                        <x-tiptap-editor wire:model="instructionContent"></x-tiptap-editor>
                        @if ($this->showContentValidationMessage)
                            <span class="space-y-1 text-sm text-red-600 dark:text-red-400">
                                {{ __('Silahkan isi') }}
                            </span>
                        @endif
                    </div>

                    @if ($this->questionType->value !== 'Mixed')
                        <hr class="my-5" />

                        <div class="flex flex-col gap-3">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium">{{ __('Contoh Soal') }}</p>
                                <div class="flex flex-col gap-2">
                                    <x-buttons.primary-button
                                        type="button"
                                        wire:click="modalHandler('selectSampleQuestionModalState')"
                                        class="transition-300 h-fit rounded-lg border border-blue-ui px-3 py-2 text-[15px] font-semibold text-blue-ui hover:bg-blue-200"
                                    >
                                        {{ __('Pilih Contoh Soal') }}
                                    </x-buttons.primary-button>
                                    @if ($this->showSampleQuestionValidationMessage)
                                        <span class="space-y-1 text-sm text-red-600 dark:text-red-400">
                                            {{ __('Silahkan isi') }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            @if (! empty($this->selectedSampleQuestions))
                                <div class="flex flex-col gap-2 rounded-2xl bg-white p-[30px]">
                                    @if ($this->questionType->value === 'Pilihan Ganda Bacaan')
                                        <div>
                                            <p class="mb-[10px] text-[15px] font-bold">{{ __('Detail Paragraf') }}</p>

                                            <div class="flex flex-col gap-2 text-sm">
                                                <p class="text-[#1F2937]">
                                                    <span class="font-medium">{{ __('Judul Paragraf') }}</span>
                                                    : {{ $this->selectedSampleQuestions[0]->literature_title }}
                                                </p>
                                                <p class="text-[#1F2937]">
                                                    <span class="font-medium">{{ __('Konten Paragraf') }}</span>
                                                    : {!! $this->selectedSampleQuestions[0]->literature_content !!}
                                                </p>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="flex flex-col gap-2">
                                        <p class="text-sm font-bold">Detail Soal</p>
                                        <div class="question-desc">
                                            {!! $this->selectedSampleQuestions[0]->description !!}
                                        </div>
                                        @if ($this->selectedSampleQuestions[0]->attachment !== null)
                                            <div class="question-desc text-[#1F2937]">
                                                <img
                                                    src="{{ $this->selectedSampleQuestions[0]->attachment }}"
                                                    alt="image"
                                                    class="r h-fit w-72 object-cover"
                                                />
                                            </div>
                                        @endif
                                    </div>

                                    <hr class="my-4" />

                                    <div class="flex flex-col gap-2">
                                        @if (! str_contains($this->questionType->value, 'Most-Least') && ! str_contains($this->questionType->value, 'Skala Likert'))
                                            <p class="mb-[10px] text-[15px] font-bold">{{ __('Pilihan Jawaban') }}</p>
                                        @endif

                                        @if (empty($this->selectedSampleQuestions[0]->choices->items))
                                            <div class="flex h-fit w-full gap-2 text-sm">
                                                <div class="font-bold text-dark-green">
                                                    @if (is_array($this->selectedSampleQuestions[0]->choices->answer))
                                                        @foreach ($this->selectedSampleQuestions[0]->choices->answer as $answer)
                                                            {{ $answer }}
                                                        @endforeach
                                                    @endif

                                                    @if (! is_array($this->selectedSampleQuestions[0]->choices->answer))
                                                        {{ $this->selectedSampleQuestions[0]->choices->answer }}
                                                    @endif
                                                </div>
                                                <div class="my-auto rounded-full bg-smooth-green p-1">
                                                    <x-icon-check class="h-3 w-3 text-tertiary-green" />
                                                </div>
                                            </div>
                                        @endif

                                        @if (! empty($this->selectedSampleQuestions[0]->choices->items))
                                            @if ($this->questionType->value === 'Pilihan Ganda' || $this->questionType->value === 'Pilihan Ganda Bacaan')
                                                <div
                                                    @class([
                                                        'flex flex-wrap gap-3 gap-x-5 text-sm',
                                                        'flex-col' => $this->selectedSampleQuestions[0]->choices->items[0]->text !== null,
                                                    ])
                                                >
                                                    @foreach ($this->selectedSampleQuestions[0]->choices->items as $item)
                                                        @if ($item->text !== null)
                                                            <div class="flex w-full gap-x-2">
                                                                <div
                                                                    wire:key="choice-{{ $item->id }}"
                                                                    @class([
                                                                        'text-sm',
                                                                        'font-bold text-dark-green' => $item->checked,
                                                                    ])
                                                                >
                                                                    {{ ucfirst($item->text) }}
                                                                </div>
                                                                <div>
                                                                    @if ($item->checked)
                                                                        <p class="rounded-full bg-smooth-green p-1">
                                                                            <x-icon-check
                                                                                class="h-3 w-3 text-tertiary-green"
                                                                            />
                                                                        </p>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endif

                                                        @if ($item->text === null)
                                                            <div class="flex flex-col gap-y-2">
                                                                <div
                                                                    wire:key="{{ $item->id }}"
                                                                    class="{{ $item->checked ? 'border-dark-green bg-smooth-green' : 'border-blue-ui ' }} rounded-lg border p-4"
                                                                >
                                                                    <img
                                                                        src="{{ $item->image_url }}"
                                                                        alt="image"
                                                                        class="h-14 w-14 rounded-lg object-cover"
                                                                    />
                                                                </div>

                                                                <div class="m-auto">
                                                                    @if ($item->checked)
                                                                        <p
                                                                            class="h-fit w-fit rounded-full bg-smooth-green p-1"
                                                                        >
                                                                            <x-icon-check
                                                                                class="h-5 w-5 text-tertiary-green"
                                                                            />
                                                                        </p>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            @endif

                                            @if ($this->questionType->value === 'Most-Least' || $this->questionType->value === 'Skala Likert')
                                                <div class="flex flex-col flex-wrap gap-3 gap-x-5 text-sm">
                                                    <p class="text-[15px] font-bold">Item</p>

                                                    @foreach ($this->selectedSampleQuestions[0]->choices->items as $item)
                                                        <div
                                                            wire:key="{{ $item->id }}"
                                                            class="rounded-xl border border-slight-grey px-5 py-[13px]"
                                                        >
                                                            <p>{!! $item->text !!}</p>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>

                        <hr class="mt-5" />
                    @endif

                    <x-buttons.primary-button
                        type="button"
                        wire:click="saveInstruction"
                        class="transition-300 mt-5 h-fit rounded-lg border border-blue-ui px-4 py-3.5 text-[15px] font-semibold text-blue-ui hover:bg-blue-200"
                    >
                        {{ __('Simpan Instruksi') }}
                    </x-buttons.primary-button>
                    <button
                        class="transition-300 h-fit border-none px-4 py-3.5 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                        wire:click="modalHandler('isCreateNewInstructions')"
                    >
                        {{ __('Batal') }}
                    </button>
                </div>
            @endif
        </x-cards.project-group-card>

        <x-cards.project-group-card
            :classNames="['card' => ' max-h-fit flex flex-col items-center justify-center']"
            title="{{ __('Soal') }}"
            description="{{ __('Pilih soal-soal yang akan masukan ke dalam alat ukur ini') }}"
        >
            @if (empty($selectedQuestions))
                <x-icon-e-commerce-03 />
                <x-buttons.primary-button
                    :disabled="$this->selectedQuestionType === null ? true : false"
                    class="transition-300 flex h-fit items-center gap-x-[10px] rounded-lg border border-blue-ui bg-[#E9F5FF] bg-transparent px-3 py-3 text-[15px] text-blue-ui hover:bg-blue-200"
                    wire:click="showModalQuestion"
                >
                    <x-icon-plus />
                    {{ __('Tambah Soal') }}
                </x-buttons.primary-button>

                @if ($this->showQuestionsValidationMessage)
                    <span class="error space-y-1 text-sm text-red-600 dark:text-red-400">
                        {{ __('Silahkan isi') }}
                    </span>
                @endif
            @else
                <div class="max-h-[280px] w-full space-y-[15px] overflow-y-auto">
                    @foreach ($selectedQuestions as $index => $question)
                        <div class="flex gap-2">
                            <div
                                @class([
                                    'h-fit w-[92%] max-w-[92%] cursor-pointer rounded-xl border odd:bg-white even:bg-soft-blue-sky',
                                    'hover:bg-medium-green' => $question->level === 'Easy',
                                    'hover:bg-light-yellow' => $question->level === 'Medium',
                                    'hover:bg-red-100' => $question->level === 'Hard',
                                ])
                                wire:key="{{ $question->id }}"
                            >
                                <div class="flex h-[74px] w-full overflow-hidden rounded-xl border shadow-sm">
                                    <div class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#CFDEE9]">
                                        <x-icon-file-text class="h-[28px] w-[28px] text-[#000000]" />
                                    </div>
                                    <div class="flex h-full w-full items-center overflow-hidden p-5">
                                        <div class="flex min-w-0 flex-1 gap-x-5">
                                            <div class="h-full shrink-0 pr-[13px]">
                                                <p
                                                    class="text-xs text-[#4e586d]"
                                                    class="min-w-[130px] text-xs text-[#6B7280]"
                                                >
                                                    {{ __('Kode Soal') }}
                                                </p>
                                                <p class="mt-px text-sm font-semibold text-[#1F2937]">
                                                    {{ $question->code }}
                                                </p>
                                            </div>
                                            <div
                                                class="h-full min-w-0 max-w-full shrink grow overflow-hidden font-semibold text-[#1F2937]"
                                            >
                                                <p class="text-xs text-[#6B7280]">{{ __('Soal') }}</p>
                                                <div class="question-description mt-px">
                                                    {!! $question->description !!}
                                                </div>
                                            </div>
                                            <div class="h-full shrink-0">
                                                <p class="min-w-[110px] text-xs text-[#6B7280]">{{ __('Level') }}</p>
                                                <p
                                                    @class([
                                                        'mt-px text-sm font-semibold',
                                                        'text-solid-green' => $question->level === 'Easy',
                                                        'text-yellow-ui' => $question->level === 'Medium',
                                                        'text-solid-red' => $question->level === 'Hard',
                                                    ])
                                                >
                                                    {{ $question->level }}
                                                </p>
                                            </div>
                                        </div>
                                        <x-icon-chevron-right
                                            height="17"
                                            class="transition-300 h-6 w-6 shrink-0 cursor-pointer text-[#1F2937]"
                                        />
                                    </div>
                                </div>
                            </div>
                            <div class="my-auto">
                                <x-icon-trash-2
                                    class="h-6 w-6 cursor-pointer text-[#DC2626]"
                                    wire:click="deleteQuestion('{{ $index }}')"
                                />
                            </div>
                        </div>
                    @endforeach

                    <div class="flex w-full justify-end">
                        <button
                            class="transition-300 flex h-fit items-center gap-x-[10px] rounded-lg border border-blue-ui bg-[#E9F5FF] px-3 py-3 text-[15px] text-blue-ui hover:bg-blue-200"
                            wire:click="showModalQuestion"
                        >
                            <x-icon-plus class="h-5 w-5" />
                            {{ __('Tambah Soal') }}
                        </button>
                    </div>
                </div>
            @endif
        </x-cards.project-group-card>

        <button
            class="transition-300 mt-5 h-fit rounded-lg bg-blue-ui px-4 py-3.5 text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
            wire:click="save"
        >
            {{ __('Simpan Alat Ukur') }}
        </button>
        <button
            class="transition-300 h-fit border-none px-4 py-3.5 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
            wire:click="backToPreviousPage"
        >
            {{ __('Batal') }}
        </button>
    </div>

    {{-- INSTRUCTION MODAL --}}
    @if ($this->selectInstructionsModalState)
        <div
            class="fixed left-0 top-0 z-50 flex h-full w-full items-center justify-center bg-black/40"
            wire:click="closeInstructionModal"
        >
            <div
                @class([
                    'thin-scrollbar w-[80%] overflow-y-auto rounded-lg bg-[#F7F7F7] px-[50px] py-[40px]',
                    'h-auto' => count($this->list_of_instruction) < 5,
                    'h-[60%]' => count($this->list_of_instruction) >= 5,
                ])
                onclick="event.stopPropagation()"
            >
                <h2 class="font-quicksand text-3xl font-bold">{{ __('Pilih Instruksi') }}</h2>
                <div class="flex w-full items-center justify-between">
                    <x-badge
                        name="{{ __('Tipe Soal') }}: {{$this->questionType}}"
                        class="h-fit border-badge-outline-blue bg-[#DBEAFE] px-3 py-1 text-xs text-badge-blue"
                    />
                    <livewire:components.search placeholder="{{ __('Cari Judul Instruksi') }}" />
                </div>
                <div class="mt-5 flex w-full flex-col gap-y-[15px]">
                    @foreach ($this->list_of_instruction as $index => $instruction)
                        <div
                            x-data="{ isCollapsed: false }"
                            wire:key="{{ $instruction->id }}"
                            class="h-fit w-full cursor-pointer rounded-xl odd:bg-white even:bg-soft-green hover:bg-soft-green"
                        >
                            <div class="flex h-[74px] w-full overflow-hidden rounded-xl border shadow-sm">
                                <div class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#CFE9DA]">
                                    <x-icon-book-open class="h-[34px] w-[34px] text-[#000000]" />
                                </div>
                                <div class="flex w-full items-center px-5" x-on:click="isCollapsed = ! isCollapsed">
                                    <div class="flex min-w-0 flex-1 gap-x-5">
                                        <div class="h-full flex-1 shrink-0 pr-[13px]">
                                            <p
                                                class="text-xs text-[#4e586d]"
                                                class="min-w-[130px] text-xs text-[#6B7280]"
                                            >
                                                {{ __('Judul Instruksi') }}
                                            </p>
                                            <p class="mt-px font-semibold text-[#1F2937]">
                                                {{ $instruction->title }}
                                            </p>
                                        </div>
                                    </div>
                                    <div :class="isCollapsed ? 'rotate-90' : 'rotate-0'">
                                        <x-icon-chevron-right
                                            height="17"
                                            class="transition-300 h-[35px] w-[35px] shrink-0 cursor-pointer text-[#1F2937]"
                                        />
                                    </div>
                                </div>
                            </div>
                            <div
                                class="h-fit w-full space-y-[30px] rounded-b-xl rounded-t-none bg-white p-[30px]"
                                x-show="isCollapsed"
                            >
                                <div>
                                    <p class="mb-5 text-[15px] font-bold">{{ __('Detail Instruksi') }}</p>
                                    <div class="question-desc">
                                        {!! $instruction->description !!}
                                    </div>
                                </div>
                                <hr />

                                @if ($instruction->sample_question_literature_title !== null && $instruction->sample_question_literature_content !== null)
                                    <div>
                                        <p class="mb-[10px] text-[15px] font-bold">{{ __('Detail Paragraf') }}</p>

                                        <div class="flex flex-col gap-2 text-sm">
                                            <p class="text-[#1F2937]">
                                                <span class="font-medium">{{ __('Judul Paragraf') }}</span>
                                                : {{ $instruction->sample_question_literature_title }}
                                            </p>
                                            <p class="text-[#1F2937]">
                                                <span class="font-medium">{{ __('Konten Paragraf') }}</span>
                                                : {!! $instruction->sample_question_literature_content !!}
                                            </p>
                                        </div>
                                    </div>
                                @endif

                                <div>
                                    <p class="mb-5 text-[15px] font-bold">{{ __('Contoh Soal') }}</p>
                                    <div class="question-desc">
                                        {!! $instruction->sample_question_description !!}
                                    </div>

                                    @if ($instruction->sample_question_attachment !== null)
                                        <div class="question-desc text-[#1F2937]">
                                            <img
                                                src="{{ $instruction->sample_question_attachment }}"
                                                alt="image"
                                                class="r h-fit w-52 object-cover"
                                            />
                                        </div>
                                    @endif
                                </div>

                                <div>
                                    @if (! str_contains($this->questionType->value, 'Most-Least') && ! str_contains($this->questionType->value, 'Skala Likert'))
                                        <p class="mb-[10px] text-[15px] font-bold">{{ __('Pilihan Jawaban') }}</p>
                                    @endif

                                    @if ($instruction->sample_question_choices !== null)
                                        @if ($this->questionType->value === 'Pilihan Ganda' || $this->questionType->value === 'Pilihan Ganda Bacaan')
                                            <div
                                                @class([
                                                    'flex flex-wrap gap-3 gap-x-5 text-sm',
                                                    'flex-col' => $instruction->sample_question_choices['items'][0]['text'] !== null,
                                                ])
                                            >
                                                @foreach ($instruction->sample_question_choices['items'] as $item)
                                                    @if ($item['text'] !== null)
                                                        <div class="flex w-full gap-x-2">
                                                            <div
                                                                wire:key="choice-{{ $item['id'] }}"
                                                                @class([
                                                                    'text-sm',
                                                                    'font-bold text-dark-green' => $item['checked'],
                                                                ])
                                                            >
                                                                {{ ucfirst($item['text']) }}
                                                            </div>
                                                            <div>
                                                                @if ($item['checked'])
                                                                    <p class="rounded-full bg-smooth-green p-1">
                                                                        <x-icon-check
                                                                            class="h-3 w-3 text-tertiary-green"
                                                                        />
                                                                    </p>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endif

                                                    @if ($item['text'] === null)
                                                        <div class="flex flex-col gap-y-2">
                                                            <div
                                                                wire:key="{{ $item['id'] }}"
                                                                class="{{ $item['checked'] ? 'border-dark-green bg-smooth-green' : 'border-blue-ui ' }} rounded-lg border p-4"
                                                            >
                                                                <img
                                                                    src="{{ $item['image_url'] }}"
                                                                    alt="image"
                                                                    class="h-14 w-14 rounded-lg object-cover"
                                                                />
                                                            </div>

                                                            <div class="m-auto">
                                                                @if ($item['checked'])
                                                                    <p
                                                                        class="h-fit w-fit rounded-full bg-smooth-green p-1"
                                                                    >
                                                                        <x-icon-check
                                                                            class="h-5 w-5 text-tertiary-green"
                                                                        />
                                                                    </p>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @endif

                                        @if ($this->questionType->value === 'Essay')
                                            <div class="flex h-fit w-full gap-2">
                                                <div class="text-sm font-bold text-dark-green">
                                                    @if (is_array($instruction->sample_question_choices['answer']))
                                                        @foreach ($instruction->sample_question_choices['answer'] as $answer)
                                                            {{ $answer }}
                                                        @endforeach
                                                    @endif

                                                    @if (! is_array($instruction->sample_question_choices['answer']))
                                                        {{ $instruction->sample_question_choices['answer'] }}
                                                    @endif
                                                </div>
                                                <div class="my-auto rounded-full bg-smooth-green p-1">
                                                    <x-icon-check class="h-3 w-3 text-tertiary-green" />
                                                </div>
                                            </div>
                                        @endif

                                        @if ($this->questionType->value === 'Most-Least' || $this->questionType->value === 'Skala Likert')
                                            <div class="flex flex-col flex-wrap gap-3 gap-x-5 text-sm">
                                                <p class="text-[15px] font-bold">Item</p>

                                                @foreach ($instruction->sample_question_choices['items'] as $item)
                                                    <div
                                                        wire:key="{{ $item['id'] }}"
                                                        class="rounded-xl border border-slight-grey px-5 py-[13px]"
                                                    >
                                                        <p>{!! $item['text'] !!}</p>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    @endif
                                </div>
                                <div class="flex w-full justify-end">
                                    <button
                                        class="transition-300 hover:bg- h-fit w-fit rounded-lg border border-blue-ui bg-transparent px-3 py-3 text-[15px] font-medium text-blue-ui hover:bg-blue-200"
                                        wire:click="selectInstruction('{{ $index }}')"
                                    >
                                        {{ __('Pilih Instruksi Ini') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @if (empty($this->list_of_instruction))
                        <div>
                            <span>Instruksi Tidak Tersedia.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- QUESTION LIST MODAL --}}
    @if ($this->selectQuestionModalState)
        <div class="absolute left-0 top-0 z-20 h-screen w-full bg-black/40 p-5">
            <div
                class="flex h-full w-full flex-col overflow-hidden rounded-lg bg-[#D9ECFB]"
                onclick="event.stopPropagation()"
            >
                <div class="flex w-full flex-1 overflow-hidden">
                    <div class="thin-scrollbar w-1/2 overflow-y-auto bg-[#F5F5F5] px-[30px] pt-[30px]">
                        <h2 class="font-quicksand text-3xl font-bold">{{ __('Pilih Bank Soal') }}</h2>
                        <div class="flex w-full items-center justify-between">
                            <x-badge
                                name="Tipe Soal: {{$this->questionType}}"
                                class="h-fit border-badge-outline-blue bg-[#DBEAFE] px-3 py-1 text-xs text-badge-blue"
                            />
                            <livewire:components.search placeholder="{{ __('Cari Kode Soal') }}" />
                        </div>
                        @foreach ($this->list_of_question as $question)
                            @if ($question->type === $this->question_type->value)
                                <div
                                    wire:key="{{ $question->id }}"
                                    class="my-[10px] flex h-[75px] w-full cursor-pointer overflow-hidden rounded-xl border shadow-sm"
                                    wire:click="displayQuestion('{{ $question->id }}')"
                                >
                                    <div
                                        @class([
                                            'flex h-full w-[62px] shrink-0 items-center justify-center ',
                                            'bg-[#D6F2EC]' => $question->isSelected,
                                            'bg-[#CFDEE9]' => $question->isSelected === false,
                                        ])
                                    >
                                        @if ($question->isSelected)
                                            <x-icon-check class="h-7 w-7 text-[#000000]" />
                                        @else
                                            <x-icon-file-text class="h-7 w-7 text-[#000000]" />
                                        @endif
                                    </div>
                                    <div
                                        @class([
                                            'flex w-full max-w-full flex-col justify-center overflow-hidden px-5 hover:bg-[#F9FFFE]',
                                            'bg-white' => $question->isSelected == false,
                                            'bg-[#F9FFFE]' => $question->isSelected,
                                        ])
                                    >
                                        <div class="flex gap-x-10">
                                            <p class="text-xs text-[#6B7280]">
                                                {{ __('Kode Soal') }}
                                                <span class="font-bold text-blue-ui">{{ $question->code }}</span>
                                            </p>
                                            <p class="text-xs text-[#6B7280]">
                                                {{ __('Level') }}
                                                <span
                                                    @class([
                                                        'font-bold',
                                                        'text-solid-green' => $question->level === 'Easy',
                                                        'text-yellow-ui' => $question->level === 'Medium',
                                                        'text-solid-red' => $question->level === 'Hard',
                                                    ])
                                                >
                                                    {{ $question->level }}
                                                </span>
                                            </p>
                                        </div>
                                        <hr class="my-[5px]" />

                                        <div
                                            class="question-desc overflow-hidden text-ellipsis whitespace-nowrap text-sm font-semibold text-[#1F2937]"
                                        >
                                            {!! $question->description !!}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach

                        @if (empty($this->list_of_question))
                            <div class="flex h-full items-center justify-center">
                                <span>{{ __('Soal tidak tersedia') }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- QUESTION DETAIL --}}
                    <div class="thin-scrollbar w-1/2 space-y-5 overflow-hidden overflow-y-auto bg-white p-[30px]">
                        <div class="flex gap-x-10">
                            <p class="text-xs text-[#6B7280]">
                                {{ __('Kode Soal') }}
                                <span class="font-bold text-blue-ui">{{ $this->question->code }}</span>
                            </p>
                            <p class="text-xs text-[#6B7280]">
                                {{ __('Level') }}
                                <span
                                    @class([
                                        'font-bold',
                                        'text-solid-green' => $this->question->level === 'Easy',
                                        'text-yellow-ui' => $this->question->level === 'Medium',
                                        'text-solid-red' => $this->question->level === 'Hard',
                                    ])
                                >
                                    {{ $this->question->level }}
                                </span>
                            </p>
                        </div>
                        <hr />

                        @if ($this->questionType->value === 'Pilihan Ganda Bacaan' || $this->question_type->value === 'Pilihan Ganda Bacaan')
                            <div>
                                <p class="mb-[10px] text-[15px] font-bold">{{ __('Detail Paragraf') }}</p>

                                <div class="flex flex-col gap-2 text-sm">
                                    <p class="text-[#1F2937]">
                                        <span class="font-medium">{{ __('Judul Paragraf') }}</span>
                                        : {{ $this->question->literature_title }}
                                    </p>
                                    <p class="text-[#1F2937]">
                                        <span class="font-medium">{{ __('Konten Paragraf') }}</span>
                                        : {!! $this->question->literature_content !!}
                                    </p>
                                </div>
                            </div>
                        @endif

                        <div>
                            <p class="mb-[10px] text-[15px] font-bold">{{ __('Detail Soal') }}</p>

                            <div class="flex flex-col gap-2">
                                <div class="question-desc text-sm text-[#1F2937]">
                                    {!! $this->question->description !!}
                                </div>

                                @if ($this->question->attachment !== null)
                                    <div class="question-desc text-[#1F2937]">
                                        <img
                                            src="{{ $this->question->attachment }}"
                                            alt="image"
                                            class="r h-fit w-52 object-cover"
                                        />
                                    </div>
                                @endif
                            </div>
                        </div>

                        <hr />

                        @if (! str_contains($this->questionType->value, 'Most-Least') && ! str_contains($this->questionType->value, 'Skala Likert') && ! str_contains($this->questionType->value, 'Multi Pick') && $this->question_type->value !== 'Multi Pick')
                            <p class="mb-[10px] text-[15px] font-bold">{{ __('Pilihan Jawaban') }}</p>
                        @endif

                        @if (empty($this->question->choices->items))
                            <div class="flex h-fit w-full gap-2">
                                <div class="text-sm font-bold text-dark-green">
                                    @if (is_array($this->question->choices->answer))
                                        @foreach ($this->question->choices->answer as $answer)
                                            {{ $answer }}
                                        @endforeach
                                    @endif

                                    @if (! is_array($this->question->choices->answer))
                                        {{ $this->question->choices->answer }}
                                    @endif
                                </div>
                                <div class="my-auto rounded-full bg-smooth-green p-1">
                                    <x-icon-check class="h-3 w-3 text-tertiary-green" />
                                </div>
                            </div>
                        @endif

                        @if ($this->question->choices->items)
                            @if ($this->questionType->value === 'Pilihan Ganda' ||
                                $this->questionType->value === 'Pilihan Ganda Bacaan' ||
                                $this->question_type->value === 'Pilihan Ganda Bacaan' ||
                                $this->question_type->value === 'Pilihan Ganda')
                                <div
                                    @class([
                                        'flex flex-wrap gap-3 gap-x-5 text-sm',
                                        'flex-col' => $this->question->choices->items[0]->text !== null,
                                    ])
                                >
                                    @foreach ($this->question->choices->items as $key => $item)
                                        @php
                                            $prefix = '';
                                            if ($key === 0) {
                                                $prefix = 'a.';
                                            }
                                            if ($key === 1) {
                                                $prefix = 'b.';
                                            }
                                            if ($key === 2) {
                                                $prefix = 'c.';
                                            }
                                            if ($key === 3) {
                                                $prefix = 'd.';
                                            }
                                            if ($key === 4) {
                                                $prefix = 'e.';
                                            }
                                        @endphp

                                        @if ($item->text !== null)
                                            <div class="flex w-full gap-x-2">
                                                <div
                                                    wire:key="choice-{{ $item->id }}"
                                                    @class([
                                                        'text-sm',
                                                        'font-bold text-dark-green' => $item->checked,
                                                    ])
                                                >
                                                    {{ $prefix . ' ' . ucfirst($item->text) }}
                                                </div>
                                                <div>
                                                    @if ($item->checked)
                                                        <p class="rounded-full bg-smooth-green p-1">
                                                            <x-icon-check class="h-3 w-3 text-tertiary-green" />
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif

                                        @if ($item->text === null)
                                            <div class="flex flex-col gap-y-2">
                                                <div
                                                    wire:key="{{ $item->id }}"
                                                    class="{{ $item->checked ? 'border-dark-green bg-smooth-green' : 'border-blue-ui ' }} rounded-lg border p-4"
                                                >
                                                    <img
                                                        src="{{ $item->image_url }}"
                                                        alt="image"
                                                        class="h-14 w-14 rounded-lg object-cover"
                                                    />
                                                </div>

                                                <div class="m-auto">
                                                    @if ($item->checked)
                                                        <p class="h-fit w-fit rounded-full bg-smooth-green p-1">
                                                            <x-icon-check class="h-5 w-5 text-tertiary-green" />
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif

                            @if ($this->questionType->value === 'Most-Least' ||
                                $this->questionType->value === 'Skala Likert' ||
                                $this->question_type->value === 'Most-Least' ||
                                $this->question_type->value === 'Skala Likert')
                                <div class="flex flex-col flex-wrap gap-3 gap-x-5 text-sm">
                                    <p class="text-[15px] font-bold">Item</p>

                                    @foreach ($this->question->choices->items as $item)
                                        <div
                                            wire:key="{{ $item->id }}"
                                            class="rounded-xl border border-slight-grey px-5 py-[13px]"
                                        >
                                            <p>{!! $item->text !!}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @endif

                        @if ($this->question->isSelected === false)
                            <button
                                class="transition-300 h-fit rounded-lg border border-blue-ui px-3 py-3 text-sm font-semibold text-blue-ui hover:bg-blue-200"
                                wire:click="selectQuestionHandler('{{ $this->question->code }}')"
                            >
                                {{ __('Pilih Soal Ini') }}
                            </button>
                        @else
                            <button
                                class="transition-300 h-fit rounded-lg border border-medium-red px-3 py-3 text-sm font-semibold text-medium-red hover:bg-red-200"
                                wire:click="selectQuestionHandler('{{ $this->question->code }}')"
                            >
                                {{ __('Batal') }}
                            </button>
                        @endif
                    </div>
                </div>
                <div class="flex h-fit w-full justify-end px-5 py-[15px]">
                    <button
                        class="transition-300 h-fit rounded-lg border border-blue-ui px-3 py-3 text-[15px] font-semibold text-blue-ui hover:bg-blue-200"
                        wire:click="closeQuestionsModal"
                    >
                        {{ __('Kembali ke Alat Ukur') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- SAMPLE QUESTION MODAL --}}
    @if ($this->selectSampleQuestionModalState)
        <div class="absolute left-0 top-0 h-screen w-full bg-black/40 p-5 backdrop-blur-md">
            <div
                class="flex h-full w-full flex-col overflow-hidden rounded-lg bg-[#D9ECFB]"
                onclick="event.stopPropagation()"
            >
                <div class="flex w-full flex-1 overflow-hidden">
                    <div class="thin-scrollbar w-1/2 overflow-y-auto bg-[#F5F5F5] px-[30px] pt-[30px]">
                        <h2 class="font-quicksand text-3xl font-bold">{{ __('Pilih Bank Soal') }}</h2>
                        <div class="flex w-full items-center justify-between">
                            <x-badge
                                name="{{ __('Tipe Soal') }}: {{$this->questionType}}"
                                class="h-fit border-badge-outline-blue bg-[#DBEAFE] px-3 py-1 text-xs text-badge-blue"
                            />
                            <livewire:components.search placeholder="{{ __('Cari Kode Soal') }}" />
                        </div>
                        @foreach ($this->list_of_question as $question)
                            <div
                                wire:key="{{ $question->id }}"
                                class="my-[10px] flex h-[75px] w-full cursor-pointer overflow-hidden rounded-xl border shadow-sm"
                                wire:click="displayQuestion('{{ $question->id }}')"
                            >
                                <div
                                    @class([
                                        'flex h-full w-[62px] shrink-0 items-center justify-center ',
                                        'bg-[#D6F2EC]' => $question->isSelected,
                                        'bg-[#CFDEE9]' => $question->isSelected === false,
                                    ])
                                >
                                    @if ($question->isSelected)
                                        <x-icon-check class="h-7 w-7 text-[#000000]" />
                                    @else
                                        <x-icon-file-text class="h-7 w-7 text-[#000000]" />
                                    @endif
                                </div>
                                <div
                                    @class([
                                        'flex w-full max-w-full flex-col justify-center overflow-hidden px-5 hover:bg-[#F9FFFE]',
                                        'bg-white' => $question->isSelected == false,
                                        'bg-[#F9FFFE]' => $question->isSelected,
                                    ])
                                >
                                    <div class="flex gap-x-10">
                                        <p class="text-xs text-[#6B7280]">
                                            {{ __('Kode Soal') }}
                                            <span class="font-bold text-blue-ui">{{ $question->code }}</span>
                                        </p>
                                        <p class="text-xs text-[#6B7280]">
                                            {{ __('Level') }}
                                            <span
                                                @class([
                                                    'font-bold',
                                                    'text-solid-green' => $question->level === 'Easy',
                                                    'text-yellow-ui' => $question->level === 'Medium',
                                                    'text-solid-red' => $question->level === 'Hard',
                                                ])
                                            >
                                                {{ $question->level }}
                                            </span>
                                        </p>
                                    </div>
                                    <hr class="my-[5px]" />

                                    <div
                                        class="question-desc overflow-hidden text-ellipsis whitespace-nowrap text-sm font-semibold text-[#1F2937]"
                                    >
                                        @if ($question->type === 'Skala Likert')
                                            {!! $question->settings->level_description[1]->name !!}
                                        @else
                                            {!! $question->description !!}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        @if (empty($this->list_of_question))
                            <div class="flex h-full items-center justify-center">
                                <span>{{ __('Soal tidak tersedia') }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- QUESTION DETAIL --}}
                    <div class="thin-scrollbar w-1/2 space-y-5 overflow-hidden overflow-y-auto bg-white p-[30px]">
                        <div class="flex gap-x-10">
                            <p class="text-xs text-[#6B7280]">
                                {{ __('Kode Soal') }}
                                <span class="font-bold text-blue-ui">{{ $this->question->code }}</span>
                            </p>
                            <p class="text-xs text-[#6B7280]">
                                {{ __('Level') }}
                                <span
                                    @class([
                                        'font-bold',
                                        'text-solid-green' => $this->question->level === 'Easy',
                                        'text-yellow-ui' => $this->question->level === 'Medium',
                                        'text-solid-red' => $this->question->level === 'Hard',
                                    ])
                                >
                                    {{ $this->question->level }}
                                </span>
                            </p>
                        </div>
                        <hr />

                        @if ($this->questionType->value === 'Pilihan Ganda Bacaan')
                            <div>
                                <p class="mb-[10px] text-[15px] font-bold">{{ __('Detail Paragraf') }}</p>

                                <div class="flex flex-col gap-2 text-sm">
                                    <p class="text-[#1F2937]">
                                        <span class="font-medium">{{ __('Judul Paragraf') }}</span>
                                        : {{ $this->question->literature_title }}
                                    </p>
                                    <p class="text-[#1F2937]">
                                        <span class="font-medium">{{ __('Konten Paragraf') }}</span>
                                        : {!! $this->question->literature_content !!}
                                    </p>
                                </div>
                            </div>
                        @endif

                        <div>
                            <p class="mb-[10px] text-[15px] font-bold">{{ __('Detail Soal') }}</p>

                            <div class="flex flex-col gap-2">
                                <div class="question-desc text-[#1F2937]">
                                    {!! $this->question->description !!}
                                </div>

                                @if ($this->question->attachment !== null)
                                    <div class="question-desc text-[#1F2937]">
                                        <img
                                            src="{{ $this->question->attachment }}"
                                            alt="image"
                                            class="h-fit w-52 object-cover"
                                        />
                                    </div>
                                @endif
                            </div>
                        </div>

                        <hr />

                        @if (! str_contains($this->questionType->value, 'Most-Least') && ! str_contains($this->questionType->value, 'Skala Likert'))
                            <p class="mb-[10px] text-[15px] font-bold">{{ __('Pilihan Jawaban') }}</p>
                        @endif

                        @if (empty($this->question->choices->items))
                            <div class="flex h-fit w-full gap-2">
                                <div class="text-sm font-bold text-dark-green">
                                    @if (is_array($this->question->choices->answer))
                                        @foreach ($this->question->choices->answer as $answer)
                                            {{ $answer }}
                                        @endforeach
                                    @endif

                                    @if (! is_array($this->question->choices->answer))
                                        {{ $this->question->choices->answer }}
                                    @endif
                                </div>
                                <div class="my-auto rounded-full bg-smooth-green p-1">
                                    <x-icon-check class="h-3 w-3 text-tertiary-green" />
                                </div>
                            </div>
                        @endif

                        @if ($this->question->choices->items)
                            @if ($this->questionType->value === 'Pilihan Ganda' || $this->questionType->value === 'Pilihan Ganda Bacaan')
                                <div
                                    @class([
                                        'flex flex-wrap gap-3 gap-x-5 text-sm',
                                        'flex-col' => $this->question->choices->items[0]->text !== null,
                                    ])
                                >
                                    @foreach ($this->question->choices->items as $item)
                                        @if ($item->text !== null)
                                            <div class="flex w-full gap-x-2">
                                                <div
                                                    wire:key="choice-{{ $item->id }}"
                                                    @class([
                                                        'text-sm',
                                                        'font-bold text-dark-green' => $item->checked,
                                                    ])
                                                >
                                                    {{ ucfirst($item->text) }}
                                                </div>
                                                <div>
                                                    @if ($item->checked)
                                                        <p class="rounded-full bg-smooth-green p-1">
                                                            <x-icon-check class="h-3 w-3 text-tertiary-green" />
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif

                                        @if ($item->text === null)
                                            <div class="flex flex-col gap-y-2">
                                                <div
                                                    wire:key="{{ $item->id }}"
                                                    class="{{ $item->checked ? 'border-dark-green bg-smooth-green' : 'border-blue-ui ' }} rounded-lg border p-4"
                                                >
                                                    <img
                                                        src="{{ $item->image_url }}"
                                                        alt="image"
                                                        class="h-14 w-14 rounded-lg object-cover"
                                                    />
                                                </div>

                                                <div class="m-auto">
                                                    @if ($item->checked)
                                                        <p class="h-fit w-fit rounded-full bg-smooth-green p-1">
                                                            <x-icon-check class="h-5 w-5 text-tertiary-green" />
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif

                            @if ($this->questionType->value === 'Most-Least' || $this->questionType->value === 'Skala Likert')
                                <div class="flex flex-col flex-wrap gap-3 gap-x-5 text-sm">
                                    <p class="text-[15px] font-bold">Item</p>

                                    @foreach ($this->question->choices->items as $item)
                                        <div
                                            wire:key="{{ $item->id }}"
                                            class="rounded-xl border border-slight-grey px-5 py-[13px]"
                                        >
                                            <p>{!! $item->text !!}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @endif

                        @if ($this->question->isSelected === false)
                            <button
                                class="transition-300 h-fit rounded-lg border border-blue-ui px-3 py-3 text-sm font-semibold text-blue-ui hover:bg-blue-200"
                                wire:click="selectSampleQuestion('{{ $this->question->code }}')"
                            >
                                {{ __('Pilih Soal Ini') }}
                            </button>
                        @else
                            <button
                                class="transition-300 h-fit rounded-lg border border-medium-red px-3 py-3 text-sm font-semibold text-medium-red hover:bg-red-200"
                                wire:click="selectSampleQuestion('{{ $this->question->code }}')"
                            >
                                {{ __('Batal') }}
                            </button>
                        @endif
                    </div>
                </div>
                <div class="flex h-fit w-full justify-end px-5 py-[15px]">
                    <button
                        class="transition-300 h-fit rounded-lg border border-blue-ui px-3 py-3 text-[15px] font-semibold text-blue-ui hover:bg-blue-200"
                        wire:click="modalHandler('selectSampleQuestionModalState')"
                    >
                        {{ __('Kembali ke Alat Ukur') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- QUESTION TYPES MODAL --}}
    <div
        wire:cloak
        wire:show="showAllQuestionTypes"
        wire:click="showModalQuestion"
        class="fixed left-0 top-0 z-50 flex h-full w-full items-center justify-center bg-black/40"
    >
        <div class="rouded-xl rounded-xl bg-soft-blue-sky px-[50px] py-10">
            <p class="font-quicksand text-2xl font-bold">{{ __('Pilih Tipe Soal') }}</p>
            <div class="mt-[10px] flex w-full gap-x-[10px]">
                @foreach ($this->question_types as $item)
                    <div
                        wire:click="modalHandler('selectQuestionModalState', '{{ $item->key }}')"
                        class="transition-300 group relative flex h-[125px] w-[125px] cursor-pointer justify-center rounded-xl border bg-white hover:border-blue-ui"
                    >
                        <x-dynamic-component
                            :component="'icon-' . $item->icon"
                            class="relative mb-[15px] mt-[25px] h-[35px] w-[35px] group-hover:text-blue-ui"
                        />
                        <p class="absolute top-[60%] text-center text-[13px] font-medium group-hover:text-blue-ui">
                            {{ $item->title }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @if ($this->deleteModalState)
        <livewire:components.delete-modal
            :title="$deleteModalData->title"
            :data="$deleteModalData->data"
            :message="$deleteModalData->message"
        />
    @endif

    @if ($this->showDeleteQuestionModal)
        <livewire:components.delete-modal title="Soal" data="delete-question" message="Soal" />
    @endif
</div>

@script
    <script>
        Livewire.on('content changed', () => {
            Livewire.dispatch('content already changed');
        });

        Livewire.on('updated measuring instrument', () => {
            setTimeout(() => {
                $wire.backToPreviousPage();
            }, 2000);
        });
    </script>
@endscript
