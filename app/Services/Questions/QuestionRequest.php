<?php

namespace App\Services\Questions;

class QuestionRequest
{
    public string $id;
    public string $question;
    public string $answer;
    public string $type;
    public string $options;

    public function __construct($id, $question, $answer, $type, $options)
    {
        $this->id = $id;
        $this->question = $question;
        $this->answer = $answer;
        $this->type = $type;
        $this->options = $options;
    }
}
