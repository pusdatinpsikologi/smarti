<?php

namespace App\DTO\Tests;

class CreateTestCategory
{
    /**
     * Create a new class instance.
     * @param array<int,mixed> $testComponents
     */
    public function __construct(public string $categoryName, public array $testComponents)
    {
    }
}
