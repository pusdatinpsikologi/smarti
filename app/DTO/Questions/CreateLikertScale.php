<?php

namespace App\DTO\Questions;

class CreateLikertScale
{
    /**
     * Create a new class instance.
     * @param array<int,mixed> $settings
     * @param array<int,mixed> $choices
     */
    public function __construct(
        public string $questionType,
        public array $settings,
        public array $choices,
        public bool $isUseCategory,
        public string $itemGroup,
        public ?string $description = null,
    ) {}
}
