<?php

namespace App\DTO\Questions;

class CreateMostLeast
{
    /**
     * Create a new class instance.
     * @param array<int,mixed> $choices
     */
    public function __construct(public string $questionType, public array $choices)
    {
    }
}
