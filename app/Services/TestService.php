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

    public function getAllTests()
    {
        $test_query = Test::all();
        $list_of_test = collect($test_query)
            ->transform(function ($test) {
                return (object) [
                    'id' => $test->id,
                    'name' => $test->name,
                    'description' => $test->description,
                    'status' => $test->status,
                    'thumbnail' => $test->thumbnail,
                ];
            })
            ->all();

        return $list_of_test;
    }
}
