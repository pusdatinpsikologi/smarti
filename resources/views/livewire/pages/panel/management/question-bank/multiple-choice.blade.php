<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use App\Services\QuestionServices;
use App\DTO\Questions\UpdateMultipleChoice;
use Livewire\WithFileUploads;

new #[Layout('layouts.app')] class extends Component {
    use WithFileUploads;

    private $questionService;

    #[Locked]
    public $questionId;

    #[Locked]
    public $questionCode;

    #[Validate('image|max:1024')]
    public $attachment;

    public $breadcrumbs = [];
    public $question;
    public $updated_at;
    public $updated_by;
    public $content;

    public $showContentValidationMessage;
    public $showTextValidationMessage;
    public $showImageValidationMessage;

    public $questionLevel = [];
    public $selected_question_level;

    public $inputs = [];
    public $uniqueId = 0;

    public $isDeleteModalOpen = false;
    public $delete_message;

    public $isShowAttachment = true;
    public $all_inputs_is_image;
    public $all_inputs_is_text;

    public function boot(QuestionServices $questionService)
    {
        $this->questionService = $questionService;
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
                'id' => 'Sulit',
                'name' => 'Sulit',
                'type' => 'question-level',
            ],
        ];

        $this->choiceType = [
            (object) [
                'id' => 'Teks',
                'name' => 'Teks',
                'type' => 'choice-type',
            ],
            (object) [
                'id' => 'Gambar',
                'name' => 'Gambar',
                'type' => 'choice-type',
            ],
        ];

        $this->selected_question_level = (object) [
            'id' => $this->getQuestionLevel($this->question->level),
            'name' => $this->getQuestionLevel($this->question->level),
            'type' => 'question-level',
        ];

        $this->content = $this->question->description . $this->getAttachment();

        foreach ($this->question->choices->items as $item) {
            $this->inputs[] = (object) [
                'id' => $item->id,
                'text' => $item->text,
                'image_url' => '',
                'checked' => $item->checked,
                'existing_image' => $item->image_url === null ? '' : $item->image_url,
            ];
        }

        $this->delete_message = 'soal dengan kode' . ' ' . $this->questionCode;

        $this->all_inputs_is_image = array_find($this->inputs, function ($input) {
            return $input->image_url !== '';
        });
        $this->all_inputs_is_text = array_find($this->inputs, function ($input) {
            return $input->image_url === '';
        });
    }

    public function getAttachment()
    {
        if ($this->question->attachment !== null) {
            return ' <img src="' .
                $this->question->attachment .
                '" alt="Image" class="h-fit w-fit rounded-lg object-contain" />';
        }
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

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        if ($selectbox_id === 'question-level') {
            $this->selected_question_level = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }
    }

    public function addInput()
    {
        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'text' => '',
            'image_url' => '',
            'checked' => false,
            'existing_image' => '',
        ];
    }

    public function removeInput($index)
    {
        unset($this->inputs[$index]);
        $this->inputs = array_values($this->inputs);
    }

    public function getImageFileName()
    {
        return array_map(function ($input) {
            if ($input->image_url !== '') {
                $input->image_url->storeAs('private/questions/choices', $input->image_url->getClientOriginalName());
                $input->image_url = '/private/questions/choices/' . $input->image_url->getClientOriginalName();
            }
            return $input;
        }, $this->inputs);
    }

    public function checkIfAllInputValid()
    {
        if ($this->content === null || $this->content === '<p></p>') {
            $this->showContentValidationMessage = true;
            return false;
        }

        if ($this->question->attachment === null) {
            foreach ($this->inputs as $input) {
                if ($input->text === '') {
                    $this->showTextValidationMessage = true;
                    return false;
                }
            }
        }

        if ($this->question->attachment !== null) {
            foreach ($this->inputs as $input) {
                if ($input->image_url === '' && $input->existing_image === '') {
                    $this->showImageValidationMessage = true;
                    return false;
                }
            }
        }
    }

    #[On('content already changed')]
    public function checkContentUpdate()
    {
        if ($this->attachment) {
            $this->reset('attachment');
        }

        if ($this->content !== null) {
            $this->showContentValidationMessage = false;
        }
    }

    public function clearAllValidationMessages()
    {
        $this->showContentValidationMessage = false;
        $this->showTextValidationMessage = false;
        $this->showImageValidationMessage = false;
    }

    public function getLatestAttachment()
    {
        if ($this->attachment === null) {
            return $this->question->attachment;
        }

        if ($this->attachment !== null) {
            return '/private/questions/' . $this->attachment->getClientOriginalName();
        }
    }

    public function save()
    {
        $all_input_valid = $this->checkIfAllInputValid();
        if ($all_input_valid === false) {
            return;
        }

        $this->clearAllValidationMessages();

        if ($this->attachment !== null) {
            $this->attachment->storeAs('private/questions', $this->attachment->getClientOriginalName());
        }

        $this->getImageFileName();

        $newQuestion = new UpdateMultipleChoice(
            $this->questionId,
            $this->selected_question_level->name,
            $this->content ?? '',
            'Pilihan Ganda',
            $this->inputs,
            $this->getLatestAttachment(),
        );

        $this->questionService->updateMultipleChoiceQuestion($newQuestion);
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

<div class="w-full gap-5 overflow-y-auto pl-8 pr-[56px] pt-8">
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

    <div class="flex flex-col gap-[30px]">
        <div class="flex flex-col gap-[10px]">
            <h2 class="mt-[10px] flex items-center gap-x-4 font-quicksand text-3xl font-bold">
                {{ __('Kode Soal') }} : {{ $this->questionCode }}
                <x-badge
                    name="{{ __('Pilihan Ganda') }}"
                    class="border-badge-outline-blue bg-[#DBEAFE] px-3 py-2 font-inter text-xs font-medium text-blue-ui"
                />
            </h2>

            <p class="text-sm text-secondary-gray">
                <span>{{ __('Update Terakhir') }} :</span>
                <span class="font-bold">{{ $this->updated_by }} - {{ $this->updated_at }}</span>
            </p>
        </div>

        <div class="flex flex-col gap-5">
            <div class="flex w-[175px] flex-col gap-1" x-data="{ isDropdownOpen: false }">
                <p class="text-sm font-semibold">{{ __('Level Soal') }}</p>

                <livewire:components.selectbox
                    :data_source="$questionLevel"
                    :selected_option="$selected_question_level->name"
                />
            </div>

            <div class="flex flex-col gap-1">
                <p class="text-sm font-semibold">{{ __('Konten Soal') }}</p>

                @if ($this->question->description !== '')
                    <div class="flex flex-col gap-2">
                        <x-tiptap-editor wire:model="content" isShowAttachment="$isShowAttachment"></x-tiptap-editor>

                        @if ($showContentValidationMessage)
                            <p class="space-y-1 text-sm text-red-600 dark:text-red-400">Silahkan isi</p>
                        @endif

                        @error('attachment')
                            <span class="error space-y-1 text-sm text-red-600 dark:text-red-400">
                                {{ __('File tidak boleh lebih dari 1MB') }}
                            </span>
                        @enderror
                    </div>
                @endif
            </div>

            <div>
                <p class="text-[14px] font-semibold">{{ __('Pilihan Jawaban') }}</p>
                <p class="text-xs text-secondary-gray">
                    {{ __('Jawaban benar dapat ditandai dengan memilih salah satu') }}
                </p>
            </div>

            <hr />

            @if ($this->all_inputs_is_text)
                @foreach ($inputs as $index => $input)
                    <div class="mb-2 flex items-center space-x-2" wire:key="input-{{ $input->id }}">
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

                        @if ($index === count($inputs) - 1)
                            <x-buttons.primary-button wire:click="addInput" class="border-none bg-transparent">
                                <x-icon-plus class="h-7 w-7 text-gray-700" />
                            </x-buttons.primary-button>
                        @else
                            <x-buttons.primary-button
                                wire:click.prevent="removeInput({{ $index }})"
                                class="border-none bg-transparent"
                            >
                                <x-icon-minus-circle class="h-7 w-7 cursor-pointer text-medium-red" />
                            </x-buttons.primary-button>
                        @endif
                    </div>
                @endforeach

                @if ($showTextValidationMessage)
                    <p class="space-y-1 text-sm text-red-600 dark:text-red-400">
                        Silahkan isi jawaban yang masih kosong
                    </p>
                @endif
            @endif

            @if ($this->all_inputs_is_image)
                @foreach ($inputs as $index => $input)
                    <label for="image-uploader-{{ $index }}" class="flex w-full flex-col justify-between">
                        <input
                            id="image-uploader-{{ $index }}"
                            name="image-uploader-{{ $index }}"
                            type="file"
                            hidden
                            class="hidden"
                            accept="image/jpg, image/jpeg, image/png"
                            wire:model="inputs.{{ $index }}.image_url"
                        />

                        <div class="flex gap-5">
                            <div class="m-auto">
                                <input
                                    type="checkbox"
                                    wire:model.lazy="inputs.{{ $index }}.checked"
                                    class="h-5 w-5 rounded accent-blue-ui"
                                />
                            </div>
                            <div
                                class="mt-1 flex w-full flex-1 gap-x-5 rounded-xl border bg-slate-50 p-5 hover:cursor-pointer"
                            >
                                <div
                                    class="flex h-60 w-[341px] shrink-0 items-center justify-center rounded-lg bg-white"
                                >
                                    @if ($inputs[$index]->image_url)
                                        <figure class="h-full w-full p-2">
                                            <img
                                                src="{{ $inputs[$index]->image_url->temporaryUrl() }}"
                                                alt="Image Preview"
                                                class="h-full w-full rounded-lg object-contain"
                                            />
                                        </figure>
                                    @else
                                        @if ($inputs[$index]->existing_image)
                                            <figure class="h-full w-full p-2">
                                                <img
                                                    src="{{ $inputs[$index]->existing_image }}"
                                                    alt="Existing Image"
                                                    class="h-full w-full rounded-lg object-cover"
                                                />
                                            </figure>
                                        @else
                                            <x-icon-multiple-choice-empty />
                                        @endif
                                    @endif
                                </div>

                                <div
                                    class="flex h-60 flex-1 items-center justify-center rounded-lg border border-dashed border-gray-200 bg-white"
                                >
                                    <div class="flex h-full flex-col items-center justify-center">
                                        <figure class="w-[70px]">
                                            <x-icon-three-cover-image />
                                        </figure>
                                        <p class="mt-5 font-medium text-gray-800">
                                            <span class="font-semibold text-blue-600">Browse File</span>
                                        </p>
                                        <p class="mt-1 text-sm font-medium text-gray-400">Maximum size: 50MB</p>
                                    </div>
                                </div>
                            </div>

                            <div class="m-auto">
                                @if ($index === count($inputs) - 1)
                                    <x-buttons.primary-button wire:click="addInput" class="border-none bg-transparent">
                                        <x-icon-plus class="h-7 w-7 text-gray-700" />
                                    </x-buttons.primary-button>
                                @else
                                    <x-buttons.primary-button
                                        wire:click.prevent="removeInput({{ $index }})"
                                        class="border-none bg-transparent"
                                    >
                                        <x-icon-trash-2 class="h-7 w-7 text-solid-red" />
                                    </x-buttons.primary-button>
                                @endif
                            </div>
                        </div>
                    </label>
                @endforeach

                @if ($showImageValidationMessage)
                    <p class="space-y-1 text-sm text-red-600 dark:text-red-400">
                        Silahkan isi jawaban yang masih kosong
                    </p>
                @endif
            @endif

            <div class="my-2 flex gap-2">
                <x-buttons.primary-button
                    wire:loading.attr="disabled"
                    class="transition-300 h-fit rounded-lg bg-blue-ui px-4 py-3 text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
                    wire:click="save"
                >
                    {{ __('Simpan Soal Baru') }}
                </x-buttons.primary-button>

                <x-buttons.primary-button
                    class="transition-300 h-fit border-none px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                    wire:click="backToDetailPage"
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

@script
    <script>
        Livewire.on('content changed', () => {
            Livewire.dispatch('content already changed');
        });
    </script>
@endscript
