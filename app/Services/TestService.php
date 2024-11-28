<?php

namespace App\Services;

use App\Models\Test;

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
}
