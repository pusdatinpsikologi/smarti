<?php

namespace App\DTO\Subtests;

class Settings
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public int $number_of_questions,
        public bool $is_have_time_limit
    ) {
    }
}
