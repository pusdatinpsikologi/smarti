<?php

namespace App\DTO\Questions;

class CreateEssay
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $questionLevel,
        public string $description,
        public string $questionType,
        public array $choices
    ) {
    }
}
