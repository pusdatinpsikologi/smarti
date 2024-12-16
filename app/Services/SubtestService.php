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
    public function __construct()
    {
    }

    public function createSubtest(CreateSubtest $formData)
    {
        $new_subtest = Subtest::query()->create([
            'title' => $formData->name,
            'number_of_questions' => $formData->settings->number_of_questions,
            'number_of_easy_questions' => $formData->settings->number_of_easy_questions,
            'number_of_medium_questions' => $formData->settings->number_of_medium_questions,
            'number_of_hard_questions' => $formData->settings->number_of_hard_questions,
            'number_of_points' => $formData->settings->number_of_points,
            'score_maximum' => $formData->settings->score_maximum,
            'duration' => $formData->settings->duration,
            'is_random_questions' => $formData->settings->is_random_questions,
            'is_back_to_previous_question' => $formData->settings->is_back_to_previous_question,
            'is_random_answers' => $formData->settings->is_random_answers,
            'is_have_time_limit' => $formData->settings->is_have_time_limit,
        ]);

        $new_subtest->testComponents()->associate($formData->component_id);
        $new_subtest->save();

        foreach ($formData->measuring_instrument_id as $id) {
            $measuring_instrument_id = MeasuringInstrument::whereCuid($id)->first()->id;
            $new_subtest->measuringInstruments()->attach($measuring_instrument_id);
        }

        return $new_subtest;
    }

    public function getAllSubtest($component_id = null, $query_params = null)
    {
        $subtest_query = Subtest::with(['testComponents', 'measuringInstruments.questionCategories'])
            ->whereHas('testComponents', function ($query) use ($query_params, $component_id) {
                $query->where('test_component_id', $component_id);

                if ($query_params) {
                    $query->whereLike('title', '%' . $query_params . '%');
                }
            })
            ->paginate(20);

        $subtests = collect($subtest_query->items())
            ->transform(
                fn($subtest) => (object) [
                    'id' => $subtest->app_id,
                    'title' => $subtest->title,
                    'number_of_questions' => $subtest->number_of_questions,
                    'duration' => $subtest->duration,
                    'score_maximum' => $subtest->score_maximum,
                    'is_have_time_limit' => $subtest->is_have_time_limit,
                    'is_back_to_previous_question' => $subtest->is_back_to_previous_question,
                    'is_random_questions' => $subtest->is_random_questions,
                    'is_random_answers' => $subtest->is_random_answers,
                    'number_of_easy_questions' => $subtest->number_of_easy_questions,
                    'number_of_medium_questions' => $subtest->number_of_medium_questions,
                    'number_of_hard_questions' => $subtest->number_of_hard_questions,
                    'number_of_points' => $subtest->number_of_points,
                    'measuring_instrument' => $subtest->measuringInstruments
                        ->transform(
                            fn($measuringInstrument) => (object) [
                                'name' => $measuringInstrument->name,
                                'type' => $measuringInstrument->questionCategories->type->value,
                            ]
                        )
                        ->all(),
                ]
            )
            ->all();

        return $subtests;
    }
}
