<?php

namespace App\Services;

use App\DTO\Subtests\CreateSubtest;
use App\Models\MeasuringInstrument;
use App\Models\Subtest;

class SubtestService
{
    private $randomizeService;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->randomizeService = new RandomizeService();
    }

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

    public function getAllSubtest($calculation_type = null, $component_id = null, $query_params = null)
    {
        $subtest_query = Subtest::with(['testComponents', 'measuringInstruments.questionCategories', 'measuringInstruments.questions', 'norm'])
            ->whereHas('testComponents', function ($query) use ($query_params, $component_id) {
                $query->where('test_component_id', $component_id);

                if ($query_params) {
                    $query->whereLike('title', '%' . $query_params . '%');
                }
            })
            ->when($calculation_type, function ($query) use ($calculation_type) {
                if ($calculation_type === 'Norma tanpa Kalibrasi') {
                    $query->whereNull('norm_id');
                }
                if ($calculation_type === 'Norma Kalibrasi') {
                    $query->whereNotNull('norm_id');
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

        if ($formData->norm_id !== null) {
            if ($subtest->norm !== null) {
                $subtest->norm()->dissociate();
            }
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

    public function addInformedConsentToSubtest($scheduled_test_query, $subtest_mapped)
    {
        foreach ($scheduled_test_query->informed_consent as $informed_consent) {
            $target_subtest_index = array_search($informed_consent['id'], array_column($subtest_mapped, 'id'));
            if ($target_subtest_index !== false) {
                array_splice($subtest_mapped, $target_subtest_index + 1, 0, [
                    (object)[
                        'id' => $this->randomizeService->setCuid2(15),
                        'name' => $informed_consent['name'],
                        'order' => null,
                        'measuring_instrument' => null,
                        'settings' => null,
                        'questions' => null,
                        'totalScore' => null,
                        'isComplete' => false,
                        'options' => array_map(function ($option) {
                            return (object)[
                                'subtest' => (object)[
                                    'id' => $option['subtest']['id'],
                                    'name' => $option['subtest']['name'],
                                ],
                            ];
                        }, $informed_consent['options']),
                        'informed_question' => $informed_consent['informed_question'],
                    ]
                ]);
            }
        }

        return $subtest_mapped;
    }

    public function reOrderSubtest($scheduled_test_query)
    {
        $subtestOrder = [];
        if (
            str_contains($scheduled_test_query->testCategories->name, 'IQ')
            || str_contains($scheduled_test_query->testCategories->name, 'Intelligence')
            || str_contains($scheduled_test_query->testCategories->name, 'Intelegensi')
        ) {
            $subtestOrder = [
                'Reading Comprehension',
                'Working Memory',
                'Quantitative',
                'Induction',
                'Visualization',
                'Perceptual Speed',
            ];
        }

        if (
            str_contains($scheduled_test_query->testCategories->name, 'Minat')
            || str_contains($scheduled_test_query->testCategories->name, 'Karir')
            || str_contains($scheduled_test_query->testCategories->name, 'Bakat')
        ) {
            $subtestOrder = [
                'Ipsative-Activity preferences',
                'Ipsative-Occupation preferences',
                'Normative-Activity Preferences & Perceived Competence',
                'Normative-Occupation Preferences',
            ];
        }

        if (
            str_contains($scheduled_test_query->testCategories->name, 'Survei Kesehatan Mental BI')
            || str_contains($scheduled_test_query->testCategories->name, 'SKM')
        ) {
            $subtestOrder = [
                'Kessler-10',
                'Resiliensi',
                'Kepuasan Hidup',
                'Positive Affect Negative Affect Scale (PANAS)',
                'Ranah Kepuasan Hidup (LSD)',
                'Depresi',
                'Skrining Psikotrauma Global',
                'Sikap Terhadap Bekerja di BI'
            ];
        }

        $orderMap = array_flip($subtestOrder);

        $subtest_mapped =  $scheduled_test_query->subtests
            ->sortBy(function ($subtest) use ($orderMap) {
                return $orderMap[$subtest->title] ?? PHP_INT_MAX;
            })
            ->values()
            ->map(
                fn($subtest, $index) => (object) [
                    'id' => $subtest->app_id,
                    'order' => $index + 1,
                    'name' => $subtest->title,
                    'have_many_measuring_instrument' => $subtest->measuringInstruments->count() > 1,
                    'measuring_instrument' => $subtest->measuringInstruments->pluck('name')->first(),
                    'settings' => (object) [
                        'number_of_questions' => $subtest->number_of_questions,
                        'duration' => $subtest->duration,
                        'is_have_time_limit' => $subtest->is_have_time_limit,
                        'is_random_questions' => $subtest->is_random_questions,
                        'is_random_answers' => $subtest->is_random_answers,
                        'is_back_to_previous_question' => $subtest->is_back_to_previous_question,
                    ],
                    'totalScore' => 0,
                    'isComplete' => false,
                    'questions' => $subtest->measuringInstruments
                        ->flatMap(
                            fn($measuringInstrument) => (
                                $subtest->is_random_questions ? $measuringInstrument->questions->take($subtest->number_of_questions)->shuffle()
                                : $measuringInstrument->questions->take($subtest->number_of_questions)
                            )->map(
                                function ($question, $index) use ($subtest) {
                                    $randomize_answer = collect($question->choices->items)
                                        ->shuffle()
                                        ->all();

                                    $question_metadata = (object) [
                                        'id' => $question->app_id,
                                        'order' => $index + 1,
                                        'level' => $question->level,
                                        'attachment' => $question->attachment,
                                        'description' => $question->description,
                                        'instruction_title' => $question->questionCategories?->instruction_title,
                                        'instruction_description' =>
                                        $question->questionCategories?->instruction_description,
                                        'literature_title' =>
                                        $question->literatures !== null ? $question->literatures->title : null,
                                        'literature_content' =>
                                        $question->literatures !== null ? $question->literatures->content : null,
                                        'choices' => (object) array_merge((array) $question->choices, [
                                            'items' => ($subtest->is_random_answers && str_contains($question->type, 'Pilihan Ganda'))
                                                ? $randomize_answer
                                                : $question->choices->items,
                                            'userAnswer' => null,
                                            'answered_at' => null,
                                        ]),
                                        'settings' => $question->settings === null ? null : (object) $question->settings,
                                        'type' => $question->type,
                                    ];

                                    if ($index === 0) {
                                        $question_metadata->sample_question_description =
                                            $question->questionCategories?->sample_question_description !== null
                                            ? $question->questionCategories?->sample_question_description
                                            : null;
                                        $question_metadata->sample_question_attachment =
                                            $question->questionCategories?->sample_question_attachment !== null
                                            ? $question->questionCategories?->sample_question_attachment
                                            : null;
                                        $question_metadata->sample_question_choices =
                                            $question->questionCategories?->sample_question_choices !== null
                                            ? $question->questionCategories?->sample_question_choices
                                            : null;
                                        $question_metadata->sample_question_literature_title =
                                            $question->questionCategories?->sample_question_literature_title !== null
                                            ? $question->questionCategories?->sample_question_literature_title
                                            : null;
                                        $question_metadata->sample_question_literature_content =
                                            $question->questionCategories?->sample_question_literature_content !== null
                                            ? $question->questionCategories?->sample_question_literature_content
                                            : null;
                                    }
                                    return $question_metadata;
                                }
                            )
                        )->all(),
                ]
            )->all();

        if ($scheduled_test_query->informed_consent !== null) {
            $subtest_with_informed_consent = $this->addInformedConsentToSubtest($scheduled_test_query, $subtest_mapped);
            $subtest_with_informed_consent_mapped = array_map(function ($item, $index) {
                $item->order = $index + 1;
                return $item;
            }, $subtest_with_informed_consent, array_keys($subtest_with_informed_consent));

            return $subtest_with_informed_consent_mapped;
        }

        return $subtest_mapped;
    }
}
