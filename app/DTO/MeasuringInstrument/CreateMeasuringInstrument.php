<?php

namespace App\DTO\MeasuringInstrument;

class CreateMeasuringInstrument
{
    /**
     * Create a new class instance.
     * @param array<int,mixed> $questionsId
     */
    public function __construct(
        public string $questionType,
        public string $name,
        public ?string $questionCategoryId = null,
        public array $questionsId
    ) {}
}
