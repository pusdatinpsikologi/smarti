<?php

namespace App\DTO\MeasuringInstrument;

use App\Enums\QuestionType;

class CreateInstruction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $instructionTitle,
        public string $instructionDescription,
        public QuestionType $questionType,
        public ?string $sampleQuestionDescription = null
    ) {
    }
}
