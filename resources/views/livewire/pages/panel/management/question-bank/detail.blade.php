<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Services\QuestionServices;
use App\Services\DateService;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    private $questionService;
    private $dateService;

    public $breadcrumbs = [];
    public $id;
    public $question;

    public array $inputs = [];
    public $isShowAttachment = false;
    public $attachment;
    public $most;
    public $least;
    public $first_radio_button;
    public $second_radio_button;

    public function boot(QuestionServices $questionService, DateService $dateService)
    {
        $this->questionService = $questionService;
        $this->dateService = $dateService;
    }

    public function mount($id)
    {
        $this->breadcrumbs = [
            (object) [
                'name' => __('Bank Soal'),
                'icon' => 'user',
                'is_current_page' => false,
            ],
            (object) [
                'name' => __('Detail Soal'),
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->id = $id;
        $this->question = $this->questionService->getQuestionById($id);
        $this->setInputsField($this->question);
        $this->setMostLeastField($this->question);
        $this->setMultiPickField($this->question);
    }

    public function setInputsField($question)
    {
        if ($question->type === 'Most-Least' || $question->type === 'Skala Likert') {
            foreach ($question->choices->items as $key => $item) {
                $this->inputs[$key] = (object) [
                    'id' => $item->id,
                    'text' => $item->text,
                    'item_code' => $item->item_code,
                    'dimension' => isset($item->dimension) ? $item->dimension : null,
                    'scale' => isset($item->scale) ? $item->scale : null,
                ];
            }
        }
    }

    public function setMostLeastField($question)
    {
        if ($question->settings !== null && ! $question->is_use_category) {
            if ($question->type === 'Most-Least') {
                $this->most = $question->settings->most;
                $this->least = $question->settings->least;
            }
        }
    }

    public function setMultiPickField($question)
    {
        if ($question->type === 'Multi Pick') {
            if (count($question->choices->items[0]->radio_option) > 0) {
                $this->first_radio_button = $question->choices->items[0]->radio_option[0];
                $this->second_radio_button = $question->choices->items[0]->radio_option[1];
            }
        }
    }

    public function getQuestionLevel($level)
    {
        if ($level !== '-') {
            if ($level === 'Easy') {
                return __('Mudah');
            } elseif ($level === 'Medium') {
                return __('Sedang');
            } else {
                return __('Sulit');
            }
        } else {
            return $level;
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

    public function goToEditPage()
    {
        if (str_contains($this->question->code, 'MI')) {
            $this->redirectRoute('question/{id}/update/multiple-choice', $this->id, navigate: true);
        }

        if (str_contains($this->question->code, 'ES')) {
            $this->redirectRoute('question/{id}/update/essay', $this->id, navigate: true);
        }

        if (str_contains($this->question->code, 'MC')) {
            $this->redirectRoute('question/{id}/update/multiple-choice-reading', $this->id, navigate: true);
        }

        if (str_contains($this->question->code, 'ML')) {
            $this->redirectRoute('question/{id}/update/most-least', $this->id, navigate: true);
        }

        if (str_contains($this->question->code, 'LS')) {
            $this->redirectRoute('question/{id}/update/likert-scale', $this->id, navigate: true);
        }

        if (str_contains($this->question->code, 'MP')) {
            $this->redirectRoute('question/{id}/update/multipick', $this->id, navigate: true);
        }
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/question-bank', navigate: true);
    }
};
?>

<div class="flex w-full flex-col overflow-y-auto pb-5 pl-8 pr-[56px] pt-8">
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
    <h2 class="mt-[10px] pb-8 font-quicksand text-2xl font-bold">
        {{ __('Kode Soal') }} : {{ $this->question->code }}
    </h2>
    <div class="flex w-full gap-10">
        <div class="flex flex-col gap-y-1">
            <p class="text-xs text-secondary-gray">{{ __('Level') }}</p>
            <p class="text-sm font-semibold">{{ $this->getQuestionLevel($this->question->level) }}</p>
        </div>
        <div class="flex flex-col gap-y-1">
            <p class="text-xs text-secondary-gray">{{ __('Tipe Soal') }}</p>
            <p class="text-sm font-semibold">
                {{ $this->question->type }}
            </p>
        </div>
        <div class="flex flex-col gap-y-1">
            <p class="text-xs text-secondary-gray">{{ __('Update Terakhir') }}</p>
            <p class="text-sm font-semibold">
                <span>{{ $this->question->updated_by }}</span>
                -
                <span class="font-normal">
                    {{ date_format(new DateTime($this->question->updated_at), 'd/m/y') }}
                </span>
            </p>
        </div>
        <div class="flex flex-1 flex-col gap-y-1">
            <p class="text-xs text-secondary-gray">{{ __('Alat Ukur') }}</p>
            @if (empty($this->question->measuring_instruments))
                <span class="text-sm">{{ __('Tidak Tersedia') }}</span>
            @endif

            @if (! empty($this->question->measuring_instruments))
                <div class="flex gap-[10px]">
                    @foreach ($this->question->measuring_instruments as $measuring_instrument)
                        <x-badge
                            name="{{ $measuring_instrument->name }} - {{ $measuring_instrument->code }}"
                            class="h-fit border-none bg-[#DBEAFE] px-3 py-1 text-xs font-medium text-blue-ui"
                        />
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <hr class="my-[30px]" />

    @if (! str_contains($this->question->code, 'ML') && ! str_contains($this->question->code, 'LS') && ! str_contains($this->question->code, 'MP'))
        @if (str_contains($this->question->code, 'MC'))
            <x-cards.project-group-card title="{{ __('Bacaan') }}" class="mb-2">
                <div class="flex h-fit w-full flex-col gap-5 rounded-lg bg-[#F7FBFF] px-[30px] py-[25px] text-sm">
                    <div class="flex flex-col gap-1">
                        <span class="font-bold">{{ __('Judul') }}:</span>
                        @if ($this->question->description !== 'Tidak Tersedia')
                            {!! $this->question->literature_title !!}
                        @endif
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="font-bold">{{ __('Konten') }}:</span>
                        @if ($this->question->description !== 'Tidak Tersedia')
                            {!! $this->question->literature_content !!}
                        @endif
                    </div>
                </div>
            </x-cards.project-group-card>
        @endif

        <x-cards.project-group-card title="{{ __('Konten Soal') }}">
            <div class="flex h-fit w-full flex-col gap-5 rounded-lg bg-[#F7FBFF] px-[30px] py-[25px] text-sm">
                @if ($this->question->description !== 'Tidak Tersedia')
                    {!! $this->question->description !!}
                @endif

                @if ($this->question->attachment !== null)
                    <img
                        src="{{ $this->question->attachment }}"
                        alt="image"
                        class="h-[115px] max-h-[115px] w-fit rounded-lg object-cover"
                    />
                @endif
            </div>
        </x-cards.project-group-card>

        <x-cards.project-group-card title="{{__('Jawaban')}}" :classNames="['container' => 'relative mt-[30px]']">
            <div class="absolute right-[66px] top-0 flex items-center gap-x-[10px]">
                <p class="text-xs text-secondary-gray">{{ __('Tipe') }}</p>
                <p class="text-sm font-semibold text-[#1F2937]">
                    @if (empty($this->question->choices->items))
                        {{ __('Teks') }}
                    @else
                        @if (! str_contains($this->question->code, 'LS') || ! str_contains($this->question->code, 'ML'))
                            {{ __('Text') }}
                        @else
                            {{ $this->question->choices->items[0]->image_url === null ? 'Text' : 'Gambar' }}
                        @endif
                    @endif
                </p>
            </div>
            @if (empty($this->question->choices->items))
                <div class="flex h-fit w-full gap-2 rounded-lg bg-soft-blue-ui px-[30px] py-[25px]">
                    <div class="font-bold text-dark-green">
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

            @if (! empty($this->question->choices->items))
                <div class="h-fit w-full rounded-lg bg-soft-blue-ui px-[30px] py-[25px]">
                    @if ($this->question->choices->answer !== null)
                        @if ($this->question->choices->items[0]->image_url !== null)
                            <div class="flex gap-x-4">
                                @foreach ($this->question->choices->items as $item)
                                    <div class="flex flex-col gap-y-2">
                                        <div
                                            class="{{ $item->checked ? 'border-dark-green bg-smooth-green' : 'border-blue-ui ' }} rounded-lg border p-4"
                                        >
                                            <img
                                                src="{{ $item->image_url }}"
                                                alt="image"
                                                class="h-24 w-24 rounded-lg object-cover"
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
                                @endforeach
                            </div>
                        @endif

                        @if ($this->question->choices->items[0]->image_url === null)
                            <div class="flex flex-col gap-y-2">
                                @foreach ($this->question->choices->items as $item)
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
                                @endforeach
                            </div>
                        @endif
                    @endif

                    @if ($this->question->choices->answer === null)
                        <span class="text-sm">Tidak tersedia</span>
                    @endif
                </div>
            @endif
        </x-cards.project-group-card>
    @endif

    @if (str_contains($this->question->code, 'ML'))
        <div class="flex flex-col gap-5">
            <x-cards.project-group-card title="{{__('Konten Soal')}}">
                <div class="flex h-fit w-full flex-col gap-5 rounded-lg bg-[#F7FBFF] px-[30px] py-[25px] text-sm">
                    {!! $this->question->description !!}
                </div>
            </x-cards.project-group-card>

            @if ($this->question->is_use_category)
                <div class="grid w-full gap-1 rounded-lg border border-light-blue bg-[#D9ECFB] p-[30px]">
                    <div class="grid w-full grid-cols-12 gap-4 text-sm font-medium">
                        <span class="col-span-2">{{ __('Dimensi') }}</span>
                        <span class="col-span-3">{{ __('Skala') }}</span>
                        <span class="col-span-2">{{ __('Kode Item') }}</span>
                        <span>Item</span>
                    </div>

                    @foreach ($this->question->choices->items as $index => $item)
                        <div class="mb-2 grid grid-cols-12 gap-4" wire:key="{{ $index }}">
                            <input
                                type="text"
                                disabled
                                value="{{ $this->getDimensionName($item->item_code) }}"
                                class="col-span-2 w-full cursor-not-allowed rounded-lg border border-gray-300 bg-[#F8FAFC] text-sm font-medium text-gray-600"
                            />
                            <input
                                type="text"
                                disabled
                                value="{{ $this->getScaleName($item->item_code) }}"
                                class="col-span-3 w-full cursor-not-allowed rounded-lg border border-gray-300 bg-[#F8FAFC] text-sm font-medium text-gray-600"
                            />
                            <input
                                type="text"
                                disabled
                                value="{{ $item->item_code }}"
                                class="col-span-2 w-full cursor-not-allowed rounded-lg border border-gray-300 bg-[#F8FAFC] text-sm font-medium text-gray-600"
                            />
                            <input
                                type="text"
                                disabled
                                value="{{ strip_tags($item->text) }}"
                                class="col-span-5 w-full cursor-not-allowed rounded-lg border border-gray-300 bg-[#F8FAFC] text-sm font-medium text-gray-600"
                            />
                        </div>
                    @endforeach
                </div>
            @endif

            @if (! $this->question->is_use_category)
                <div class="flex flex-col gap-4 rounded-lg border border-light-blue bg-[#D9ECFB] p-6">
                    @foreach ($this->inputs as $index => $input)
                        <div class="flex gap-4">
                            <div class="{{ $input->dimension === '' ? 'hidden' : 'block' }} flex-1">
                                <span class="text-sm">{{ __('Dimensi') }}</span>
                                <input
                                    type="text"
                                    disabled
                                    wire:model="inputs.{{ $index }}.dimension"
                                    class="h-[47px] w-full cursor-not-allowed rounded-lg border border-gray-300 bg-[#F8FAFC] text-sm font-medium text-gray-600"
                                />
                            </div>

                            <div class="{{ $input->scale === '' ? 'hidden' : 'block' }} flex-1">
                                <span class="text-sm">{{ __('Skala') }}</span>
                                <input
                                    type="text"
                                    disabled
                                    wire:model="inputs.{{ $index }}.scale"
                                    class="h-[47px] w-full cursor-not-allowed rounded-lg border border-gray-300 bg-[#F8FAFC] text-sm font-medium text-gray-600"
                                />
                            </div>

                            <div class="flex-1">
                                <span class="text-sm">{{ __('Kode Item') }}</span>
                                <input
                                    type="text"
                                    disabled
                                    wire:model="inputs.{{ $index }}.item_code"
                                    class="h-[47px] w-full cursor-not-allowed rounded-lg border border-gray-300 bg-[#F8FAFC] text-sm font-medium text-gray-600"
                                />
                            </div>
                        </div>

                        <div>
                            <span class="text-sm">Item</span>
                            <x-tiptap-editor
                                class="w-full"
                                wire:model="inputs.{{ $index }}.text"
                                isShowAttachment="$isShowAttachment"
                                :isShowButtonStrike="false"
                                :isShowButtonLink="false"
                                :isShowButtonOrderedList="false"
                                :isShowButtonAlignment="false"
                                :isEditable="false"
                                :isShowButtonTrash="false"
                            />
                        </div>

                        <hr class="my-5 h-[2px] w-full bg-white" />
                    @endforeach

                    <div class="mb-3 flex flex-1 gap-4">
                        <div class="flex-1">
                            <x-forms.input-label :value="__('Most')" class="font-semibold" />
                            <x-forms.text-input
                                class="mt-1 w-full"
                                type="text"
                                name="most"
                                disabled
                                wire:model="most"
                            />
                        </div>
                        <div class="flex-1">
                            <x-forms.input-label :value="__('Least')" class="font-semibold" />
                            <x-forms.text-input
                                class="mt-1 w-full"
                                type="text"
                                name="least"
                                disabled
                                wire:model="least"
                            />
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endif

    @if (str_contains($this->question->code, 'LS'))
        <div class="flex w-full flex-col gap-5">
            <div class="flex flex-wrap gap-5">
                @foreach ($this->question->likert_scale_settings->level_description as $index => $level)
                    {{-- @dd($level) --}}
                    <div class="flex w-fit flex-col gap-2">
                        <x-forms.input-label
                            for="level.{{ $index }}"
                            :value="__('Pernyataan Tingkat '.($index))"
                            class="font-semibold"
                        />
                        <x-forms.text-input
                            type="text"
                            id="level.{{ $index }}"
                            name="level.{{ $index }}"
                            value="{{ $level->name }}"
                            readonly
                            class="cursor-not-allowed"
                        />
                    </div>
                @endforeach
            </div>

            <x-cards.project-group-card title="{{__('Konten Soal')}}">
                <div class="flex h-fit w-full flex-col gap-5 rounded-lg bg-[#F7FBFF] px-[30px] py-[25px] text-sm">
                    {!! $this->question->description !!}
                </div>
            </x-cards.project-group-card>

            <div class="flex flex-col gap-4 rounded-lg border border-light-blue bg-[#D9ECFB] p-6">
                @foreach ($this->inputs as $index => $input)
                    <div class="flex gap-4">
                        <div class="{{ $input->dimension === '' ? 'hidden' : 'block' }} flex-1">
                            <span class="text-sm">{{ __('Dimensi') }}</span>
                            <input
                                type="text"
                                disabled
                                wire:model="inputs.{{ $index }}.dimension"
                                class="h-[47px] w-full cursor-not-allowed rounded-lg border border-gray-300 bg-[#F8FAFC] text-sm font-medium text-gray-600"
                            />
                        </div>

                        <div class="{{ $input->scale === '' ? 'hidden' : 'block' }} flex-1">
                            <span class="text-sm">{{ __('Skala') }}</span>
                            <input
                                type="text"
                                disabled
                                wire:model="inputs.{{ $index }}.scale"
                                class="h-[47px] w-full cursor-not-allowed rounded-lg border border-gray-300 bg-[#F8FAFC] text-sm font-medium text-gray-600"
                            />
                        </div>

                        <div class="flex-1">
                            <span class="text-sm">{{ __('Kode Item') }}</span>
                            <input
                                type="text"
                                disabled
                                wire:model="inputs.{{ $index }}.item_code"
                                class="h-[47px] w-full cursor-not-allowed rounded-lg border border-gray-300 bg-[#F8FAFC] text-sm font-medium text-gray-600"
                            />
                        </div>
                    </div>

                    <div>
                        <span class="text-sm">Item</span>
                        <x-tiptap-editor
                            class="w-full"
                            wire:model="inputs.{{ $index }}.text"
                            isShowAttachment="$isShowAttachment"
                            :isShowButtonStrike="false"
                            :isShowButtonLink="false"
                            :isShowButtonOrderedList="false"
                            :isShowButtonAlignment="false"
                            :isEditable="false"
                            :isShowButtonTrash="false"
                        />
                    </div>

                    <hr class="my-5 h-[2px] w-full bg-white" />
                @endforeach
            </div>

            <div class="flex flex-col gap-4 rounded-lg border border-light-blue bg-[#D9ECFB] p-6">
                <div class="text-sm">
                    <span>{{ __('Skala') }}:</span>
                    {{ $this->question->likert_scale_settings->minimum_scale }}
                    <span>s/d</span>
                    {{ $this->question->likert_scale_settings->maximum_scale }}
                </div>

                @foreach ($this->question->likert_scale_settings->scale_description as $index => $item)
                    @if (! is_array($item))
                        <div class="flex w-2/6 gap-4">
                            <div class="my-auto">
                                <span class="text-sm text-black-ui">{{ $index }}</span>
                            </div>

                            <div class="flex flex-col gap-2">
                                <x-forms.text-input
                                    type="text"
                                    id="scale_description.{{ $index }}"
                                    name="scale_description.{{ $index }}"
                                    value="{{ $item->name }}"
                                    readonly
                                    class="cursor-not-allowed"
                                />
                            </div>
                        </div>
                    @endif

                    @if (is_array($item))
                        <div class="flex w-2/6 gap-4">
                            <div class="my-auto">
                                <span class="text-sm text-black-ui">{{ $index }}</span>
                            </div>

                            <div class="flex flex-col gap-2">
                                @foreach ($item as $scale)
                                    <x-forms.text-input
                                        type="text"
                                        id="scale_description.{{ $index }}"
                                        name="scale_description.{{ $index }}"
                                        value="{{ $scale->name }}"
                                        readonly
                                        class="cursor-not-allowed"
                                    />
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    @endif

    @if (str_contains($this->question->code, 'MP'))
        <div class="flex flex-col gap-5">
            <x-cards.project-group-card title="{{__('Konten Soal')}}">
                <div class="flex h-fit w-full flex-col gap-5 rounded-lg bg-[#F7FBFF] px-[30px] py-[25px] text-sm">
                    {!! $this->question->choices->items[0]->text !!}
                </div>
            </x-cards.project-group-card>

            @if (count($this->question->choices->items[0]->radio_option) > 0)
                <div class="flex flex-col space-y-5">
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
                                class="mt-1 w-full cursor-not-allowed"
                                type="text"
                                name="first_radio_button"
                                readonly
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
                                class="mt-1 w-full cursor-not-allowed"
                                type="text"
                                name="second_radio_button"
                                readonly
                                wire:model="second_radio_button"
                            />
                        </div>
                    </div>
                </div>
            @endif

            @if ($this->question->choices->items[0]->subquestions)
                <div class="space-y-2">
                    <p class="text-sm font-semibold">{{ __('Subsoal') }}</p>
                    <div class="flex flex-col gap-4">
                        @foreach ($this->question->choices->items[0]->subquestions as $index => $subquestion)
                            <div class="flex flex-col gap-6 rounded-lg border border-light-blue bg-[#D9ECFB] p-6">
                                <p class="font-bold">{{ __('Subsoal ' . $index + 1) }}</p>
                                <div class="w-[250px]">
                                    <livewire:components.selectbox
                                        :selected_option="$subquestion['mode']"
                                        :data_source="[]"
                                        disabled
                                    />
                                </div>

                                @if (isset($subquestion['option_question']))
                                    <div class="w-[250px]">
                                        <p class="mb-2 text-sm font-semibold">{{ __('Opsi') }}</p>
                                        <livewire:components.selectbox
                                            :selected_option="$subquestion['option_question']"
                                            :data_source="[]"
                                            disabled
                                        />
                                    </div>
                                @endif

                                <div>
                                    <p class="mb-2 text-sm font-semibold">{{ __('Konten Subsoal') }}</p>
                                    <p>{!! $subquestion['text'] !!}</p>
                                </div>

                                <div class="flex flex-1 flex-col gap-6">
                                    @foreach ($subquestion['options'] as $option)
                                        @if ($subquestion['mode'] === 'Pilihan Tunggal')
                                            <div class="flex gap-4">
                                                <input
                                                    type="radio"
                                                    class="my-auto h-5 w-5 cursor-not-allowed"
                                                    disabled
                                                />
                                                <input
                                                    id="options.{{ $option['id'] }}"
                                                    type="text"
                                                    value="{{ $option['text'] }}"
                                                    readonly
                                                    class="block w-full cursor-not-allowed rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-500 focus:ring-blue-500 disabled:cursor-not-allowed disabled:opacity-50 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                                                />
                                            </div>
                                        @endif

                                        @if ($subquestion['mode'] === 'Pilihan Lebih dari satu')
                                            <div class="flex gap-4">
                                                <input
                                                    type="checkbox"
                                                    disabled
                                                    class="my-auto h-5 w-5 rounded accent-blue-ui"
                                                />
                                                <input
                                                    id="options.{{ $option['id'] }}"
                                                    type="text"
                                                    readonly
                                                    value="{{ $option['text'] }}"
                                                    class="block w-full cursor-not-allowed rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-500 focus:ring-blue-500 disabled:cursor-not-allowed disabled:opacity-50 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                                                />
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endif

    <div class="mt-10 flex gap-2">
        <button
            class="h-fit rounded-lg bg-blue-ui px-4 py-3 text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
            wire:click="goToEditPage"
        >
            {{ __('Edit Soal') }}
        </button>
        <div class="my-auto">
            <button
                class="transition-300 h-fit px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                wire:click="backToPreviousPage"
            >
                {{ __('Kembali ke Bank Soal') }}
            </button>
        </div>
    </div>
</div>
