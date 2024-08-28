<?php

namespace App\Services;

use App\DTO\Tests\CreatePurchasedTest;
use App\Enums\TestStatus;

class MyTestForGuestService
{
    protected $subtestServices;
    protected $dateService;

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->subtestServices = new SubtestServices();
        $this->dateService = new DateService();
    }

    public function getTestById(string $id)
    {
        $formattedDate = $this->dateService->getFormattedDate();

        $created_test = new CreatePurchasedTest(
            'gs68ga9qmmkxmzllltu32lv4',
            '1',
            '/images/test-thumbnail-test_intelegensi_(IQ).jpg',
            'Tes Intelegensi (IQ)',
            'Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang mencakup kemampuan verbal, numerik, dan spasial.',
            $formattedDate,
            $formattedDate,
            $this->dateService->getFormattedTime(),
            $this->dateService->getFormattedTime(),
            'Shift 1',
            TestStatus::AVAILABLE,
            'false',
            'false',
            [],
            100000,
            'paid'
        );

        $test = collect([$created_test])
            ->filter(function ($tests) use ($id) {
                return $tests->id === $id;
            })
            ->map(function ($testRequest) {
                return (object) [
                    'id' => $testRequest->id,
                    'user_id' => $testRequest->user_id,
                    'thumbnail' => $testRequest->thumbnail,
                    'name' => $testRequest->name,
                    'description' => $testRequest->description,
                    'start_date' => $testRequest->start_date,
                    'end_date' => $testRequest->end_date,
                    'start_time' => $testRequest->start_time,
                    'end_time' => $testRequest->end_time,
                    'status' => $testRequest->status,
                    'shift' => $testRequest->shift,
                    'settings' => (object) [
                        'number_of_questions' => 10,
                        'is_have_time_limit' => false,
                    ],
                    'subtests' => $this->subtestServices->getAllIntelligenceSubtests(),
                    'price' => $testRequest->price,
                    'price_status' => $testRequest->price_status,
                    'is_favorite' => $testRequest->is_favorite,
                ];
            })
            ->first();

        return $test;
    }

    public function getAllSubtestbyTestId(string $testId)
    {
        $selectedTest = $this->getTestById($testId);
        $subtests = collect($selectedTest->subtests);

        return $subtests->all();
    }

    public function getSubtestByOrder(string $testId, int $order)
    {
        $selectedTest = $this->getTestById($testId);
        $subtests = collect($selectedTest->subtests)->first(function (
            $subtest
        ) use ($order) {
            return $subtest->order === $order;
        });

        return $subtests;
    }

    public function getSubtestById(string $testId, string $subtestId)
    {
        $selectedTest = $this->getTestById($testId);
        $subtests = collect($selectedTest->subtests)->first(function (
            $subtest
        ) use ($subtestId) {
            return $subtest->id === $subtestId;
        });

        return $subtests;
    }

    public function getFullName(string $name): string
    {
        return '';
    }
}
