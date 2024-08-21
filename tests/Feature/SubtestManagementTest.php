<?php

namespace Tests\Feature;

use App\Services\SubtestServices;
use Tests\TestCase;

class SubtestManagementTest extends TestCase
{
    public function test_create_subtest()
    {
        $subtestServices = new SubtestServices();
        $subtestRequest = $subtestServices->initializeSubtest();

        $createdSubtest = $subtestServices->create($subtestRequest);

        $this->assertNotNull($createdSubtest['id']);
    }

    public function test_get_subtests()
    {
        $subtestServices = new SubtestServices();
        $subtestRequest = $subtestServices->initializeSubtest();

        $createdSubtest = $subtestServices->create($subtestRequest);

        $subtestResponse = $subtestServices->getSubtests($createdSubtest['id']);

        $this->assertNotNull($subtestResponse);
    }
}
