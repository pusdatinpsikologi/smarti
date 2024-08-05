<?php

namespace Tests\Feature;

use App\Services\YourTests\TestRequest;
use App\Services\YourTests\YourTestServices;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class YourTestManagementTest extends TestCase
{
    public function test_create_test()
    {
        $yourTestServices = new YourTestServices();
        $testRequest = new TestRequest('1', 'John Doe', 'john@example.com');
        $createdTest = $yourTestServices->createTest($testRequest);
        $this->assertNotNull($createdTest[0]->id);
        return $createdTest;
    }
}
