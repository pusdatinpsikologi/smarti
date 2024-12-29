<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use App\Services\QuestionServices;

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
    public $content;

    public $questionLevel = [];
    public $selected_question_level;

    public $choiceType = [];
    public $selected_choice_type;

    public $choice_type;
    public $inputs = [];
    public $uniqueId = 0;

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
                'name' => 'Detil Soal',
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
                'id' => 'Susah',
                'name' => 'Susah',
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
            'id' => $this->question->level === 'Easy' ? 'Mudah' : 'Susah',
            'name' => $this->question->level === 'Easy' ? 'Mudah' : 'Susah',
            'type' => 'question-level',
        ];

        $this->content = $this->question->description;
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
    }

    public function addInput()
    {
        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'text' => '',
            'image' => '',
            'checked' => false,
        ];
    }

    public function removeInput($index)
    {
        unset($this->inputs[$index]);
        $this->inputs = array_values($this->inputs);
    }

    public function save()
    {
        dd($this->inputs);
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/question-bank', navigate: true);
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
                    :name="'Pilihan Ganda'"
                    class="bg-[#DBEAFE] px-3 py-2 font-inter text-xs font-medium text-blue-ui"
                />
            </h2>

            <p class="text-sm text-secondary-gray">
                <span>Update Terakhir :</span>
                <span class="font-bold">{{ $this->updated_by }} - {{ $this->updated_at }}</span>
            </p>
        </div>

        <div class="flex flex-col gap-5">
            <div class="flex w-[175px] flex-col gap-1" x-data="{ isDropdownOpen: false }">
                <p class="text-sm font-semibold">Level Soal</p>

                <livewire:components.selectbox
                    :data_source="$questionLevel"
                    :selected_option="$selected_question_level->name"
                />
            </div>

            <div class="flex flex-col gap-1">
                <p class="text-sm font-semibold">Konten Soal</p>

                @if ($this->question->description !== '')
                    <x-tiptap-editor wire:model="content"></x-tiptap-editor>
                @endif
            </div>

            <div class="flex justify-between">
                <div>
                    <p class="text-[14px] font-semibold">Pilihan Jawaban</p>
                    <p class="text-xs text-secondary-gray">Jawaban benar dapat ditandai dengan memilih salah satu.</p>
                </div>

                <div class="flex gap-5">
                    <p class="my-auto text-[14px] font-semibold">Tipe</p>
                    <div class="w-[140px]">
                        <livewire:components.selectbox
                            :data_source="$choiceType"
                            :selected_option="$selected_choice_type->name"
                            :isUseIcon="true"
                            :disabled="$this->selected_question_level->id === ''"
                        />
                    </div>
                </div>
            </div>

            <hr />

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

            <div class="my-2 flex gap-2">
                <x-buttons.primary-button
                    class="h-fit rounded-lg bg-blue-ui px-4 py-3 text-[15px] font-semibold text-white hover:bg-blue-600"
                    wire:click="save"
                >
                    {{ __('Simpan Soal Baru') }}
                </x-buttons.primary-button>

                <x-buttons.primary-button
                    class="transition-300 h-fit px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                    wire:click="cancel"
                >
                    {{ __('Batal') }}
                </x-buttons.primary-button>
            </div>
        </div>
    </div>
</div>
