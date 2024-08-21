<?php

namespace App\DTO\Questions;

class CreateQuestion
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $id,
        public string $question,
        public string $answer,
        public string $type
    ) {
    }
}
