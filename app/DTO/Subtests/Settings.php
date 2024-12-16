<?php

namespace App\DTO\Subtests;

class Settings
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public bool $is_random_answers,
        public bool $is_back_to_previous_question,
        public bool $is_random_questions,
        public bool $is_have_time_limit,
        public int $number_of_questions,
        public int $number_of_points,
        public int $score_maximum,
        public int $duration,
        public int $number_of_easy_questions,
        public int $number_of_medium_questions,
        public int $number_of_hard_questions
    ) {
    }
}
