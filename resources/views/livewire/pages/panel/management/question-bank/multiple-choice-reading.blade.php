<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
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

    public $questionLevel = [];
    public $choiceType = [];

    public $selected_question_level;
    public $selected_choice_type;

    public $inputs = [];
    public $uniqueId = 0;
    public $questionUniqueId = 0;
    public array $list_of_questions = [];

    public $questionType;
    public $literature_title;
    public $literature_content;
    public $question_content;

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
        dd($this->question);
        $this->questionCode = $this->question->code;

        $this->updated_at = date_format(new DateTime($this->question->updated_at), 'd/m/y');
        $this->updated_by = $this->question->updated_by;

        $this->literature_title = $this->question->literature_title;
        $this->literature_content = $this->question->literature_content;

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
                'type' => 'question-type',
            ],
            (object) [
                'id' => 'Gambar',
                'name' => 'Gambar',
                'type' => 'question-type',
            ],
        ];

        $this->list_of_questions[] = (object) [
            'level' => $this->selected_question_level->name,
            'content' => $this->question_content,
            'choice_type' => $this->selected_choice_type->name,
            'inputs' => $this->inputs,
        ];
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

    public function save()
    {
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
                <p class="mb-[10px] text-sm font-semibold">Judul Bacaan</p>
                <input
                    type="text"
                    name="literature_title"
                    wire:model="literature_title"
                    autocomplete="off"
                    class="w-full flex-1 rounded-lg border border-soft-grey text-[15px] font-medium text-secondary-gray"
                />
                <div class="relative mt-5 w-full">
                    <p class="mb-[10px] text-sm font-semibold">Konten Bacaan</p>
                    <x-tiptap-editor wire:model="literature_content"></x-tiptap-editor>
                </div>
            </x-cards.project-group-card>
        </div>
    </div>
</div>
