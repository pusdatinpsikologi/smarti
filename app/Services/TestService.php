<?php

namespace App\Services;

use App\DTO\Tests\CreateTest;
use App\DTO\Tests\UpdateTest;
use App\Models\ScheduledTest;
use App\Models\Subtest;
use App\Models\Test;
use App\Models\TestCategory;

class TestService
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}

    public function getAllTests($query_params = null, $offset = null)
    {
        $test_query = Test::with('subtests')
            ->when($query_params, function ($query) use ($query_params) {
                $query->whereLike('name', '%' . $query_params . '%');
            })
            ->whereIn('status', ['activated', 'deactivated'])
            ->orderBy('created_at', 'desc')
            ->paginate($offset, ['*'], 'page', 1);

        $list_of_test_metadata = collect($test_query->items())
            ->transform(function ($test) {
                return (object) [
                    'id' => $test->app_id,
                    'name' => $test->name,
                    'description' => $test->description,
                    'status' => $test->status,
                    'thumbnail' => $test->thumbnail,
                    'duration' => $test->duration,
                    'total_questions' => $test->subtests->sum(function ($subtest) {
                        return $subtest->number_of_questions;
                    }),
                ];
            })
            ->all();

        $all_test = (object) [
            'tests' => $list_of_test_metadata,
            'item_per_page' => $test_query->perPage(),
            'current_page' => $test_query->currentPage(),
            'last_page' => $test_query->lastPage(),
            'total' => $test_query->total(),
        ];

        return $all_test;
    }

    public function generateTestCode()
    {
        $latest_code = Test::query()
            ->whereLike('code', '%' . 'TST' . '%')
            ->latest('id')
            ->value('code');

        if ($latest_code) {
            $number = (int) substr($latest_code, 3);
            $incremental_number = str_pad($number + 1, 6, '0', STR_PAD_LEFT);
        } else {
            $incremental_number = '000001';
        }

        return 'TST' . $incremental_number;
    }

    public function createTest(CreateTest $formdata)
    {
        $new_test = Test::query()->create([
            'code' => $this->generateTestCode(),
            'name' => $formdata->test_name,
            'type' => $formdata->test_type,
            'thumbnail' =>
            $formdata->test_thumbnail !== null ? '/private/thumbnails/' . $formdata->test_thumbnail : null,
            'description' => $formdata->test_description,
            'duration' => $formdata->test_duration,
            'total_score' => $formdata->total_score,
            'is_use_camera' => $formdata->is_use_camera,
            'is_show_test_result' => $formdata->is_show_test_result,
            'calculation_type' => $formdata->calculation_type,
            'location' => $formdata->location,
            'informed_consent' => $formdata->informed_consent,
            'status' => 'activated',
        ]);

        $test_category_id = TestCategory::whereCuid($formdata->test_category_id)
            ->pluck('id')
            ->first();
        $new_test->testCategories()->associate($test_category_id);
        $new_test->save();

        $subtest_ids = [];
        foreach ($formdata->list_of_subtest as $subtest) {
            $subtest_ids[] = Subtest::whereCuid($subtest)->pluck('id')->first();
        }
        $new_test->subtests()->attach($subtest_ids);

        return $new_test;
    }

    public function updateTest(UpdateTest $formdata)
    {
        $selected_test = Test::whereCuid($formdata->test_id)->first();
        $selected_test->name = $formdata->test_name;
        $selected_test->type = $formdata->test_type;
        $selected_test->description = $formdata->test_description;
        $selected_test->thumbnail = $formdata->test_thumbnail ?? '/private/thumbnails/' . $formdata->test_thumbnail;
        $selected_test->duration = $formdata->test_duration;
        $selected_test->total_score = $formdata->total_score;
        $selected_test->is_use_camera = $formdata->is_use_camera;
        $selected_test->is_show_test_result = $formdata->is_show_test_result;
        $selected_test->calculation_type = $formdata->calculation_type;
        $selected_test->location = $formdata->location;
        $selected_test->informed_consent = $formdata->informed_consent;
        $selected_test->save();

        $test_category_id = TestCategory::whereCuid($formdata->test_category_id)
            ->pluck('id')
            ->first();
        $selected_test->testCategories()->associate($test_category_id);
        $selected_test->save();

        $subtest_ids = [];
        foreach ($formdata->list_of_subtest as $subtest) {
            $subtest_ids[] = Subtest::whereCuid($subtest)->pluck('id')->first();
        }
        $selected_test->subtests()->sync($subtest_ids);

        return $selected_test;
    }

    public function getTestById($id)
    {
        $test_query = Test::with([
            'subtests.measuringInstruments.questionCategories',
            'subtests.testComponents',
            'testCategories',
        ])
            ->whereCuid($id)
            ->firstOrFail();

        return (object) [
            'id' => $test_query->app_id,
            'name' => $test_query->name,
            'description' => $test_query->description,
            'type' => $test_query->type,
            'thumbnail' => $test_query->thumbnail,
            'duration' => $test_query->duration,
            'status' => $test_query->status,
            'is_show_test_result' => $test_query->is_show_test_result,
            'is_use_camera' => $test_query->is_use_camera,
            'total_questions' => $test_query->subtests->sum(function ($subtest) {
                return $subtest->number_of_questions;
            }),
            'test_category_id' => $test_query->testCategories->app_id,
            'subtests' => $test_query->subtests
                ->transform(function ($subtest) {
                    return (object) [
                        'id' => $subtest->app_id,
                        'title' => $subtest->title,
                        'number_of_questions' => $subtest->number_of_questions,
                        'duration' => $subtest->duration,
                        'score_maximum' => $subtest->score_maximum,
                        'is_random_answers' => $subtest->is_random_answers,
                        'is_random_questions' => $subtest->is_random_questions,
                        'is_back_to_previous_question' => $subtest->is_back_to_previous_question,
                        'is_have_time_limit' => $subtest->is_have_time_limit,
                        'number_of_easy_questions' => $subtest->number_of_easy_questions,
                        'number_of_medium_questions' => $subtest->number_of_medium_questions,
                        'number_of_hard_questions' => $subtest->number_of_hard_questions,
                        'number_of_points' => $subtest->number_of_points,
                        'measuring_instrument' => array_map(function ($measuring_instrument) {
                            return (object) [
                                'name' => $measuring_instrument->name,
                                'type' => $measuring_instrument->questionCategories === null ? null : $measuring_instrument->questionCategories->type->value,
                            ];
                        }, $subtest->measuringInstruments->all()),
                        'component_id' => $subtest->testComponents->id,
                        'deleted_at' => $subtest->deleted_at,
                    ];
                })
                ->all(),
            'calculation_type' => $test_query->calculation_type,
            'location' => $test_query->location,
            'informed_consent' => $test_query->informed_consent === null ? null : array_map(function ($informed_consent) {
                return (object) [
                    'id' => $informed_consent['id'],
                    'name' => $informed_consent['name'],
                    'informed_question' => $informed_consent['informed_question'],
                    'options' => array_map(function ($option) {
                        return (object) [
                            'id' => $option['id'],
                            'text' => $option['text'],
                            'subtest' => (object) [
                                'id' => $option['subtest']['id'],
                                'name' => $option['subtest']['name'],
                            ],
                        ];
                    }, $informed_consent['options']),
                ];
            }, $test_query->informed_consent),
        ];
    }


    public function toggleTestPackageStatus(string $test_id, string $status)
    {
        $list_scheduled_test_associate_with_test = ScheduledTest::with('testPackages')
            ->whereHas('tests', function ($query) use ($test_id) {
                $query->where('tests.id', $test_id);
            })->get();

        if ($list_scheduled_test_associate_with_test->isNotEmpty()) {
            foreach ($list_scheduled_test_associate_with_test as $scheduled_test) {
                if ($scheduled_test->testPackages->isNotEmpty()) {
                    $scheduled_test->testPackages()->first()->update(['status' => $status]);
                }
            }
        }
    }

    public function deactivateTestById($id)
    {
        $test = Test::whereCuid($id)->first();
        $test->status = 'deactivated';
        $test->save();

        $this->toggleTestPackageStatus($test->id, 'deactivated');

        return $test->status;
    }

    public function activateTestById($id)
    {
        $test = Test::whereCuid($id)->first();
        $test->status = 'activated';
        $test->save();

        $this->toggleTestPackageStatus($test->id, 'active');

        return $test->status;
    }
}
