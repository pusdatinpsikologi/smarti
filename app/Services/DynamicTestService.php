<?php

namespace App\Services;

use App\Models\PurchasedTestUser;
use App\Models\Subtest;
use DateTime;
use Illuminate\Support\Facades\Auth;

class DynamicTestService
{
    private $myTestServices;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->myTestServices = new MyTestServices();
    }

    public function answerLikertScale(
        string $purchasedTestId,
        string $subtestId,
        string $questionId,
        ?string $likert_scale = null,
    ) {
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();

        $subtests = $purchased_test->subtests;

        $subtestKey = array_search($subtestId, array_column($subtests, 'id'));
        if ($subtestKey !== false) {
            $questionKey = array_search($questionId, array_column($subtests[$subtestKey]['questions'], 'id'));

            if ($questionKey !== false) {
                $userAnswer = $likert_scale;

                $subtests[$subtestKey]['questions'][$questionKey]['choices']['userAnswer'] = $userAnswer;
                $subtests[$subtestKey]['questions'][$questionKey]['choices']['answered_at'] = new DateTime('now');
            }
        }

        $purchased_test->subtests = $subtests;
        $purchased_test->updated_at = new DateTime('now');
        $purchased_test->updated_by = Auth::user()->name;
        $purchased_test->save();

        $purchased_test = array_map(
            function ($subtest, $index) {
                return $this->myTestServices->getSubtestObject($subtest, $index);
            },
            $purchased_test->subtests,
            array_keys($purchased_test->subtests)
        );


        return $purchased_test;
    }

    public function calculateAllAnswerBasedOnNorm(
        string $purchasedTestId,
        string $subtestId,
    ) {
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $subtests = $purchased_test->subtests;
        $subtestKey = array_search($subtestId, array_column($subtests, 'id'));

        $norm_in_subtest = Subtest::with('norm')->whereCuid($subtestId)->first();
        dd($norm_in_subtest->norm);



        $allAnswerCount = 0;

        if ($subtestKey !== false) {
            foreach ($subtests[$subtestKey]['questions'] as $question) {
                if (isset($question['choices']['userAnswer'])) {
                    $user_answer = (int)$question['choices']['userAnswer'];
                    $allAnswerCount += $user_answer;
                }
            }
        }

        dd($allAnswerCount);
    }
}
