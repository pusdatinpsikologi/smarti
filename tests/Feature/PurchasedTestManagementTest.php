<?php

namespace Tests\Feature;

use App\Services\PurchasedTestServices;
use Tests\TestCase;

class PurchasedTestManagementTest extends TestCase
{
    public function test_test_template_can_be_created()
    {
        $purchasedTestServices = new PurchasedTestServices();
        $testRequest = $purchasedTestServices->initializePurchasedTest();

        $createdTest = $purchasedTestServices->create($testRequest);
        $this->assertNotNull($createdTest['id']);
    }

    public function test_test_can_be_displayed()
    {
        $purchasedTestServices = new PurchasedTestServices();
        $testRequest = $purchasedTestServices->initializePurchasedTest();

        $createdTest = $purchasedTestServices->create($testRequest);
        $this->assertNotNull($createdTest['id']);

        $singlePurchasedTest = $purchasedTestServices->getAll(
            $createdTest['id']
        );
        $this->assertNotNull($singlePurchasedTest);
    }
}
