<?php

namespace App\Services;

use App\Models\MeasuringInstrument;

class MeasuringInstrumentService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }

    public function getAllMeasuringInstruments($page)
    {
        $measuring_instrument_query = MeasuringInstrument::with(['questionCategories', 'questions'])->paginate(
            5,
            ['*'],
            'page',
            $page
        );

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
            'type' => $measuring_instrument_query->questionCategories->type,
            'instruction_title' => $measuring_instrument_query->questionCategories->instruction_title,
            'instruction_description' => $measuring_instrument_query->questionCategories->instruction_description,
            'sample_question_description' =>
                $measuring_instrument_query->questionCategories->sample_question_description,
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

    public function getInstructionByQuestionType($type = null)
    {
        $measuring_instrument_query = MeasuringInstrument::with('questionCategories')
            ->whereHas('questionCategories', function ($query) use ($type) {
                if ($type) {
                    $query->where('type', $type);
                }
            })
            ->get();

        $list_of_instruction = collect($measuring_instrument_query)
            ->transform(
                fn($measuring_instrument) => (object) [
                    'id' => $measuring_instrument->questionCategories->app_id,
                    'title' => $measuring_instrument->questionCategories->instruction_title,
                    'description' => $measuring_instrument->questionCategories->instruction_description,
                    'sample_question_description' =>
                        $measuring_instrument->questionCategories->sample_question_description,
                ]
            )
            ->all();

        return $list_of_instruction;
    }
}
