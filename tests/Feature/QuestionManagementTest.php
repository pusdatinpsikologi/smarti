<?php

namespace Tests\Feature;

use App\Services\QuestionServices;
use Tests\TestCase;
class QuestionManagementTest extends TestCase
{
    public function test_create_questions()
    {
        $questionServices = new QuestionServices();
        $questionRequest = $questionServices->initializeQuestion();

        $createdQuestion = $questionServices->create($questionRequest);

        $this->assertNotNull($createdQuestion['id']);
    }

    public function test_get_questions()
    {
        $questionServices = new QuestionServices();
        $questionRequest = $questionServices->initializeQuestion();

        $createdQuestion = $questionServices->create($questionRequest);

        $questionResponse = $questionServices->getQuestions(
            $createdQuestion['id']
        );

        $this->assertNotNull($questionResponse);
    }
}
