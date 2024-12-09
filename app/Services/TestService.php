<?php

namespace App\Services;

use App\DTO\Tests\CreateTest;
use App\Models\Subtest;
use App\Models\Test;
use App\Models\TestCategory;

class TestService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }

    public function getAllTests($query_params = null)
    {
        $test_query = Test::with('subtests')
            ->when($query_params, function ($query) use ($query_params) {
                $query->whereLike('name', '%' . $query_params . '%');
            })
            ->get();

        $list_of_test = $test_query
            ->transform(function ($test) {
                return (object) [
                    'id' => $test->id,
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

        return $list_of_test;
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
            'thumbnail' => '/private/thumbnails/' . $formdata->test_thumbnail,
            'description' => $formdata->test_description,
            'duration' => $formdata->test_duration,
            'total_score' => $formdata->total_score,
            'is_use_camera' => $formdata->is_use_camera,
            'is_use_automatic_assessment' => $formdata->is_use_automatic_assessment,
            'is_show_test_result' => $formdata->is_show_test_result,
            'status' => 'activated',
        ]);

        $testCategory = TestCategory::whereCuid($formdata->test_category_id)
            ->get()
            ->first();
        $new_test->testCategories()->associate($testCategory->id);
        $new_test->save();

        foreach ($formdata->list_of_subtest as $subtest) {
            $subtest = Subtest::whereCuid($subtest)->get()->first();
            $new_test->subtests()->attach($subtest->id);
        }
        return $new_test;
    }
}
