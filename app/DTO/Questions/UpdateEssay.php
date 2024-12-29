<?php

namespace App\DTO\Questions;

class UpdateEssay
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public $questionId,
        public string $questionLevel,
        public string $description,
        public string $questionType,
        public array $choices
    ) {
    }
}
