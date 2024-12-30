<?php

namespace App\DTO\Questions;

class UpdateMostLeast
{
    /**
     * Create a new class instance.
     */
    public function __construct(public string $questionId, public array $choices)
    {
    }
}
