<?php

namespace Tests\Feature;

use App\Services\Subtests\SubtestRequest;
use App\Services\Subtests\SubtestServices;
use Tests\TestCase;

class SubtestManagementTest extends TestCase
{
    public function test_create_subtests()
    {
        $subtestServices = new SubtestServices();

        $subtestRequest = new SubtestRequest();
        $subtestRequest->id = '1';
        $subtestRequest->name = 'name';
        $subtestRequest->measuring_instrument = 'measuring_instrument';
        $subtestRequest->component = 'component';

        $createdSubtest = $subtestServices->createSubtests($subtestRequest);

        $this->assertNotNull($createdSubtest->id);

        $subtestResponse = $subtestServices->getSubtests($createdSubtest->id);

        $this->assertNotNull($subtestResponse);
        $this->assertEquals('name', $subtestResponse->name);
        $this->assertEquals(
            'measuring_instrument',
            $subtestResponse->measuring_instrument
        );
        $this->assertEquals('component', $subtestResponse->component);

        return $createdSubtest;
    }
}
