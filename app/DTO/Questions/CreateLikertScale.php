<?php

namespace App\DTO\Questions;

class CreateLikertScale
{
    /**
     * Create a new class instance.
     */
    public function __construct(public string $questionType, public array $settings, public array $choices)
    {
    }
}
