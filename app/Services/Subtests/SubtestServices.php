<?php

namespace App\Services\Subtests;

class SubtestServices
{
    private array $subtests;

    public function __construct()
    {
    }

    public function createSubtests(
        SubtestRequest $subtestRequest
    ): SubtestResponse {
        $item = new SubtestResponse();
        $item->id = '1';
        $item->name = $subtestRequest->name;
        $item->measuring_instrument = $subtestRequest->measuring_instrument;
        $item->component = $subtestRequest->component;

        $this->subtests[] = $item;
        return $item;
    }

    public function getSubtests(string $id): SubtestResponse
    {
        $subtest = collect($this->subtests)->first(function ($item) use ($id) {
            return $item->id == $id;
        });

        return $subtest;
    }
}
