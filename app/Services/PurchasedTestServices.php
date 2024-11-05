<?php

namespace App\Services;

use App\DTO\Tests\CreatePurchasedTest;
use App\Enums\TestStatus;
use App\Models\PurchasedTest;
use App\Models\ScheduledTest;
use App\Models\Voucher;
use Illuminate\Support\Facades\Auth;

class PurchasedTestServices
{
    private $randomizeService;

    public function __construct()
    {
        $this->randomizeService = new RandomizeService();
    }

    public function initializePurchasedTest()
    {
        $purchased_test = new CreatePurchasedTest(
            'tx025cdibmxqq8tdt0to9ssh',
            '1',
            '/private/thumbnails/IQ-test.jpg/',
            'Test Intelegensi (IQ)',
            'Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang mencakup kemampuan verbal, numerik, dan spasial.',
            now(),
            now(),
            now(),
            now(),
            'Shift 1',
            TestStatus::AVAILABLE,
            'false',
            'false',
            [],
            100000,
            'paid'
        );

        return $purchased_test;
    }

    public function create(CreatePurchasedTest $createPurchasedTest)
    {
        $purchase_test = collect([
            'id' => $createPurchasedTest->id,
            'user_id' => $createPurchasedTest->user_id,
            'name' => $createPurchasedTest->name,
            'description' => $createPurchasedTest->description,
            'start_date' => $createPurchasedTest->start_date,
            'end_date' => $createPurchasedTest->end_date,
            'shift' => $createPurchasedTest->shift,
            'status' => $createPurchasedTest->status,
            'is_use_camera' => $createPurchasedTest->is_use_camera,
            'is_back_to_previous_question' => $createPurchasedTest->is_back_to_previous_question,
            'subtests' => $createPurchasedTest->subtests,
            'price' => $createPurchasedTest->price,
            'price_status' => $createPurchasedTest->price_status,
        ]);

        return $purchase_test;
    }

    public function getAll(string $id)
    {
        $listOfPurchasedTest = collect([$this->initializePurchasedTest()]);
        $purchased_test = $listOfPurchasedTest->filter(function ($item) use ($id) {
            return $item->id === $id;
        });

        return $purchased_test;
    }

    public function createPurchasedTest(string $scheduled_test_id, int $quantity)
    {
        $administrator_name = Auth::user()->name;
        $company_id = Auth::user()->company_id;

        $scheduled_test_query = ScheduledTest::with([
            'tests.subtests.measuringInstruments.questions.questionCategories',
            'tests.subtests.measuringInstruments.questions.literatures',
        ])
            ->where('app_id', $scheduled_test_id)
            ->first();

        $test_query = $scheduled_test_query->tests->first();

        $scheduled_test = (object) [
            'id' => $scheduled_test_query->id,
            'code' => $scheduled_test_query->code,
            'name' => $test_query->name,
            'basic_price' => $scheduled_test_query->basic_price,
            'description' => $test_query->description,
            'type' => $test_query->type,
            'duration' => $test_query->duration,
            'total_score' => $test_query->total_score,
            'thumbnail' => $test_query->thumbnail,
            'is_use_camera' => $test_query->is_use_camera,
            'is_use_automatic_assessment' => $test_query->is_use_automatic_assessment,
            'is_show_test_result' => $test_query->is_show_test_result,
            'start_date' => $scheduled_test_query->start_date,
            'end_date' => $scheduled_test_query->end_date,
            'shift' => $scheduled_test_query->shift,
            'category_name' => $test_query->testCategories->name,
        ];

        $subtests = $test_query->subtests
            ->transform(
                fn($subtest, $index) => (object) [
                    'id' => $subtest->app_id,
                    'order' => $index + 1,
                    'title' => $subtest->title,
                    'measuring_instrument' => $subtest->measuringInstruments->pluck('name')->first(),
                    'settings' => (object) [
                        'number_of_questions' => $subtest->number_of_questions,
                        'duration' => $subtest->duration,
                        'score_maximum' => $subtest->score_maximum,
                        'is_have_time_limit' => $subtest->is_have_time_limit,
                        'is_back_to_previous_question' => $subtest->is_back_to_previous_question,
                        'is_random_questions' => $subtest->is_random_questions,
                        'is_random_answers' => $subtest->is_random_answers,
                        'number_of_easy_questions' => $subtest->number_of_easy_questions,
                        'number_of_medium_questions' => $subtest->number_of_medium_questions,
                        'number_of_hard_questions' => $subtest->number_of_hard_questions,
                        'number_of_points' => $subtest->number_of_points,
                    ],
                    'isComplete' => false,
                    'totalScore' => 0,
                    'questions' => $subtest->measuringInstruments
                        ->flatMap(
                            fn($measuringInstrument) => ($subtest->is_random_questions
                                ? $measuringInstrument->questions
                                : $measuringInstrument->questions
                            )->map(
                                fn($question, $index) => (object) [
                                    'choices' => $question->choices,
                                    'id' => $question->app_id,
                                    'order' => $index + 1,
                                    'measuring_instrument_name' => $measuringInstrument->name,
                                    'measuring_instrument_code' => $measuringInstrument->code,
                                    'literature_code' =>
                                        $question->literatures !== null ? $question->literatures->code : null,
                                    'literature_title' =>
                                        $question->literatures !== null ? $question->literatures->title : null,
                                    'literature_content' =>
                                        $question->literatures !== null ? $question->literatures->content : null,
                                    'instruction_title' => $question->questionCategories->instruction_title,
                                    'instruction_description' => $question->questionCategories->instruction_description,
                                    'instruction_attachment' => $question->questionCategories->instruction_attachment,
                                    'sample_question_description' =>
                                        $question->questionCategories->sample_question_description,
                                    'sample_question_attachment' =>
                                        $question->questionCategories->sample_question_attachment,
                                    'description' => $question->description,
                                    'attachment' => $question->attachment,
                                    'choices' => (object) array_merge((array) $question->choices, [
                                        'userAnswer' => null,
                                        'answered_at' => null,
                                    ]),
                                    'level' => $question->level,
                                ]
                            )
                        )
                        ->all(),
                ]
            )
            ->all();

        $new_vouchers = Voucher::query()->create([
            'code' => $this->randomizeService->setVoucherCode(),
            'quantity' => $quantity,
            'expired_at' => $scheduled_test->end_date,
            'created_by' => $administrator_name,
        ]);

        $new_purchased_test = PurchasedTest::query()->create([
            'name' => $scheduled_test->name,
            'code' => $scheduled_test->code,
            'description' => $scheduled_test->description,
            'type' => $scheduled_test->type,
            'quantity' => $quantity,
            'total_price' => $scheduled_test->basic_price,
            'duration' => $scheduled_test->duration,
            'total_score' => $scheduled_test->total_score,
            'thumbnail' => $scheduled_test->thumbnail,
            'is_use_camera' => $scheduled_test->is_use_camera,
            'is_use_automatic_assessment' => $scheduled_test->is_use_automatic_assessment,
            'is_show_test_result' => $scheduled_test->is_show_test_result,
            'start_date' => $scheduled_test->start_date,
            'end_date' => $scheduled_test->end_date,
            'shift' => $scheduled_test->shift,
            'category_name' => $scheduled_test->category_name,
            'subtests' => $subtests,
            'created_by' => $administrator_name,
        ]);

        $new_purchased_test->scheduledTests()->attach($scheduled_test->id, ['created_by' => $administrator_name]);
        $new_purchased_test->vouchers()->attach($new_vouchers->id, ['created_by' => $administrator_name]);

        if ($company_id) {
            $new_purchased_test
                ->companies()
                ->attach($company_id, [
                    'subtests' => $subtests,
                    'start_date' => $scheduled_test->start_date,
                    'end_date' => $scheduled_test->end_date,
                    'created_by' => $administrator_name,
                ]);
        }

        return $new_purchased_test;
    }
}
