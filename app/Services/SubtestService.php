<?php

namespace App\Services;

use App\Models\Subtest;

class SubtestService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }

    public function getAllSubtest()
    {
        $subtest_query = Subtest::with(['measuringInstruments.questionCategories'])->paginate(20);

        $subtest_metadata = collect($subtest_query->items())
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
                                'type' => $measuringInstrument->questionCategories->type,
                                'instruction_title' => $measuringInstrument->questionCategories->instruction_title,
                            ]
                        )
                        ->all(),
                ]
            )
            ->all();

        dd($subtest_metadata);
    }
}
