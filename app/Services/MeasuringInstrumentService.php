<?php

namespace App\Services;

use App\DTO\MeasuringInstrument\CreateInstruction;
use App\DTO\MeasuringInstrument\CreateMeasuringInstrument;
use App\DTO\MeasuringInstrument\UpdateMeasuringInstrument;
use App\Models\MeasuringInstrument;
use App\Models\Question;
use App\Models\QuestionCategory;
use Illuminate\Support\Facades\Auth;

class MeasuringInstrumentService
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}

    public function getAllMeasuringInstruments($page, $offset, $query_params = null)
    {
        $measuring_instrument_query = MeasuringInstrument::with(['questionCategories', 'questions'])
            ->when($query_params, function ($query) use ($query_params) {
                return $query
                    ->whereLike('code', '%' . $query_params . '%')
                    ->orWhereLike('name', '%' . $query_params . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate($offset, ['*'], 'page', $page);

        $measurement_instrument_metadata = collect($measuring_instrument_query->items())
            ->transform(
                fn($measuring_instrument) => (object) [
                    'id' => $measuring_instrument->app_id,
                    'code' => $measuring_instrument->code,
                    'name' => $measuring_instrument->name,
                    'total_question' => $measuring_instrument->questions->count(),
                    'updated_by' => $measuring_instrument->updated_by,
                    'updated_at' => $measuring_instrument->updated_at,
                ]
            )
            ->all();

        $list_of_measuring_instrument = (object) [
            'measuring_instrument' => $measurement_instrument_metadata,
            'item_per_page' => $measuring_instrument_query->perPage(),
            'current_page' => $measuring_instrument_query->currentPage(),
            'last_page' => $measuring_instrument_query->lastPage(),
            'total_measuring_instrument' => $measuring_instrument_query->total(),
            'previous_page_url' => $measuring_instrument_query->previousPageUrl(),
            'next_page_url' => $measuring_instrument_query->nextPageUrl(),
        ];

        return $list_of_measuring_instrument;
    }

    public function getMeasuringInstrumentDetail($id)
    {
        $measuring_instrument_query = MeasuringInstrument::with(['questionCategories', 'questions'])
            ->where('app_id', $id)
            ->first();

        return (object) [
            'id' => $measuring_instrument_query->app_id,
            'code' => $measuring_instrument_query->code,
            'name' => $measuring_instrument_query->name,
            'type' => $measuring_instrument_query->questionCategories === null ? $measuring_instrument_query->type : $measuring_instrument_query->questionCategories->type->value,
            'instruction_id' => $measuring_instrument_query->questionCategories === null ? null : $measuring_instrument_query->questionCategories->app_id,
            'instruction_title' => $measuring_instrument_query->questionCategories === null ? null : $measuring_instrument_query->questionCategories->instruction_title,
            'instruction_description' => $measuring_instrument_query->questionCategories === null ? null : $measuring_instrument_query->questionCategories->instruction_description,
            'sample_question_description' =>
            $measuring_instrument_query->questionCategories === null ? null : $measuring_instrument_query->questionCategories->sample_question_description,
            'sample_question_choices' => $measuring_instrument_query->questionCategories === null ? null : $measuring_instrument_query->questionCategories->sample_question_choices,
            'sample_question_attachment' => $measuring_instrument_query->questionCategories === null ? null : $measuring_instrument_query->questionCategories->sample_question_attachment,
            'sample_question_literature_title' =>
            $measuring_instrument_query->questionCategories === null ? null : $measuring_instrument_query->questionCategories->sample_question_literature_title,
            'sample_question_literature_content' =>
            $measuring_instrument_query->questionCategories === null ? null : $measuring_instrument_query->questionCategories->sample_question_literature_content,
            'questions' => collect($measuring_instrument_query->questions)
                ->transform(
                    fn($question) => (object) [
                        'id' => $question->app_id,
                        'code' => $question->code,
                        'level' => $question->level,
                        'description' => $question->description,
                        'attachment' => $question->attachment,
                        'choices' => $question->choices,
                    ]
                )
                ->all(),
            'updated_by' => $measuring_instrument_query->updated_by,
            'updated_at' => $measuring_instrument_query->updated_at,
        ];
    }

    public function generateMeasuringInstrumentCode($questionType)
    {
        $prefix = null;
        switch ($questionType) {
            case 'Pilihan Ganda':
                $prefix = 'MIMI';
                break;
            case 'Pilihan Ganda Bacaan':
                $prefix = 'MIMC';
                break;
            case 'Essay':
                $prefix = 'MIES';
                break;
            case 'Most-Least':
                $prefix = 'MIML';
                break;
            case 'Skala Likert':
                $prefix = 'MILS';
                break;
            case 'Mixed':
                $prefix = 'MIMX';
                break;
            default:
                $prefix = 'MIMI';
                break;
        }

        $latest_code = MeasuringInstrument::query()
            ->whereLike('code', '%' . $prefix . '%')
            ->latest('id')
            ->value('code');

        if ($latest_code) {
            $number = (int) substr($latest_code, 4);
            $incremental_number = str_pad($number + 1, 6, '0', STR_PAD_LEFT);
        } else {
            $incremental_number = '000001';
        }

        return $prefix . $incremental_number;
    }

    public function createMeasuringInstrument(CreateMeasuringInstrument $formData)
    {
        $new_measuring_instrument = MeasuringInstrument::query()->create([
            'name' => $formData->name,
            'code' => $this->generateMeasuringInstrumentCode($formData->questionType),
            'created_by' => Auth::user()->name,
        ]);

        $questionCategoryId = null;
        if ($formData->questionCategoryId !== null) {
            $questionCategoryId = QuestionCategory::whereCuid($formData->questionCategoryId)->first()->id;
        }

        $questionIds = [];
        foreach ($formData->questionsId as $id) {
            $question = Question::whereCuid($id)->first();
            $questionIds[] = $question->id;

            if ($question->question_category_id === null && $questionCategoryId !== null) {
                $question->questionCategories()->associate($questionCategoryId);
                $question->save();
            }
        }

        $new_measuring_instrument->questionCategories()->associate($questionCategoryId);
        $new_measuring_instrument->save();

        $new_measuring_instrument->questions()->attach($questionIds);
        return $new_measuring_instrument;
    }

    public function updateMeasuringInstrument(UpdateMeasuringInstrument $formData)
    {
        $selected_measuring_instrument = MeasuringInstrument::whereCuid($formData->measuringInstrumentId)->first();
        $selected_measuring_instrument->name = $formData->name;
        $selected_measuring_instrument->updated_by = Auth::user()->email;

        $question_categories = null;
        if ($formData->questionCategoryId !== null) {
            $question_categories = QuestionCategory::whereCuid($formData->questionCategoryId)->first();
        }

        $questionIds = [];
        foreach ($formData->questionsId as $id) {
            $question = Question::whereCuid($id)->first();
            $questionIds[] = $question->id;

            if ($question->question_category_id === null && $question_categories !== null) {
                $question->questionCategories()->associate($question_categories->id);
                $question->save();
            }
        }

        $selected_measuring_instrument->question_category_id = $question_categories === null ? null : $question_categories->id;
        $selected_measuring_instrument->save();
        $selected_measuring_instrument->questions()->sync($questionIds);

        return $selected_measuring_instrument;
    }

    public function createInstruction(CreateInstruction $formData)
    {
        $new_instruction = QuestionCategory::query()->create([
            'instruction_title' => $formData->instructionTitle,
            'instruction_description' => $formData->instructionDescription,
            'sample_question_description' => $formData->sampleQuestionDescription,
            'sample_question_choices' => $formData->sampleQuestionChoices,
            'sample_question_attachment' => $formData->sampleQuestionAttachment,
            'sample_question_literature_title' => $formData->sampleQuestionLiteratureTitle,
            'sample_question_literature_content' => $formData->sampleQuestionLiteratureContent,
            'type' => $formData->questionType,
            'created_by' => Auth::user()->name,
        ]);

        return (object) [
            'id' => $new_instruction->app_id,
            'title' => $new_instruction->instruction_title,
            'description' => $new_instruction->instruction_description,
            'sample_question_description' => $new_instruction->sample_question_description,
            'sample_question_choices' => $new_instruction->sample_question_choices,
            'sample_question_attachment' => $new_instruction->sample_question_attachment,
            'sample_question_literature_title' => $new_instruction->sample_question_literature_title,
            'sample_question_literature_content' => $new_instruction->sample_question_literature_content,
        ];
    }

    public function getListOfMeasuringInstrument()
    {
        $measuring_instrument_query = MeasuringInstrument::with(['questionCategories', 'questions'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->all();

        return array_map(function ($measuring_instrument) {
            return (object) [
                'id' => $measuring_instrument->app_id,
                'name' => $measuring_instrument->name . ' ' . '(' . $measuring_instrument->code . ')',
                'question_category' => $measuring_instrument->questionCategories === null ? $measuring_instrument->type : $measuring_instrument->questionCategories->type->value,
                'total_questions' => $measuring_instrument->questions->count(),
                'total_easy_questions' => $measuring_instrument->questions->where('level', 'Easy')->count(),
                'total_medium_questions' => $measuring_instrument->questions->where('level', 'Medium')->count(),
                'total_hard_questions' => $measuring_instrument->questions->where('level', 'Hard')->count(),
                'type' => 'measuring-instrument',
            ];
        }, $measuring_instrument_query);
    }
}
