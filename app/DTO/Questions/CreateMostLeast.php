<?php

namespace App\DTO\Questions;

class CreateMostLeast
{
    /**
     * Create a new class instance.
     */
    public function __construct(public string $questionType, public array $choices)
    {
    }
}
