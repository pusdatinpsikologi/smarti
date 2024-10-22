<?php

namespace App\DTO\Tests;

class CreateTestCategory
{
    /**
     * Create a new class instance.
     */
    public function __construct(public string $categoryName, public array $testComponents)
    {
    }
}
