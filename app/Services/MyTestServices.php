<?php

namespace App\Services;

use App\DTO\Tests\CreatePurchasedTest;
use App\Enums\TestStatus;
use App\Models\PurchasedTest;
use App\Services\DateService;
use App\Services\SubtestServices;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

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
        $this->subtestServices = new SubtestServices();
        $this->dateService = new DateService();
    }

    public function createTest(): array
    {
        $userId = Auth::user()->id;
        $formattedDate = $this->dateService->getFormattedDate();

        $test1 = new CreatePurchasedTest(
            'gs68ga9qmmkxmzllltu32lv4',
            $userId,
            '/private/thumbnails/IQ-test.jpg/',
            'Tes Intelegensi (IQ)',
            'Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang mencakup kemampuan verbal, numerik, dan spasial.',
            $formattedDate,
            $formattedDate,
            $this->dateService->getFormattedTime(),
            $this->dateService->getFormattedTime(),
            'Shift 1',
            TestStatus::AVAILABLE,
            'false',
            'false',
            [],
            100000,
            'paid'
        );

        $test2 = new CreatePurchasedTest(
            'suwuqlrcyb2zzje3mf6bri8b',
            $userId,
            '/private/thumbnails/career-interest-test.jpg',
            'Tes Minat Karir',
            'Tes Minat Karir membantu menentukan kecenderungan dan minat seseorang dalam menentukan karir yang sesuai dengan kepribadian.',
            $formattedDate,
            $formattedDate,
            $this->dateService->getFormattedTime(),
            $this->dateService->getFormattedTime(),
            'Shift 2',
            TestStatus::AVAILABLE,
            'false',
            'false',
            [],
            100000,
            'paid'
        );

        $test3 = new CreatePurchasedTest(
            'pvc737v3kveaa4numga64gc4',
            $userId,
            '/private/thumbnails/social-test.jpg',
            'Tes Kemampuan Sosial',
            'Tes Kemampuan Sosial digunakan untuk mengevaluasi kemampuan dan keterampilan sosial seseorang, seperti kemampuan berempati & komunikasi.',
            $formattedDate,
            $formattedDate,
            $this->dateService->getFormattedTime(),
            $this->dateService->getFormattedTime(),
            'Shift 3',
            TestStatus::AVAILABLE,
            'false',
            'false',
            [],
            100000,
            'free'
        );

        $this->tests = [$test1, $test2, $test3];

        return $this->tests;
    }

    public function setPurchasedTest($purchasedTest): array
    {
        $tests = collect($purchasedTest)
            ->map(function ($testRequest) {
                return (object) [
                    'id' => $testRequest->id,
                    'user_id' => $testRequest->user_id,
                    'thumbnail' => $testRequest->thumbnail,
                    'name' => $testRequest->name,
                    'description' => $testRequest->description,
                    'start_date' => $testRequest->start_date,
                    'end_date' => $testRequest->end_date,
                    'status' => $testRequest->status,
                    'shift' => $testRequest->shift,
                    'settings' => (object) [
                        'number_of_questions' => 10,
                        'is_have_time_limit' => false,
                    ],
                    'subtests' => $this->subtestServices->getAllSubtestByType($testRequest->name),
                    'is_favorite' => $testRequest->is_favorite,
                ];
            })
            ->all();
        return $tests;
    }

    public function getAllTests(): array
    {
        $user_id = (string) Auth::user()->id;
        $createdTest = $this->createTest();

        $tests = collect($createdTest)
            ->filter(function ($tests) use ($user_id) {
                return $tests->user_id === $user_id;
            })
            ->map(function ($testRequest) {
                return (object) [
                    'id' => $testRequest->id,
                    'user_id' => $testRequest->user_id,
                    'thumbnail' => $testRequest->thumbnail,
                    'name' => $testRequest->name,
                    'description' => $testRequest->description,
                    'start_date' => $testRequest->start_date,
                    'end_date' => $testRequest->end_date,
                    'start_time' => $testRequest->start_time,
                    'end_time' => $testRequest->end_time,
                    'status' => $testRequest->status,
                    'shift' => $testRequest->shift,
                    'settings' => (object) [
                        'number_of_questions' => 10,
                        'is_have_time_limit' => false,
                    ],
                    'subtests' => $this->subtestServices->getAllSubtestByType($testRequest->name),
                    'price' => $testRequest->price,
                    'price_status' => $testRequest->price_status,
                    'is_favorite' => $testRequest->is_favorite,
                ];
            })
            ->all();

        if (!Session::has('available-test')) {
            Session::put('available-test', $tests);
        }

        return $tests;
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

    public function getMyTest()
    {
        $purchased_test_query = PurchasedTest::with('users')
            ->whereHas('users', function ($query) {
                $query->where('user_id', Auth::user()->id);
            })
            ->paginate(20);

        $my_test = collect($purchased_test_query->items())
            ->transform(
                fn($purchased_test) => (object) [
                    'id' => $purchased_test->app_id,
                    'name' => $purchased_test->name,
                    'code' => $purchased_test->code,
                    'thumbnail' => $purchased_test->thumbnail,
                    'description' => $purchased_test->description,
                    'start_time' => $purchased_test->users()->first()->pivot->start_date,
                    'end_time' => $purchased_test->users()->first()->pivot->end_date,
                    'shift' => $purchased_test->shift,
                    'duration' => $purchased_test->duration,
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
                    }, $purchased_test->users()->first()->pivot->subtests),
                ]
            )
            ->all();

        return $my_test;
    }

    public function getTestById(string $id)
    {
        $purchased_test = PurchasedTest::with('users')->where('app_id', $id)->first();

        $purchased_test = (object) [
            'id' => $purchased_test->app_id,
            'name' => $purchased_test->name,
            'code' => $purchased_test->code,
            'thumbnail' => $purchased_test->thumbnail,
            'description' => $purchased_test->description,
            'start_time' => $purchased_test->users()->first()->pivot->start_date,
            'end_time' => $purchased_test->users()->first()->pivot->end_date,
            'shift' => $purchased_test->shift,
            'duration' => $purchased_test->duration,
            'subtests' => array_map(
                function ($subtest, $index) {
                    return $this->getSubtestObject($subtest, $index);
                },
                $purchased_test->users()->first()->pivot->subtests,
                array_keys($purchased_test->users()->first()->pivot->subtests)
            ),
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

    public function answerTheQuestion(
        string $purchasedTestId,
        string $subtestId,
        string $questionId,
        array|string $userAnswer
    ) {
        $purchased_test = PurchasedTest::with('users')->where('app_id', $purchasedTestId)->first();

        $subtests = $purchased_test->users()->first()->pivot->subtests;

        $subtestKey = array_search($subtestId, array_column($subtests, 'id'));
        if ($subtestKey !== false) {
            $questionKey = array_search($questionId, array_column($subtests[$subtestKey]['questions'], 'id'));
            if ($questionKey !== false) {
                $subtests[$subtestKey]['questions'][$questionKey]['choices']['userAnswer'] = $userAnswer;
                $subtests[$subtestKey]['questions'][$questionKey]['choices']['answered_at'] = new DateTime('now');
            }
        }

        $purchased_test->users()->updateExistingPivot($purchased_test->users()->first()->id, ['subtests' => $subtests]);

        $purchased_test = array_map(
            function ($subtest, $index) {
                return $this->getSubtestObject($subtest, $index);
            },
            $purchased_test->users()->first()->pivot->subtests,
            array_keys($purchased_test->users()->first()->pivot->subtests)
        );

        return $purchased_test;
    }

    public function calculateSubtestScore(string $purchasedTestId, string $subtestId)
    {
        $purchased_test = PurchasedTest::with('users')->where('app_id', $purchasedTestId)->first();
        $subtests = $purchased_test->users()->first()->pivot->subtests;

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

            $purchased_test
                ->users()
                ->updateExistingPivot($purchased_test->users()->first()->id, ['subtests' => $subtests]);
        }

        if ($subtests[$subtestKey]['measuring_instrument'] === 'Working Memory') {
            $score = $this->getWorkingMemoryScore($correctAnswersCount);
            $subtests[$subtestKey]['totalScore'] = $score;
            $subtests[$subtestKey]['isComplete'] = true;

            $purchased_test
                ->users()
                ->updateExistingPivot($purchased_test->users()->first()->id, ['subtests' => $subtests]);
        }

        if ($subtests[$subtestKey]['measuring_instrument'] === 'Quantitative') {
            $score = $this->getQuantitativeScore($correctAnswersCount);
            $subtests[$subtestKey]['totalScore'] = $score;
            $subtests[$subtestKey]['isComplete'] = true;

            $purchased_test
                ->users()
                ->updateExistingPivot($purchased_test->users()->first()->id, ['subtests' => $subtests]);
        }

        if ($subtests[$subtestKey]['measuring_instrument'] === 'Induction') {
            $score = $this->getInductionScore($correctAnswersCount);
            $subtests[$subtestKey]['totalScore'] = $score;
            $subtests[$subtestKey]['isComplete'] = true;

            $purchased_test
                ->users()
                ->updateExistingPivot($purchased_test->users()->first()->id, ['subtests' => $subtests]);
        }
    }

    public function getSubtestByOrder(string $purchasedTestId, int $order)
    {
        $purchased_test = PurchasedTest::with('users')->where('app_id', $purchasedTestId)->first();
        $subtest = array_values(
            array_filter($purchased_test->users()->first()->pivot->subtests, function ($item) use ($order) {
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

    public function getTestBySearch($searchInput, $array)
    {
        if (empty($searchInput)) {
            return 'empty';
        }
        $tests = $array;
        $searchDatas = array_filter($tests, function ($test) use ($searchInput) {
            return stripos($test->name, $searchInput) !== false;
        });

        return $searchDatas;
    }
}
