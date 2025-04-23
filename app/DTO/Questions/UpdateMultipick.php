<?php

namespace App\DTO\Questions;

class UpdateMultipick
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $question_id,
        public string $content,
        public ?array $radioOptions,
        public ?array $subquestion,
    ) {}
}
