<?php

namespace App\Services;

use App\DTO\Subtests\CreateSubtest;
use App\Models\MeasuringInstrument;
use App\Models\Subtest;

class SubtestService
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}

    public function createSubtest(CreateSubtest $formData)
    {
        $new_subtest = Subtest::query()->create([
            'title' => $formData->name,
            'number_of_questions' => $formData->settings->number_of_questions,
            'number_of_easy_questions' => $formData->settings->number_of_easy_questions,
            'number_of_medium_questions' => $formData->settings->number_of_medium_questions,
            'number_of_hard_questions' => $formData->settings->number_of_hard_questions,
            'duration' => $formData->settings->duration,
            'is_random_questions' => $formData->settings->is_random_questions,
            'is_back_to_previous_question' => $formData->settings->is_back_to_previous_question,
            'is_random_answers' => $formData->settings->is_random_answers,
            'is_have_time_limit' => $formData->settings->is_have_time_limit,
        ]);

        $new_subtest->testComponents()->associate($formData->component_id);

        if ($formData->norm_id !== null) {
            $new_subtest->norm()->associate($formData->norm_id);
        }
        $new_subtest->save();

        foreach ($formData->measuring_instrument_id as $id) {
            $measuring_instrument_id = MeasuringInstrument::whereCuid($id)->first()->id;
            $new_subtest->measuringInstruments()->attach($measuring_instrument_id);
        }

        return $new_subtest;
    }

    public function getAllSubtest($component_id = null, $query_params = null)
    {
        $subtest_query = Subtest::with(['testComponents', 'measuringInstruments.questionCategories', 'measuringInstruments.questions', 'norm'])
            ->whereHas('testComponents', function ($query) use ($query_params, $component_id) {
                $query->where('test_component_id', $component_id);

                if ($query_params) {
                    $query->whereLike('title', '%' . $query_params . '%');
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $subtests = collect($subtest_query->items())
            ->transform(
                fn($subtest) => (object) [
                    'id' => $subtest->app_id,
                    'title' => $subtest->title,
                    'number_of_questions' => $subtest->number_of_questions,
                    'duration' => $subtest->duration,
                    'is_have_time_limit' => $subtest->is_have_time_limit,
                    'is_back_to_previous_question' => $subtest->is_back_to_previous_question,
                    'is_random_questions' => $subtest->is_random_questions,
                    'is_random_answers' => $subtest->is_random_answers,
                    'number_of_easy_questions' => $subtest->number_of_easy_questions,
                    'number_of_medium_questions' => $subtest->number_of_medium_questions,
                    'number_of_hard_questions' => $subtest->number_of_hard_questions,
                    'measuring_instrument' => $subtest->measuringInstruments
                        ->transform(
                            fn($measuringInstrument) => (object) [
                                'id' => $measuringInstrument->app_id,
                                'code' => $measuringInstrument->code,
                                'name' => $measuringInstrument->name . ' ' . '(' . $measuringInstrument->code . ')',
                                'question_category' => $measuringInstrument->questionCategories === null ? $measuringInstrument->type : $measuringInstrument->questionCategories->type->value,
                                'total_questions' => $measuringInstrument->questions->count(),
                                'total_easy_questions' => $measuringInstrument->questions->where('level', 'Easy')->count(),
                                'total_medium_questions' => $measuringInstrument->questions->where('level', 'Medium')->count(),
                                'total_hard_questions' => $measuringInstrument->questions->where('level', 'Hard')->count(),
                                'type' => $measuringInstrument->questionCategories === null ? $measuringInstrument->type : $measuringInstrument->questionCategories->type->value,
                            ]
                        )
                        ->all(),
                    'norm' => $subtest->norm === null ? null : (object)[
                        'id' => $subtest->norm->id,
                        'name' => $subtest->norm->name,
                        'year' => $subtest->norm->year,
                        'norm_indicator' => $subtest->norm->norm_indicator,
                        'number_of_questions' => $subtest->norm->number_of_questions,
                        'type' => 'norm-option',
                    ],
                    'is_designed_by_admin' => $subtest->is_designed_by_admin,
                ]
            )
            ->all();

        return $subtests;
    }

    public function deleteSubtest($subtest_id)
    {
        $subtest = Subtest::with(['measuringInstruments', 'tests'])->whereCuid($subtest_id)->first();

        if ($subtest !== null) {
            if ($subtest->tests->isNotEmpty()) {
                $subtest_is_used_in_test = $subtest->tests->filter(function ($item) {
                    return $item->status === 'activated';
                });

                if ($subtest_is_used_in_test->isNotEmpty()) {
                    return 'Subtest is used in test';
                }
            }

            $subtest->measuringInstruments()->detach();
            $subtest->tests()->detach();
            $subtest->delete();
            return $subtest;
        }
    }


    public function editSubtest(string $subtestId, CreateSubtest $formData)
    {
        $subtest = Subtest::whereCuid($subtestId)->first();
        $subtest->title = $formData->name;
        $subtest->number_of_questions = $formData->settings->number_of_questions;
        $subtest->number_of_easy_questions = $formData->settings->number_of_easy_questions;
        $subtest->number_of_medium_questions = $formData->settings->number_of_medium_questions;
        $subtest->number_of_hard_questions = $formData->settings->number_of_hard_questions;
        $subtest->duration = $formData->settings->duration;
        $subtest->is_random_questions = $formData->settings->is_random_questions;
        $subtest->is_back_to_previous_question = $formData->settings->is_back_to_previous_question;
        $subtest->is_random_answers = $formData->settings->is_random_answers;
        $subtest->is_have_time_limit = $formData->settings->is_have_time_limit;

        if ($subtest->norm_id !== null && $subtest->norm_id !== $formData->norm_id) {
            $subtest->norm()->dissociate();
            $subtest->norm()->associate($formData->norm_id);
        }

        $subtest->save();

        $measuring_instrument_ids = [];
        foreach ($formData->measuring_instrument_id as $measuring_instrument) {
            $measuring_instrument_ids[] = MeasuringInstrument::whereCuid($measuring_instrument)->pluck('id')->first();
        }
        $subtest->measuringInstruments()->sync($measuring_instrument_ids);

        return $subtest;
    }
}
