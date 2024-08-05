<?php

namespace App\Services\Questions;

class QuestionRequest
{
    public string $id;
    public string $question;
    public string $answer;
    public string $type;
    public string $options;

    public function __construct()
    {
        $this->id = '1';
        $this->question = 'question 1';
        $this->answer = 'answer 1';
        $this->type = 'type 1';
        $this->options = 'options 1';
    }
}
