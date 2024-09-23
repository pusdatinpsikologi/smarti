<?php

namespace App\Services;

use App\DTO\Tests\CreatePurchasedTest;
use App\Enums\TestStatus;

class PurchasedTestServices
{
    public function initializePurchasedTest()
    {
        $purchased_test = new CreatePurchasedTest(
            'tx025cdibmxqq8tdt0to9ssh',
            '1',
            '/images/test-thumbnail-test_intelegensi_(IQ).jpg',
            'Test Intelegensi (IQ)',
            'Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang mencakup kemampuan verbal, numerik, dan spasial.',
            now(),
            now(),
            now(),
            now(),
            'Shift 1',
            TestStatus::AVAILABLE,
            'false',
            'false',
            [],
            100000,
            'paid'
        );

        return $purchased_test;
    }

    public function create(CreatePurchasedTest $createPurchasedTest)
    {
        $purchase_test = collect([
            'id' => $createPurchasedTest->id,
            'user_id' => $createPurchasedTest->user_id,
            'name' => $createPurchasedTest->name,
            'description' => $createPurchasedTest->description,
            'start_date' => $createPurchasedTest->start_date,
            'end_date' => $createPurchasedTest->end_date,
            'shift' => $createPurchasedTest->shift,
            'status' => $createPurchasedTest->status,
            'is_use_camera' => $createPurchasedTest->is_use_camera,
            'is_back_to_previous_question' =>
                $createPurchasedTest->is_back_to_previous_question,
            'subtests' => $createPurchasedTest->subtests,
            'price' => $createPurchasedTest->price,
            'price_status' => $createPurchasedTest->price_status,
        ]);

        return $purchase_test;
    }

    public function getAll(string $id)
    {
        $listOfPurchasedTest = collect([$this->initializePurchasedTest()]);
        $purchased_test = $listOfPurchasedTest->filter(function ($item) use (
            $id
        ) {
            return $item->id === $id;
        });

        return $purchased_test;
    }
}
