<?php

namespace App\DTO\Questions;

class CreateMultipleChoice
{
    /**
     * Create a new class instance.
     * @param array<int,mixed> $choices
     */
    public function __construct(
        public string $questionLevel,
        public string $description,
        public string $questionType,
        public string $choiceType,
        public array $choices,
        public string $option_type,
        public ?string $attachment = null
    ) {}
}
