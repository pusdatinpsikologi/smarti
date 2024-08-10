<?php

namespace App\Services\MyTests;

use App\Services\Norms;
use App\Services\Questions\QuestionServices;
use App\Services\UserService;
use DateTime;
use Illuminate\Support\Facades\Session;
use IntlDateFormatter;

class Subtests
{
    public string $id;
    public string $name;
    public string $description;

    public function __construct($id, $name, $description)
    {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
    }
}

class TestRequest
{
    public string $id;
    public string $name;
    public string $description;
    public string $start_date;
    public string $end_date;
    public string $shift;
    public string $status;
    public bool $is_use_camera;
    public bool $is_back_to_previous_question;
    public array $subtests;

    public function __construct(
        $id,
        $name,
        $description,
        $start_date,
        $end_date,
        $shift,
        $status,
        $is_use_camera,
        $is_back_to_previous_question,
        $subtests
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->shift = $shift;
        $this->status = $status;
        $this->is_use_camera = $is_use_camera;
        $this->is_back_to_previous_question = $is_back_to_previous_question;
        $this->subtests = $subtests;
    }
}

class TestResponse
{
    public string $id;
    public string $name;
    public string $description;
    public string $start_date;
    public string $end_date;
    public string $shift;
    public string $status;
    public bool $is_use_camera;
    public bool $is_back_to_previous_question;
    public array $subtests;

    public function __construct(
        $id,
        $name,
        $description,
        $start_date,
        $end_date,
        $shift,
        $status,
        $is_use_camera,
        $is_back_to_previous_question,
        $subtests
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->shift = $shift;
        $this->status = $status;
        $this->is_use_camera = $is_use_camera;
        $this->is_back_to_previous_question = $is_back_to_previous_question;
        $this->subtests = $subtests;
    }
}

class MyTestServices
{
    public array $tests;
    protected $questionServices;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->questionServices = new QuestionServices();
    }

    public function createTest(): array
    {
        $locale = 'id_ID';
        $timezone = 'Asia/Bangkok';

        // Create an IntlDateFormatter object for the desired format and locale
        $formatter = new IntlDateFormatter(
            $locale,
            IntlDateFormatter::FULL,
            IntlDateFormatter::FULL,
            $timezone,
            IntlDateFormatter::GREGORIAN,
            'd MMMM yyyy HH:mm'
        );

        $formattedDate = $formatter->format(new DateTime('now'));

        $test1 = new TestRequest(
            'gs68ga9qmmkxmzllltu32lv4',
            'Tes Intelegensi (IQ)',
            'Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang mencakup kemampuan verbal, numerik, dan spasial.',
            $formattedDate,
            $formattedDate,
            'Shift 1',
            'Available',
            'false',
            'false',
            []
        );
        $test2 = new TestRequest(
            'suwuqlrcyb2zzje3mf6bri8b',
            'Tes Minat Karir',
            'Tes Minat Karir membantu menentukan kecenderungan dan minat seseorang dalam menentukan karir yang sesuai dengan kepribadian.',
            $formattedDate,
            $formattedDate,
            'Shift 2',
            'Available',
            'false',
            'false',
            []
        );
        $test3 = new TestRequest(
            'pvc737v3kveaa4numga64gc4',
            'Tes Kemampuan Sosial',
            'Tes Kemampuan Sosial digunakan untuk mengevaluasi kemampuan dan keterampilan sosial seseorang, seperti kemampuan berempati & komunikasi.',
            $formattedDate,
            $formattedDate,
            'Shift 3',
            'Done',
            'false',
            'false',
            []
        );

        $this->tests = [$test1, $test2, $test3];

        return $this->tests;
    }

    public function getAllTests(): array
    {
        $createdTest = $this->createTest();

        $tests = collect($createdTest)
            ->map(function ($testRequest) {
                return (object) [
                    'id' => $testRequest->id,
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
                    'subtests' => [
                        (object) [
                            'id' => 'tx025cdibmxqq8tdt0to9ssh',
                            'order' => 1,
                            'name' => 'Sub Test 1',
                            'measuring_instrument' => 'Reading Comprehension',
                            'settings' => (object) [
                                'number_of_questions' => 10,
                                'is_have_time_limit' => true,
                            ],
                            'questions' => $this->questionServices->getReadingComprehensionQuestions(),
                        ],
                        (object) [
                            'id' => 'd75k2wmvfrfwnk0jppnyvzrt',
                            'order' => 2,
                            'name' => 'Sub Test 2',
                            'measuring_instrument' => 'Induction',
                            'settings' => (object) [
                                'number_of_questions' => 10,
                                'is_have_time_limit' => true,
                            ],
                        ],
                        (object) [
                            'id' => 'loimslqi64fq6st2q9prmc0c',
                            'order' => 3,
                            'name' => 'Sub Test 3',
                            'measuring_instrument' => 'Perceptual Speed',
                            'settings' => (object) [
                                'number_of_questions' => 10,
                                'is_have_time_limit' => true,
                            ],
                        ],
                        (object) [
                            'id' => 'tpjijvwujyap0pj824ksq0o6',
                            'order' => 4,
                            'name' => 'Sub Test 4',
                            'measuring_instrument' => 'Quantitative',
                            'settings' => (object) [
                                'number_of_questions' => 10,
                                'is_have_time_limit' => true,
                            ],
                        ],
                        (object) [
                            'id' => 'nw0q5m6b6j20rtfosbhu3t0y',
                            'order' => 5,
                            'name' => 'Sub Test 5',
                            'measuring_instrument' => 'Visualization',
                            'settings' => (object) [
                                'number_of_questions' => 10,
                                'is_have_time_limit' => true,
                            ],
                        ],
                        (object) [
                            'id' => 'nw0q5m6b6j20rtfosbhu3t0y',
                            'order' => 6,
                            'name' => 'Sub Test 6',
                            'measuring_instrument' => 'Working Memory',
                            'settings' => (object) [
                                'number_of_questions' => 10,
                                'is_have_time_limit' => true,
                            ],
                            'questions' => $this->questionServices->getWorkingMemoryQuestions(),
                        ],
                    ],
                ];
            })
            ->all();
        return $tests;
    }

    public function getTestById(string $id)
    {
        $allTests = $this->getAllTests();
        $test = collect($allTests)->first(function ($test) use ($id) {
            return $test->id === $id;
        });

        return $test;
    }

    public function getSubtestByOrder(string $testId, int $order)
    {
        $selectedTest = $this->getTestById($testId);
        $subtests = collect($selectedTest->subtests)->first(function (
            $subtest
        ) use ($order) {
            return $subtest->order === $order;
        });

        return $subtests;
    }

    public function getSubtestById(string $testId, string $subtestId)
    {
        $selectedTest = $this->getTestById($testId);
        $subtests = collect($selectedTest->subtests)->first(function (
            $subtest
        ) use ($subtestId) {
            return $subtest->id === $subtestId;
        });

        return $subtests;
    }

    public function getTestByStatus(string $status, string $dataCount = null)
    {
        $tests = $this->getAllTests();
        if ($dataCount) {
            $counts = array_reduce(
                $tests,
                function ($carry, $test) {
                    $carry[$test->status] = ($carry[$test->status] ?? 0) + 1;
                    return $carry;
                },
                []
            );
            return [
                'available' => $counts['Available'] ?? 0,
                'done' => $counts['Done'] ?? 0,
            ];
        }
        $testStatus = array_filter($tests, function ($test) use ($status) {
            return $test->status == $status;
        });
        return $testStatus;
    }

    public function getTestBySearch($searchInput)
    {
        if (empty($searchInput)) {
            return 'empty';
        }
        $tests = $this->getAllTests();
        $searchDatas = array_filter($tests, function ($test) use (
            $searchInput
        ) {
            return stripos($test->name, $searchInput) !== false;
        });

        return $searchDatas;
    }

    public function getKeyAnswer(string $testId, string $subtestId)
    {
        $subtest = $this->getSubtestById($testId, $subtestId);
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

    public function calculateAllIntelligenceSubtestScore()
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
