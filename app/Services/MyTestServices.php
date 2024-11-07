<?php

namespace App\Services;

use App\Models\IntelligenceTest\IntelligenceCategory;
use App\Models\IntelligenceTestResult;
use App\Models\PurchasedTestUser;
use App\Services\DateService;
use DateTime;
use Illuminate\Support\Facades\Auth;

class MyTestServices
{
    public array $tests;
    protected $subtestServices;
    protected $dateService;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->dateService = new DateService();
    }

    public function getSubtestObject($subtest)
    {
        return (object) [
            'id' => $subtest['id'],
            'order' => $subtest['order'],
            'name' => $subtest['title'],
            'isComplete' => $subtest['isComplete'],
            'totalScore' => $subtest['totalScore'],
            'measuring_instrument' => $subtest['measuring_instrument'],
            'settings' => (object) [
                'number_of_questions' => $subtest['settings']['number_of_questions'],
                'is_have_time_limit' => $subtest['settings']['is_have_time_limit'],
                'is_back_to_previous_question' => $subtest['settings']['is_back_to_previous_question'],
                'is_random_questions' => $subtest['settings']['is_random_questions'],
                'is_random_answers' => $subtest['settings']['is_random_answers'],
                'number_of_easy_questions' => $subtest['settings']['number_of_easy_questions'],
                'number_of_medium_questions' => $subtest['settings']['number_of_medium_questions'],
                'number_of_hard_questions' => $subtest['settings']['number_of_hard_questions'],
                'number_of_points' => $subtest['settings']['number_of_points'],
                'duration' => $subtest['settings']['duration'],
                'score_maximum' => $subtest['settings']['score_maximum'],
            ],
            'questions' => array_map(
                function ($question) {
                    return (object) [
                        'id' => $question['id'],
                        'order' => $question['order'],
                        'level' => $question['level'],
                        'attachment' => $question['attachment'],
                        'description' => $question['description'],
                        'literature_code' => $question['literature_code'],
                        'literature_title' => $question['literature_title'],
                        'literature_content' => $question['literature_content'],
                        'instruction_title' => $question['instruction_title'],
                        'instruction_attachment' => $question['instruction_attachment'],
                        'instruction_description' => $question['instruction_description'],
                        'sample_question_attachment' => $question['sample_question_attachment'],
                        'sample_question_description' => $question['sample_question_description'],
                        'choices' => json_decode(json_encode($question['choices']), false),
                    ];
                },
                $subtest['questions'],
                array_keys($subtest['questions'])
            ),
        ];
    }

    public function getMyTest($testStatus = null, $query_params = null)
    {
        $purchased_test_query = PurchasedTestUser::with('purchasedTest')
            ->whereHas('purchasedTest', function ($query) use ($query_params) {
                if ($query_params) {
                    $query->where('name', $query_params);
                }
            })
            ->where('user_id', Auth::user()->id)
            ->where('status', $testStatus)
            ->paginate(20);

        $my_test = collect($purchased_test_query->items())
            ->transform(
                fn($purchased_test) => (object) [
                    'id' => $purchased_test->app_id,
                    'name' => $purchased_test->purchasedTest->name,
                    'code' => $purchased_test->purchasedTest->code,
                    'thumbnail' => $purchased_test->purchasedTest->thumbnail,
                    'description' => $purchased_test->purchasedTest->description,
                    'start_time' => $purchased_test->start_date,
                    'end_time' => $purchased_test->end_date,
                    'shift' => $purchased_test->purchasedTest->shift,
                    'duration' => $purchased_test->purchasedTest->duration,
                    'subtests' => array_map(function ($subtest) {
                        return (object) [
                            'id' => $subtest['id'],
                            'title' => $subtest['title'],
                            'questions' => array_map(function ($question) {
                                return (object) [
                                    'id' => $question['id'],
                                    'level' => $question['level'],
                                    'attachment' => $question['attachment'],
                                    'description' => $question['description'],
                                    'literature_code' => $question['literature_code'],
                                    'literature_title' => $question['literature_title'],
                                    'literature_content' => $question['literature_content'],
                                    'instruction_title' => $question['instruction_title'],
                                    'instruction_attachment' => $question['instruction_attachment'],
                                    'instruction_description' => $question['instruction_description'],
                                    'measuring_instrument_code' => $question['measuring_instrument_code'],
                                    'measuring_instrument_name' => $question['measuring_instrument_name'],
                                    'sample_question_attachment' => $question['sample_question_attachment'],
                                    'sample_question_description' => $question['sample_question_description'],
                                ];
                            }, $subtest['questions']),
                        ];
                    }, $purchased_test->subtests),
                ]
            )
            ->all();

        $list_of_test = (object) [
            'tests' => $my_test,
            'item_per_page' => $purchased_test_query->perPage(),
            'current_page' => $purchased_test_query->currentPage(),
            'last_page' => $purchased_test_query->lastPage(),
            'total_tests' => $purchased_test_query->total(),
            'previous_page_url' => $purchased_test_query->previousPageUrl(),
            'next_page_url' => $purchased_test_query->nextPageUrl(),
        ];

        return $list_of_test;
    }

    public function getTestById(string $id)
    {
        $purchased_test_user = PurchasedTestUser::with('purchasedTest')->where('app_id', $id)->first();

        $purchased_test = (object) [
            'id' => $purchased_test_user->app_id,
            'name' => $purchased_test_user->purchasedTest->name,
            'code' => $purchased_test_user->purchasedTest->code,
            'thumbnail' => $purchased_test_user->purchasedTest->thumbnail,
            'description' => $purchased_test_user->purchasedTest->description,
            'start_time' => $purchased_test_user->start_date,
            'end_time' => $purchased_test_user->end_date,
            'shift' => $purchased_test_user->purchasedTest->shift,
            'is_use_camera' => $purchased_test_user->purchasedTest->is_use_camera,
            'is_use_automatic_assessment' => $purchased_test_user->purchasedTest->is_use_automatic_assessment,
            'is_show_test_result' => $purchased_test_user->purchasedTest->is_show_test_result,
            'total_question' => array_sum(
                array_map(function ($subtest) {
                    return $subtest['settings']['number_of_questions'] ?? 0;
                }, $purchased_test_user->subtests)
            ),
            'duration' => $purchased_test_user->purchasedTest->duration,
            'subtests' => array_map(
                function ($subtest, $index) {
                    return $this->getSubtestObject($subtest, $index);
                },
                $purchased_test_user->subtests,
                array_keys($purchased_test_user->subtests)
            ),
            'total_score' => $purchased_test_user->testIntelligenceResults->total_score ?? '',
            'interpretation' => $purchased_test_user->testIntelligenceResults->interpretation ?? '',
        ];

        return $purchased_test;
    }

    public function getUserAge()
    {
        $userService = new UserService();
        $userAge = $userService->getUserAge();
        return $userAge;
    }

    public function getReadingComprehensionScore(int $correctAnswersCount)
    {
        $userAge = $this->getUserAge();
        $norm = new Norms();
        $readingComprehensionNorms = $norm->getAllReadingComprehensionNorms();

        $rawScore = $readingComprehensionNorms
            ->where('age', $userAge)
            ->where('raw', $correctAnswersCount)
            ->pluck('scores')
            ->first();

        $score = ceil((float) $rawScore);

        dd($score);

        return $score;
    }

    public function getWorkingMemoryScore(int $correctAnswersCount)
    {
        $userAge = $this->getUserAge();
        $norm = new Norms();
        $workingMemoryNorms = $norm->getAllWorkngMemoryNorms();

        $rawScore = $workingMemoryNorms
            ->where('age', $userAge)
            ->where('raw', $correctAnswersCount)
            ->pluck('scores')
            ->first();

        $score = ceil((float) $rawScore);

        return $score;
    }

    public function getQuantitativeScore(int $correctAnswersCount)
    {
        $userAge = $this->getUserAge();
        $norm = new Norms();
        $workingMemoryNorms = $norm->getAllQuantitativeNorms();

        $rawScore = $workingMemoryNorms
            ->where('age', $userAge)
            ->where('raw', $correctAnswersCount)
            ->pluck('scores')
            ->first();

        $score = ceil((float) $rawScore);

        return $score;
    }

    public function getInductionScore(int $correctAnswersCount)
    {
        $userAge = $this->getUserAge();
        $norm = new Norms();
        $inductionNorms = $norm->getAllInductionNorms();

        $rawScore = $inductionNorms
            ->where('age', $userAge)
            ->where('raw', $correctAnswersCount)
            ->pluck('scores')
            ->first();

        $score = ceil((float) $rawScore);

        return $score;
    }

    public function getVisualizationScore(int $correctAnswersCount): int
    {
        $userAge = $this->getUserAge();
        $norm = new Norms();
        $inductionNorms = $norm->getAllVisualizationNorms();

        $rawScore = $inductionNorms
            ->where('age', $userAge)
            ->where('raw', $correctAnswersCount)
            ->pluck('scores')
            ->first();

        $score = ceil((float) $rawScore);

        return $score;
    }

    public function getPerceptualSpeedScore(int $correctAnswersCount): int
    {
        $userAge = $this->getUserAge();
        $norm = new Norms();
        $inductionNorms = $norm->getAllPerceptualSpeedNorms();

        $rawScore = $inductionNorms
            ->where('age', $userAge)
            ->where('raw', $correctAnswersCount)
            ->pluck('scores')
            ->first();

        $score = ceil((float) $rawScore);

        return $score;
    }

    public function answerTheQuestion(
        string $purchasedTestId,
        string $subtestId,
        string $questionId,
        array|string $userAnswer
    ) {
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();

        $subtests = $purchased_test->subtests;

        $subtestKey = array_search($subtestId, array_column($subtests, 'id'));
        if ($subtestKey !== false) {
            $questionKey = array_search($questionId, array_column($subtests[$subtestKey]['questions'], 'id'));
            if ($questionKey !== false) {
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
                return $this->getSubtestObject($subtest, $index);
            },
            $purchased_test->subtests,
            array_keys($purchased_test->subtests)
        );

        return $purchased_test;
    }

    public function calculateSubtestScore(string $purchasedTestId, string $subtestId)
    {
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $subtests = $purchased_test->subtests;

        $subtestKey = array_search($subtestId, array_column($subtests, 'id'));

        $score = 0;
        $correctAnswersCount = 0;

        if ($subtestKey !== false) {
            foreach ($subtests[$subtestKey]['questions'] as $question) {
                if (isset($question['choices']['answer'], $question['choices']['userAnswer'])) {
                    // jawaban user bisa single atau multiple

                    // ini multiple
                    if (is_array($question['choices']['userAnswer'])) {
                        $userAnswer = array_map('strtolower', $question['choices']['userAnswer']);

                        if (is_array($question['choices']['answer'])) {
                            $all_answer_is_same = empty(array_diff($question['choices']['answer'], $userAnswer));

                            if ($all_answer_is_same) {
                                $correctAnswersCount++;
                            }
                        }

                        if (!is_array($question['choices']['answer'])) {
                            if (in_array(strtolower($question['choices']['answer']), $userAnswer)) {
                                $correctAnswersCount++;
                            }
                        }
                    }

                    // ini single
                    if (is_string($question['choices']['userAnswer'])) {
                        $userAnswer = strtolower($question['choices']['userAnswer']);
                        if (strtolower($question['choices']['answer']) == $userAnswer) {
                            $correctAnswersCount++;
                        }
                    }
                }
            }
        }

        if ($subtests[$subtestKey]['measuring_instrument'] === 'Reading Comprehension') {
            $score = $this->getReadingComprehensionScore($correctAnswersCount);
            $subtests[$subtestKey]['totalScore'] = $score;
            $subtests[$subtestKey]['isComplete'] = true;

            $purchased_test->subtests = array_values($subtests);
            $purchased_test->updated_at = new DateTime('now');
            $purchased_test->save();
        }

        if ($subtests[$subtestKey]['measuring_instrument'] === 'Working Memory') {
            $score = $this->getWorkingMemoryScore($correctAnswersCount);
            $subtests[$subtestKey]['totalScore'] = $score;
            $subtests[$subtestKey]['isComplete'] = true;

            $purchased_test->subtests = array_values($subtests);
            $purchased_test->updated_at = new DateTime('now');
            $purchased_test->save();
        }

        if ($subtests[$subtestKey]['measuring_instrument'] === 'Quantitative') {
            $score = $this->getQuantitativeScore($correctAnswersCount);
            $subtests[$subtestKey]['totalScore'] = $score;
            $subtests[$subtestKey]['isComplete'] = true;

            $purchased_test->subtests = array_values($subtests);
            $purchased_test->updated_at = new DateTime('now');
            $purchased_test->save();
        }

        if ($subtests[$subtestKey]['measuring_instrument'] === 'Induction') {
            $score = $this->getInductionScore($correctAnswersCount);
            $subtests[$subtestKey]['totalScore'] = $score;
            $subtests[$subtestKey]['isComplete'] = true;

            $purchased_test->subtests = array_values($subtests);
            $purchased_test->updated_at = new DateTime('now');
            $purchased_test->save();
        }

        if ($subtests[$subtestKey]['measuring_instrument'] === 'Visualization') {
            $score = $this->getVisualizationScore($correctAnswersCount);
            $subtests[$subtestKey]['totalScore'] = $score;
            $subtests[$subtestKey]['isComplete'] = true;

            $purchased_test->subtests = array_values($subtests);
            $purchased_test->updated_at = new DateTime('now');
            $purchased_test->save();
        }

        if ($subtests[$subtestKey]['measuring_instrument'] === 'Perceptual Speed') {
            $score = $this->getPerceptualSpeedScore($correctAnswersCount);
            $subtests[$subtestKey]['totalScore'] = $score;
            $subtests[$subtestKey]['isComplete'] = true;

            $purchased_test->subtests = array_values($subtests);
            $purchased_test->status = 'done';
            $purchased_test->updated_at = new DateTime('now');
            $purchased_test->actual_end_date = new DateTime('now');
            $purchased_test->save();

            $all_subtest_scores = array_sum(array_column($subtests, 'totalScore'));
            $final_score = ceil($all_subtest_scores / 6);

            $this->createIntelligenceTestResult($purchased_test, $final_score);
        }
    }

    public function createIntelligenceTestResult($purchased_test, $total_score)
    {
        $participant_test_name = Auth::user()->name;
        $purchased_test_user_id = $purchased_test->id;
        $intelligence_categories = $this->getIntelligenceCategories($total_score);

        $new_intelligence_test_result = IntelligenceTestResult::query()->create([
            'total_score' => $total_score,
            'interpretation' => $intelligence_categories,
            'created_by' => $participant_test_name,
        ]);

        $new_intelligence_test_result->purchasedTestUser()->associate($purchased_test_user_id);
        $new_intelligence_test_result->save();

        return $new_intelligence_test_result;
    }

    public function getIntelligenceCategories(int $final_score)
    {
        $intelligence_categories_query = IntelligenceCategory::all()->all();
        $intelligence_categories = '';

        foreach ($intelligence_categories_query as $value) {
            if ($value->min_score <= $final_score && $value->max_score >= $final_score) {
                $intelligence_categories = $value->category;
                break;
            }
        }
        return $intelligence_categories;
    }

    public function getSubtestByOrder(string $purchasedTestId, int $order)
    {
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $subtest = array_values(
            array_filter($purchased_test->subtests, function ($item) use ($order) {
                return $item['order'] === $order;
            })
        )[0];

        return $subtest['id'];
    }

    public function getTestByStatus(array $my_tests, string $status, string $dataCount = null)
    {
        if ($dataCount) {
            $counts = array_reduce(
                $my_tests,
                function ($carry, $test) {
                    $carry[$test->status->value] = ($carry[$test->status->value] ?? 0) + 1;
                    return $carry;
                },
                []
            );
            return [
                'available' => $counts['Available'] ?? 0,
                'done' => $counts['Done'] ?? 0,
            ];
        }

        $testStatus = array_filter($my_tests, function ($test) use ($status) {
            return $test->status->name == strtoupper($status);
        });

        return $testStatus;
    }
}
