<?php

namespace App\DTO\MeasuringInstrument;

class UpdateMeasuringInstrument
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $measuringInstrumentId,
        public string $questionType,
        public string $name,
        public ?string $questionCategoryId = null,
        public array $questionsId
    ) {}
}
