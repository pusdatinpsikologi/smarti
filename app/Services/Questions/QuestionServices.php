<?php

namespace App\Services\Questions;

class QuestionServices
{
    private array $questions;

    public function __construct()
    {
    }

    public function createQuestions(
        QuestionRequest $questionRequest
    ): QuestionResponse {
        $item = new QuestionResponse();
        $item->id = '1';
        $item->question = $questionRequest->question;
        $item->answer = $questionRequest->answer;
        $item->options = $questionRequest->options;
        $item->type = $questionRequest->type;

        $this->questions[] = $item;

        return $item;
    }

    public function getQuestions(string $id): QuestionResponse
    {
        $question = collect($this->questions)->first(function ($item) use (
            $id
        ) {
            return $item->id == $id;
        });

        return $question;
    }
}
