<?php

namespace App\Services\YourTests;

class TestRequest
{
    public string $id;
    public string $name;
    public string $email;

    public function __construct($id, $name, $email)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
    }
}

class TestResponse
{
    public string $id;
    public string $name;
    public string $email;

    public function __construct($id, $name, $email)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
    }
}

class YourTestServices
{
    public array $tests = [];
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }

    public function createTest(): array
    {
        $test1 = new TestRequest('1', 'John Doe', 'john@example.com');
        $test2 = new TestRequest('2', 'Jane Smith', 'jane@example.com');
        $test3 = new TestRequest('3', 'John Doe', 'john@example.com');

        $this->tests = [$test1, $test2, $test3];

        return $this->tests;
    }

    public function getAllTests(): array
    {
        $createdTest = $this->createTest();

        $tests = collect($createdTest)
            ->map(function ($testRequest) {
                return (object) [
                    'id' => $testRequest->id,
                    'name' => $testRequest->name,
                    'email' => $testRequest->email,
                ];
            })
            ->all();

        return $tests;
    }
}
