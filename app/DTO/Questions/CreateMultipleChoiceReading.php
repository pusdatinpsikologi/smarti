<?php

namespace App\DTO\Questions;

class CreateMultipleChoiceReading
{
    /**
     * Create a new class instance.
     *
     * @param string $literature_title
     * @param string $literature_content
     * @param array $questions
     */
    public function __construct(
        public string $questionType,
        public string $literature_title,
        public string $literature_content,
        public array $questions
    ) {
    }
}
