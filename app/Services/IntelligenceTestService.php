<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;

class IntelligenceTestService
{
    protected $myTestServices;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->myTestServices = new MyTestServices();
    }

    public function getKeyAnswer(string $testId, string $subtestId)
    {
        $subtest = $this->myTestServices->getSubtestById($testId, $subtestId);
        $keyAnswer = collect($subtest->questions)->flatMap(function (
            $question
        ) {
            return collect($question->detail)->map(function ($item) {
                return (object) [
                    'id' => $item->id,
                    'order' => $item->order,
                    'description' => $item->description,
                    'answer' => $item->answer,
                ];
            });
        });

        return $keyAnswer;
    }

    public function calculateSubtestScore(string $testId, string $subtestId)
    {
        $userAnswer = Session::get('answer');
        $keyAnswer = $this->getKeyAnswer($testId, $subtestId);

        $keyAnswerCollection = collect($keyAnswer)->keyBy('id');
        $userAnswerCollection = collect($userAnswer);

        $correctAnswersCount = $userAnswerCollection
            ->filter(function ($item) use ($keyAnswerCollection) {
                return isset($keyAnswerCollection[$item->questionId]) &&
                    $keyAnswerCollection[$item->questionId]->answer ===
                        $item->answer;
            })
            ->count();

        // this is the formula for calculating the score based on norms.
        $userService = new UserService();
        $userAge = $userService->getUserAge();

        $norm = new Norms();
        $readingComprehensionNorms = $norm->getAllReadingComprehensionNorms();

        $rawScore = $readingComprehensionNorms
            ->where('age', $userAge)
            ->where('raw', $correctAnswersCount)
            ->pluck('scores')
            ->first();

        $score = ceil((float) $rawScore);

        return $score;
    }

    public function calculateAllSubtestScore()
    {
        $subtestScoreRaw = Session::get('subtestScore');
        $subtestScoreCollection = collect($subtestScoreRaw)->map(function (
            $subtest
        ) {
            return (object) [
                'score' => $subtest->score,
            ];
        });

        $sumSubtestScore = $subtestScoreCollection->sum('score');
        $result = $sumSubtestScore / 6;

        return $result;
    }
}
