<?php

namespace App\DTO\Tests;

class CreateFeedback
{
    /**
     * Create a new class instance.
     * @param array<int,mixed> $technical_problems
     */
    public function __construct(
        public int $test_instruction_rating,
        public bool $is_have_technical_problems,
        public array $technical_problems,
        public ?string $addition_technical_problems = null
    ) {
    }
}
