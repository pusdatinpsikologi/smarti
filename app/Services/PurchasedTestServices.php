<?php

namespace App\Services;

use App\Services\MyTests\TestRequest;
use App\Services\MyTests\TestResponse;
use Illuminate\Support\Facades\Auth;

class PurchasedTestServices
{
    private array $test;

    public function __construct()
    {
        $this->test = [];
    }

    public function createTest(TestRequest $testRequest): TestResponse
    {
        $response = new TestResponse(
            $testRequest->id,
            $testRequest->name,
            $testRequest->description,
            $testRequest->start_date,
            $testRequest->end_date,
            $testRequest->shift,
            $testRequest->status,
            $testRequest->is_use_camera,
            $testRequest->is_back_to_previous_question,
            $testRequest->subtests,
            $testRequest->price
        );

        $this->test[] = $response;

        return $response;
    }

    public function getTest(string $id)
    {
        $singlePurchasedTest = collect($this->test)->first(function (
            $test
        ) use ($id) {
            return $test->id === $id;
        });

        return $singlePurchasedTest;
    }

    public function initializeTestRequest()
    {
        $userId = Auth::user()->id;
        $testRequest = new TestRequest(
            'gs68ga9qmmkxmzllltu32lv4',
            $userId,
            'Tes Intelegensi (IQ)',
            'Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang mencakup kemampuan verbal, numerik, dan spasial.',
            now(),
            now(),
            'Shift 1',
            'Available',
            'false',
            'false',
            [],
            100000,
            'paid'
        );
        return $testRequest;
    }
}
