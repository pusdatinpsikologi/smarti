<?php

namespace App\DTO\Questions;

class CreateMultipick
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $questionType,
        public string $content,
        public ?array $radioOptions,
        public ?array $subquestion,
    ) {}
}
