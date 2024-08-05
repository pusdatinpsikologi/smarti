<?php

namespace Tests\Feature;

use App\Services\YourTests\TestRequest;
use App\Services\YourTests\YourTestServices;
use Tests\TestCase;

class YourTestManagementTest extends TestCase
{
    public function test_create_test()
    {
        $yourTestServices = new YourTestServices();
        $testRequest = new TestRequest(
            'gs68ga9qmmkxmzllltu32lv4',
            'Tes Intelegensi (IQ)',
            'Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang mencakup kemampuan verbal, numerik, dan spasial.',
            date('Y-m-d-'),
            date('Y-m-d'),
            'Shift 1',
            'Available'
        );
        $createdTest = $yourTestServices->createTest($testRequest);
        $this->assertNotNull($createdTest[0]->id);
        return $createdTest;
    }
}
