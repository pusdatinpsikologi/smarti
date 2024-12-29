<?php

namespace App\DTO\Questions;

class UpdateMultipleChoiceReading
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public $questionId,
        public string $questionType,
        public string $questionLevel,
        public string $literature_title,
        public string $literature_content,
        public string $choiceType,
        public string $description,
        public array $choices,
        public ?string $attachment = null
    ) {
    }
}
