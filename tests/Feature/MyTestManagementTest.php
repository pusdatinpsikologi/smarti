<?php

namespace Tests\Feature;

use App\Services\MyTests\MyTestServices;
use App\Services\MyTests\TestRequest as MyTestsTestRequest;
use Tests\TestCase;

class MyTestManagementTest extends TestCase
{
    public function test_create_test()
    {
        $myTestServices = new MyTestServices();
        $testRequest = new MyTestsTestRequest(
            'gs68ga9qmmkxmzllltu32lv4',
            'Tes Intelegensi (IQ)',
            'Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang mencakup kemampuan verbal, numerik, dan spasial.',
            date('Y-m-d-'),
            date('Y-m-d'),
            'Shift 1',
            'Available',
            'false',
            'false',
            []
        );
        $createdTest = $myTestServices->createTest($testRequest);
        $this->assertNotNull($createdTest[0]->id);
        return $createdTest;
    }
}
