<?php

namespace App\DTO\Questions;

class CreateMostLeast
{
    /**
     * Create a new class instance.
     * @param array<int,mixed> $choices
     */
    public function __construct(
        public string $questionType,
        public array $choices,
        public array $settings,
        public bool $isUseCategory,
        public string $itemGroup,
        public string $categoryType,
        public ?string $description = null
    ) {}
}
