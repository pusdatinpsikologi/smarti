<?php

namespace App\Services;

use App\Models\PurchasedTestUser;
use App\Models\Subtest;
use DateTime;
use Illuminate\Support\Facades\Auth;
use stdClass;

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

    public function getCategoryAndInterpretationNorm($norm_in_subtest, $allAnswerCount)
    {
        $category = '';
        $interpretation = '';
        foreach ($norm_in_subtest->norm->normDetails as $normDetail) {
            if ($normDetail->minimum_score <= $allAnswerCount && $normDetail->maximum_score >= $allAnswerCount) {
                $category = $normDetail->category;
                $interpretation = $normDetail->interpretation;
                break;
            }
        }

        return (object)[
            'category' => $category,
            'interpretation' => $interpretation,
        ];
    }

    public function getCategoryAndInterpretationNormPERMA($norm_in_subtest, $happiness, $loneliness)
    {
        $category = '';
        $category_loneliness = '';
        $interpretation = '';
        $interpretation_loneliness = '';

        foreach ($norm_in_subtest->norm->normDetails as $normDetail) {
            if (str_contains($normDetail->interpretation, 'Lon')) {
                if ($normDetail->minimum_score <= $loneliness && $normDetail->maximum_score >= $loneliness) {
                    $category_loneliness = $normDetail->category;
                    $interpretation_loneliness = $normDetail->interpretation;
                }
            } else {
                if ($normDetail->minimum_score <= $happiness && $normDetail->maximum_score >= $happiness) {
                    $category = $normDetail->category;
                    $interpretation = $normDetail->interpretation;
                }
            }
        }

        return (object)[
            'category_happiness' => $category,
            'interpretation_happiness' => $interpretation,
            'category_loneliness' => $category_loneliness,
            'interpretation_loneliness' => $interpretation_loneliness,
        ];
    }

    public function calculateAllAnswerBasedOnNormStandard($subtestKey, $subtests)
    {
        $allAnswerCount = 0;

        if ($subtestKey !== false) {
            foreach ($subtests[$subtestKey]['questions'] as $question) {
                if (isset($question['choices']['userAnswer'])) {
                    $user_answer = (int)$question['choices']['userAnswer'];
                    $allAnswerCount += $user_answer;
                }
            }
        }
        return $allAnswerCount;
    }

    public function calculateAllAnswerBasedOnNormPERMA($subtestKey, $subtests)
    {
        $allAnswerCount = 0;
        $allAnswerNegativeAndLolinessCount = 0;

        if ($subtestKey !== false) {
            foreach ($subtests[$subtestKey]['questions'] as $question) {
                if (isset($question['choices']['userAnswer'])) {
                    $item_code = $question['choices']['items'][0]['item_code'];
                    $code = '';
                    $user_answer = (int)$question['choices']['userAnswer'];

                    if (preg_match('/_([A-Z]+)\d+$/', $item_code, $matches)) {
                        $code = $matches[1];
                    }

                    if (str_contains($code, 'LON') || str_contains($code, 'N')) {
                        $allAnswerNegativeAndLolinessCount += $user_answer;
                    } else {
                        $allAnswerCount += $user_answer;
                    }
                }
            }
        }

        return (object)[
            'happiness' => $allAnswerCount,
            'loneliness' => $allAnswerNegativeAndLolinessCount,
        ];
    }

    public function calculateAllAnswerBasedOnNorm(
        string $purchasedTestId,
        string $subtestId,
        bool $is_last_subtest
    ) {
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $subtests = $purchased_test->subtests;
        $subtestKey = array_search($subtestId, array_column($subtests, 'id'));

        $norm_in_subtest = Subtest::with('norm.normDetails')->whereCuid($subtestId)->first();
        $norm = new stdClass();
        $allAnswerCount = 0;

        $allAnswerCount = $this->calculateAllAnswerBasedOnNormStandard($subtestKey, $subtests);
        $norm = $this->getCategoryAndInterpretationNorm($norm_in_subtest, $allAnswerCount);

        if (str_contains($norm_in_subtest->norm->name, 'PERMA')) {
            $allAnswerCount = $this->calculateAllAnswerBasedOnNormPERMA($subtestKey, $subtests);
            $norm = $this->getCategoryAndInterpretationNormPERMA($norm_in_subtest, $allAnswerCount->happiness, $allAnswerCount->loneliness);
        }

        $subtests[$subtestKey]['totalScore'] = $allAnswerCount;
        if (str_contains($norm_in_subtest->norm->name, 'PERMA')) {
            $subtests[$subtestKey]['category'] = (object) [
                'happiness' => $norm->category_happiness,
                'loneliness' => $norm->category_loneliness,
            ];
            $subtests[$subtestKey]['interpretation'] = (object) [
                'happiness' => $norm->interpretation_happiness,
                'loneliness' => $norm->interpretation_loneliness,
            ];
        } else {
            $subtests[$subtestKey]['category'] = $norm->category;
            $subtests[$subtestKey]['interpretation'] = $norm->interpretation;
        }
        $subtests[$subtestKey]['isComplete'] = true;

        $purchased_test->subtests = array_values($subtests);
        $purchased_test->updated_at = new DateTime('now');

        if ($is_last_subtest) {
            $purchased_test->status = 'done';
            $purchased_test->actual_end_date = new DateTime('now');
        }
        $purchased_test->save();

        return $purchased_test;
    }
}
