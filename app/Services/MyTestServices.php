<?php

namespace App\Services;

use App\DTO\Tests\CreatePurchasedTest;
use App\Enums\TestStatus;
use App\Services\DateService;
use App\Services\Norms;
use App\Services\SubtestServices;
use App\Services\UserService;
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
            '/images/test-thumbnail-test_intelegensi_(IQ).jpg',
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
            '/images/minat-karir-img.jpg',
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
            '/images/social-img.jpg',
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
                    'subtests' => $this->subtestServices->getAllIntelligenceSubtests(),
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
                    'subtests' => $this->subtestServices->getAllIntelligenceSubtests(),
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

    public function getAllSubtestbyTestId(string $testId)
    {
        $selectedTest = $this->getTestById($testId);
        $subtests = collect($selectedTest->subtests);

        return $subtests->all();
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

    public function getTestByStatus(
        array $my_tests,
        string $status,
        string $dataCount = null
    ) {
        if ($dataCount) {
            $counts = array_reduce(
                $my_tests,
                function ($carry, $test) {
                    $carry[$test->status->value] =
                        ($carry[$test->status->value] ?? 0) + 1;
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
            return $test->status->value == $status;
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

    public function setFavoriteTest(string $id)
    {
        if (!Session::has('available-test') || !Session::has('my-test')) {
            return;
        }

        // Ambil data dari sesi jika ada
        $availableTests = collect(Session::get('available-test'));
        $myTests = collect(Session::get('my-test'));

        $testInAvailable = $availableTests->first(function ($test) use ($id) {
            return $test->id === $id;
        });

        $testInMyTest = $myTests->first(function ($test) use ($id) {
            return $test->id === $id;
        });
        if ($testInAvailable && $testInMyTest) {
            $testInAvailable->is_favorite = !$testInAvailable->is_favorite;
            $testInMyTest->is_favorite = !$testInMyTest->is_favorite;

            $updatedAvailableTests = $availableTests->map(function ($test) use (
                $testInAvailable
            ) {
                return $test->id === $testInAvailable->id
                    ? $testInAvailable
                    : $test;
            });
            $updatedMyTests = $myTests->map(function ($test) use (
                $testInMyTest
            ) {
                return $test->id === $testInMyTest->id ? $testInMyTest : $test;
            });
            Session::put('my-test', $updatedMyTests->toArray());
            Session::put('available-test', $updatedAvailableTests->toArray());
        } elseif ($testInAvailable) {
            $testInAvailable->is_favorite = !$testInAvailable->is_favorite;
            $updatedAvailableTests = $availableTests->map(function ($test) use (
                $testInAvailable
            ) {
                return $test->id === $testInAvailable->id
                    ? $testInAvailable
                    : $test;
            });
            Session::put('available-test', $updatedAvailableTests->toArray());
        } elseif ($testInMyTest) {
            $testInMyTest->is_favorite = !$testInMyTest->is_favorite;
            $updatedMyTests = $myTests->map(function ($test) use (
                $testInMyTest
            ) {
                return $test->id === $testInMyTest->id ? $testInMyTest : $test;
            });
            Session::put('my-test', $updatedMyTests->toArray());
        }
    }

    public function getFavoriteTest()
    {
        if (!Session::has('available-test') || !Session::has('my-test')) {
            return;
        }

        $allFavouritesData = array_merge(
            Session::get('my-test'),
            Session::get('available-test')
        );

        $testCollection = collect($allFavouritesData);

        // Filter untuk mengelompokkan berdasarkan ID dan menghapus duplikat
        $filteredTests = $testCollection->groupBy('id')->map(function ($tests) {
            // Prioritaskan yang tidak memiliki properti 'price'
            return $tests->first(function ($test) {
                return !isset($test->price);
            }) ?? $tests->first(); // Jika semua punya 'price', ambil yang pertama
        });

        $favoriteTest = $filteredTests->filter(function ($test) {
            return $test->is_favorite;
        });
        Session::put('favorite-test', $favoriteTest->all());

        return $favoriteTest->all();
    }
}
