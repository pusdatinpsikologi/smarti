<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Questions\QuestionRequest;
use App\Services\Questions\QuestionResponse;
use App\Services\Questions\QuestionServices;
use Tests\TestCase;
class QuestionManagementTest extends TestCase
{
    public function test_create_questions(): QuestionResponse
    {
        $questionServices = new QuestionServices();

        $questionRequest = new QuestionRequest();
        $questionRequest->id = User::factory()->create()->id;
        $questionRequest->question = 'question';
        $questionRequest->answer = 'answer';
        $questionRequest->type = 'type';
        $questionRequest->options = 'options';

        $createdQuestion = $questionServices->createQuestions($questionRequest);

        $this->assertNotNull($createdQuestion->id);

        $questionResponse = $questionServices->getQuestions(
            $createdQuestion->id
        );

        $this->assertNotNull($questionResponse);
        $this->assertEquals('question', $questionResponse->question);
        $this->assertEquals('answer', $questionResponse->answer);
        $this->assertEquals('type', $questionResponse->type);
        $this->assertEquals('options', $questionResponse->options);

        return $createdQuestion;
    }
}
