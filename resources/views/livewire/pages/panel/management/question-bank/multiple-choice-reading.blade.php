<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Locked;
use App\Services\QuestionServices;
use App\DTO\Questions\UpdateMultipleChoiceReading;

new #[Layout('layouts.app')] class extends Component {
    private $questionService;

    #[Locked]
    public $questionId;

    #[Locked]
    public $questionCode;

    public $breadcrumbs = [];
    public $question;
    public $updated_at;
    public $updated_by;

    public $questionLevel = [];
    public $choiceType = [];

    public $selected_question_level;
    public $selected_choice_type;

    public $inputs = [];
    public $uniqueId = 0;
    public $questionUniqueId = 0;

    public $questionType;

    #[Validate]
    public $literature_title;

    public $literature_content;
    public $question_content;

    public $showContentValidationMessage;
    public $showTextValidationMessage;
    public $showQuestionContentValidationMessage;

    public $isDeleteModalOpen = false;
    public $delete_message;

    public function boot()
    {
        $this->questionService = new QuestionServices();
    }

    public function mount($id)
    {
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

        $this->questionId = $id;

        $this->question = $this->questionService->getQuestionById($this->questionId);
        $this->questionCode = $this->question->code;

        $this->updated_at = date_format(new DateTime($this->question->updated_at), 'd/m/y');
        $this->updated_by = $this->question->updated_by;

        $this->literature_title = $this->question->literature_title;
        $this->literature_content = $this->question->literature_content;
        $this->question_content = $this->question->description;

        $this->questionLevel = [
            (object) [
                'id' => 'Mudah',
                'name' => 'Mudah',
                'type' => 'question-level',
            ],
            (object) [
                'id' => 'Sedang',
                'name' => 'Sedang',
                'type' => 'question-level',
            ],
            (object) [
                'id' => 'Susah',
                'name' => 'Susah',
                'type' => 'question-level',
            ],
        ];

        $this->choiceType = [
            (object) [
                'id' => 'Teks',
                'name' => 'Teks',
                'type' => 'question-type',
            ],
            (object) [
                'id' => 'Gambar',
                'name' => 'Gambar',
                'type' => 'question-type',
            ],
        ];

        $this->selected_question_level = (object) [
            'id' => $this->getQuestionLevel($this->question->level),
            'name' => $this->getQuestionLevel($this->question->level),
            'type' => 'question-level',
        ];

        $this->choice_type = str_contains($this->question->choices->answer, 'private') ? 'Gambar' : 'Teks';

        $this->selected_choice_type = (object) [
            'id' => $this->choice_type,
            'name' => $this->choice_type,
            'type' => 'choice-type',
        ];

        foreach ($this->question->choices->items as $item) {
            $this->inputs[] = (object) [
                'id' => $item->id,
                'text' => $item->text,
                'image_url' => $item->image_url,
                'checked' => $item->checked,
            ];
        }

        $this->delete_message = 'soal dengan kode' . ' ' . $this->questionCode;
    }

    public function getQuestionLevel($level)
    {
        if ($level === 'Easy') {
            return 'Mudah';
        }
        if ($level === 'Medium') {
            return 'Sedang';
        }
        if ($level === 'Hard') {
            return 'Sulit';
        }
    }

    public function rules()
    {
        return [
            'literature_title' => 'required',
        ];
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        if ($selectbox_id === 'question-level') {
            $this->selected_question_level = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }

        if ($selectbox_id === 'question-type') {
            $this->selected_choice_type = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }
    }

    #[On('content already changed')]
    public function checkContentUpdate()
    {
        if ($this->literature_content !== null) {
            $this->showContentValidationMessage = false;
        }

        if ($this->question_content !== null) {
            $this->showQuestionContentValidationMessage = false;
        }
    }

    public function addInput()
    {
        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'text' => '',
            'checked' => false,
        ];
    }

    public function removeInput($index)
    {
        unset($this->inputs[$index]);
        $this->inputs = array_values($this->inputs);
    }

    public function clearAllQuestionValidationMessages()
    {
        $this->showQuestionContentValidationMessage = false;
        $this->showTextValidationMessage = false;
    }

    public function checkIfAllInputValid()
    {
        $this->validate();

        if ($this->literature_content === null || $this->literature_content === '<p></p>') {
            $this->showContentValidationMessage = true;
            return false;
        }

        if ($this->question_content === null || $this->question_content === '<p></p>') {
            $this->showQuestionContentValidationMessage = true;
            return false;
        }

        foreach ($this->inputs as $input) {
            if ($input->text === '') {
                $this->showTextValidationMessage = true;
                return false;
            }
        }
    }

    public function save()
    {
        $all_input_valid = $this->checkIfAllInputValid();
        if ($all_input_valid === false) {
            return;
        }
        $this->clearAllQuestionValidationMessages();

        $new_multiple_choice_reading = new UpdateMultipleChoiceReading(
            $this->questionId,
            'Pilihan Ganda Bacaan',
            $this->selected_question_level->name,
            $this->literature_title,
            $this->literature_content,
            $this->selected_choice_type->name,
            $this->question_content,
            $this->inputs,
            null,
        );

        $this->questionService->updateMultipleChoiceReadingQuestion($new_multiple_choice_reading);
        $this->backToDetailPage();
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

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('question/{id}/detail', $this->questionId, navigate: true);
    }

    public function backToDetailPage()
    {
        $this->backToPreviousPage();
    }
}; ?>

<div class="h-screen w-full gap-5 overflow-y-auto pl-8 pr-[56px] pt-8">
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

    <div class="flex flex-col gap-[30px]">
        <div class="flex flex-col gap-[10px]">
            <h2 class="mt-[10px] flex items-center gap-x-4 font-quicksand text-3xl font-bold">
                Kode Soal : {{ $this->questionCode }}
                <x-badge
                    :name="'Pilihan Ganda Bacaan'"
                    class="bg-[#DBEAFE] px-3 py-2 font-inter text-xs font-medium text-blue-ui"
                />
            </h2>

            <p class="text-sm text-secondary-gray">
                <span>Update Terakhir :</span>
                <span class="font-bold">{{ $this->updated_by }} - {{ $this->updated_at }}</span>
            </p>
        </div>

        <div class="flex flex-col gap-5">
            <x-cards.project-group-card
                :title="'Bacaan'"
                :description="'Anda dapat memasukan text maupun gambar pada kontent bacaan'"
            >
                <div class="flex flex-col gap-2">
                    <p class="mb-[10px] text-sm font-semibold">Judul Bacaan</p>
                    <input
                        type="text"
                        name="literature_title"
                        wire:model.live="literature_title"
                        autocomplete="off"
                        class="w-full flex-1 rounded-lg border border-soft-grey text-[15px] font-medium text-secondary-gray"
                    />
                    <span class="space-y-1 text-sm text-red-600 dark:text-red-400">
                        @error('literature_title')
                            {{ __('Silahkan isi') }}
                        @enderror
                    </span>
                </div>

                <div class="mt-5 flex w-full flex-col gap-2">
                    <p class="mb-[10px] text-sm font-semibold">Konten Bacaan</p>
                    <x-tiptap-editor wire:model="literature_content"></x-tiptap-editor>
                    @if ($showContentValidationMessage)
                        <p class="space-y-1 text-sm text-red-600 dark:text-red-400">Silahkan isi</p>
                    @endif
                </div>
            </x-cards.project-group-card>

            <x-cards.project-group-card
                :classNames="['card' => 'min-h-[300px] max-h-fit flex-col flex items-center justify-center gap-4']"
                :title="'Soal'"
                :description="'Anda dapat memasukan text atau gambar pada konten soal maupun jawaban.'"
            >
                <div class="flex w-full flex-col gap-4">
                    <div class="flex h-full w-full flex-col gap-4 rounded-lg bg-[#F7FBFF] px-[30px] py-[25px]">
                        <div class="flex w-[175px] flex-col" x-data="{ isDropdownOpen: false }">
                            <p class="mb-[10px] text-[14px] font-semibold">Level Soal</p>
                            <livewire:components.selectbox
                                :data_source="$questionLevel"
                                :selected_option="$selected_question_level->name"
                            />
                        </div>
                        <div class="flex w-full flex-col gap-2">
                            <p class="mb-[10px] text-[14px] font-semibold">Konten Soal</p>
                            <x-tiptap-editor wire:model="question_content"></x-tiptap-editor>
                            @if ($showQuestionContentValidationMessage)
                                <p class="space-y-1 text-sm text-red-600 dark:text-red-400">Silahkan isi</p>
                            @endif
                        </div>
                        <div class="flex w-full items-center justify-between">
                            <div class="">
                                <p class="text-lg font-semibold">Pilihan Jawaban</p>
                                <p class="text-xs font-normal text-secondary-gray">
                                    Jawaban benar dapat ditandai dengan memilih salah satu.
                                </p>
                            </div>
                            <div class="flex items-center gap-x-5" x-data="{ isDropdownOpen: false }">
                                <p class="text-lg font-semibold">Tipe</p>

                                <livewire:components.selectbox
                                    :data_source="$choiceType"
                                    :selected_option="$selected_choice_type->name"
                                />
                            </div>
                        </div>

                        <div class="w-full">
                            @foreach ($this->inputs as $index => $input)
                                <div class="mb-2 flex items-center space-x-2" wire:key="input-{{ $index }}">
                                    <input
                                        type="checkbox"
                                        wire:model.lazy="inputs.{{ $index }}.checked"
                                        class="h-5 w-5 rounded accent-blue-ui"
                                    />

                                    <input
                                        type="text"
                                        wire:model.defer="inputs.{{ $index }}.text"
                                        class="w-full flex-1 rounded-lg border border-gray-300 text-base font-medium text-gray-600"
                                    />

                                    @if ($index === count($this->inputs) - 1)
                                        <x-buttons.primary-button
                                            wire:click="addInput"
                                            class="border-none bg-transparent"
                                        >
                                            <x-icon-plus class="h-[34px] w-[34px] text-gray-700" />
                                        </x-buttons.primary-button>
                                    @else
                                        <x-buttons.primary-button
                                            wire:click.prevent="removeInput({{ $index }})"
                                            class="border-none bg-transparent"
                                        >
                                            <x-icon-minus-circle class="cursor-pointer text-medium-red" />
                                        </x-buttons.primary-button>
                                    @endif
                                </div>
                            @endforeach

                            @if ($showTextValidationMessage)
                                <p class="space-y-1 text-sm text-red-600 dark:text-red-400">
                                    Silahkan isi jawaban yang masih kosong
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </x-cards.project-group-card>

            <div class="my-2 flex gap-2">
                <x-buttons.primary-button
                    class="h-fit rounded-lg bg-blue-ui px-4 py-3 text-[15px] font-semibold text-white hover:bg-blue-600"
                    wire:click="save"
                >
                    {{ __('Simpan Soal Baru') }}
                </x-buttons.primary-button>

                <button
                    class="transition-300 h-fit px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                    wire:click="backToDetailPage"
                >
                    {{ __('Batal') }}
                </button>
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
        <livewire:components.delete-modal :title="'Soal'" :message="$this->delete_message" :data="$this->questionId" />
    @endif
</div>

@script
    <script>
        Livewire.on('content changed', () => {
            Livewire.dispatch('content already changed');
        });
    </script>
@endscript
