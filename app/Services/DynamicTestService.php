<?php

namespace App\Services;

use App\Models\ParticipantPurchasedTest;
use App\Models\PurchasedTestUser;
use App\Models\Subtest;
use DateTime;
use Illuminate\Support\Facades\Auth;
use stdClass;

class DynamicTestService
{
    private $myTestServices;
    protected $userServices;

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->myTestServices = new MyTestServices();
        $this->userServices = new UserService();
    }

    public function answerQuestion(
        string $purchasedTestId,
        string $subtestId,
        string $questionId,
        array|string|null $userAnswer,
        bool $is_guest
    ) {
        $purchased_test = null;

        if ($is_guest) {
            $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        } else {
            $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        }

        $subtests = $purchased_test->subtests;

        $subtestKey = array_search($subtestId, array_column($subtests, 'id'));
        if ($subtestKey !== false) {
            $questionKey = array_search($questionId, array_column($subtests[$subtestKey]['questions'], 'id'));

            if ($questionKey !== false) {
                $userAnswer = $userAnswer;

                $subtests[$subtestKey]['questions'][$questionKey]['choices']['userAnswer'] = $userAnswer;
                $subtests[$subtestKey]['questions'][$questionKey]['choices']['answered_at'] = new DateTime('now');
            }
        }

        $purchased_test->subtests = $subtests;
        $purchased_test->updated_at = new DateTime('now');
        $purchased_test->updated_by = $is_guest ? $purchased_test->participant->name : Auth::user()->name;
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

    public function getSubtestByOrder(string $purchasedTestId, int $order, bool $is_guest)
    {
        $purchased_test = null;
        if ($is_guest) {
            $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        } else {
            $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        }

        $subtest = array_find($purchased_test->subtests, function ($item) use ($order) {
            return $item['order'] === $order;
        });

        if ($subtest === null) {
            return null;
        }

        $subtest_with_informed_consent = array_find($purchased_test->subtests, function ($item) {
            return isset($item['informed_question']);
        });

        $informed_consent = null;
        if ($subtest_with_informed_consent !== null) {
            $informed_consent = array_find($subtest_with_informed_consent['options'], function ($item) use ($subtest) {
                return $item['subtest']['id'] === $subtest['id'];
            });
        }

        if (!empty($informed_consent)) {
            return null;
        }
        return $subtest['id'];
    }

    public function getCategoryAndInterpretationNorm($selected_subtest, $allAnswerCount)
    {
        $category = '';
        $interpretation = '';
        if ($selected_subtest->norm !== null) {
            foreach ($selected_subtest->norm->normDetails as $normDetail) {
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
    }

    public function getCategoryAndInterpretationNormPERMA($selected_subtest, $happiness, $loneliness)
    {
        $category = '';
        $category_loneliness = '';
        $interpretation = '';
        $interpretation_loneliness = '';

        if ($selected_subtest->norm !== null) {
            foreach ($selected_subtest->norm->normDetails as $normDetail) {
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
        bool $is_last_subtest,
        bool $is_guest
    ) {

        $purchased_test = null;
        if ($is_guest) {
            $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        } else {
            $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        }

        $subtests = $purchased_test->subtests;
        $subtestKey = array_search($subtestId, array_column($subtests, 'id'));

        $selected_subtest = Subtest::with('norm.normDetails')->whereCuid($subtestId)->first();
        $norm = new stdClass();
        $allAnswerCount = 0;

        if ($selected_subtest->norm !== null) {
            $allAnswerCount = $this->calculateAllAnswerBasedOnNormStandard($subtestKey, $subtests);
            $norm = $this->getCategoryAndInterpretationNorm($selected_subtest, $allAnswerCount);

            if (str_contains($selected_subtest->norm->name, 'PERMA')) {
                $allAnswerCount = $this->calculateAllAnswerBasedOnNormPERMA($subtestKey, $subtests);
                $norm = $this->getCategoryAndInterpretationNormPERMA($selected_subtest, $allAnswerCount->happiness, $allAnswerCount->loneliness);
            }

            $subtests[$subtestKey]['totalScore'] = $allAnswerCount;
            if (str_contains($selected_subtest->norm->name, 'PERMA')) {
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

    public function getDynamicTestResultById(string $id, bool $is_guest)
    {
        $purchased_test_user = null;
        $participant = null;

        if ($is_guest) {
            $purchased_test_user = ParticipantPurchasedTest::with('participant')
                ->where('app_id', $id)
                ->firstOrFail();
            $participant = $purchased_test_user->participant;
        } else {
            $purchased_test_user = PurchasedTestUser::with('user')
                ->where('app_id', $id)
                ->firstOrFail();
            $participant = $purchased_test_user->user;
        }

        $filtered_subtest = array_values(
            array_filter($purchased_test_user->subtests, function ($item) {
                return isset($item['category']);
            })
        );

        $actual_date_object = new DateTime($purchased_test_user->actual_start_date);
        $purchased_test = (object) [
            'id' => $purchased_test_user->app_id,
            'category_name' => $purchased_test_user->purchasedTest->category_name,
            'name' => $purchased_test_user->purchasedTest->name,
            'participant_birthdate' => $participant->birthdate->format('d/m/Y'),
            'actual_date' => $actual_date_object->format('d/m/Y'),
            'participant_age' => $this->userServices->getUserAgeByBirthdate($participant->birthdate),
            'participant_gender' => $participant->gender,
            'participant_education' => $participant->education,
            'duration' => $purchased_test_user->purchasedTest->duration,
            'participant_name' => $participant->name,
            'total_question' => array_sum(
                array_map(function ($subtest) {
                    return $subtest['settings']['number_of_questions'] ?? 0;
                }, $purchased_test_user->subtests)
            ),
            'subtests' => array_map(
                function ($subtest) {
                    $subtest_metadata = (object) [
                        'id' => $subtest['id'],
                        'order' => $subtest['order'],
                        'name' => $subtest['name'],
                        'total_score' => $subtest['totalScore'],
                        'category' => $subtest['category']
                    ];

                    return $subtest_metadata;
                },
                $filtered_subtest,
                array_keys($filtered_subtest)
            ),
        ];

        return $purchased_test;
    }
}
