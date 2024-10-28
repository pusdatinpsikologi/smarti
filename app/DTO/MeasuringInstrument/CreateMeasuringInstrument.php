<?php

namespace App\DTO\MeasuringInstrument;

class CreateMeasuringInstrument
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $questionType,
        public string $name,
        public string $questionCategoryId,
        public array $questionsId
    ) {
    }
}
