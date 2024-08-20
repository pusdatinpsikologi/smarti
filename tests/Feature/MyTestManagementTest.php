<?php

namespace Tests\Feature;

use App\Services\MyTests\MyTestServices;
use App\Services\MyTests\TestRequest;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class MyTestManagementTest extends TestCase
{
    public function test_create_test()
    {
        $user_id = Auth::user()->id;
        $myTestServices = new MyTestServices();
        $testRequest = new TestRequest(
            'gs68ga9qmmkxmzllltu32lv4',
            $user_id,
            'Tes Intelegensi (IQ)',
            'Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang mencakup kemampuan verbal, numerik, dan spasial.',
            date('Y-m-d-'),
            date('Y-m-d'),
            'Shift 1',
            'Available',
            'false',
            'false',
            [],
            100000,
            'paid'
        );
        $createdTest = $myTestServices->createTest($testRequest);
        $this->assertNotNull($createdTest[0]->id);
        return $createdTest;
    }
}
