<?php

namespace App\DTO\Questions;

class UpdateMultipleChoice
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public $questionId,
        public string $questionLevel,
        public string $description,
        public string $questionType,
        public string $choiceType,
        public array $choices,
        public ?string $attachment = null
    ) {
    }
}
