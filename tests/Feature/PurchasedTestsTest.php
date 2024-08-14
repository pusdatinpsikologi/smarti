<?php

namespace Tests\Feature;

use App\Services\PurchasedTestServices;
use Tests\TestCase;

class PurchasedTestsTest extends TestCase
{
    public function test_test_template_can_be_created()
    {
        $purchasedTestServices = new PurchasedTestServices();
        $testRequest = $purchasedTestServices->initializeTestRequest();

        $createdTest = $purchasedTestServices->createTest($testRequest);
        $this->assertNotNull($createdTest->id);
    }

    public function test_test_can_be_displayed()
    {
        $purchasedTestServices = new PurchasedTestServices();
        $testRequest = $purchasedTestServices->initializeTestRequest();

        $createdTest = $purchasedTestServices->createTest($testRequest);
        $this->assertNotNull($createdTest->id);

        $singlePurchasedTest = $purchasedTestServices->getTest(
            $createdTest->id
        );
        $this->assertNotNull($singlePurchasedTest);
    }
}
