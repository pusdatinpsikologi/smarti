<?php

namespace App\Services\Questions;

class QuestionResponse
{
    public string $id;
    public string $question;
    public string $answer;
    public string $type;
    public string $options;

    public function __construct()
    {
    }
}
