<?php

namespace App\Services;

use App\Models\CompanyPurchasedTest;
use App\Models\Invoice;
use App\Models\PurchasedTest;
use App\Models\PurchasedTestUser;
use App\Models\ScheduledTest;
use App\Models\TestPackage;
use App\Models\Voucher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class PurchasedTestServices
{
    private $randomizeService;
    private $testPaymentService;

    public function __construct()
    {
        $this->randomizeService = new RandomizeService();
        $this->testPaymentService = new TestPaymentService();
    }

    public function createPurchasedTest(
        string $scheduled_test_id,
        int $quantity,
        string $merchant_name,
        int $amount,
        string $test_name,
        string $payment_method
    ) {
        $payment_response = $this->testPaymentService->buyScheduledTest(
            $merchant_name,
            $amount,
            $test_name,
            $payment_method
        );

        if ($payment_response->status === 'failed') {
            return 'Payment Failed!';
        }

        if ($payment_response->status === 'success') {
            $administrator_name = Auth::user()->name;
            $user_id = Auth::user()->id;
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
                            'is_have_time_limit' => $subtest->is_have_time_limit,
                            'is_random_questions' => $subtest->is_random_questions,
                            'is_random_answers' => $subtest->is_random_answers,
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
                                        'id' => $question->app_id,
                                        'order' => $index + 1,
                                        'level' => $question->level,
                                        'attachment' => $question->attachment,
                                        'description' => $question->description,
                                        'instruction_title' => $question->questionCategories->instruction_title,
                                        'instruction_description' =>
                                            $question->questionCategories->instruction_description,
                                        'literature_title' =>
                                            $question->literatures !== null ? $question->literatures->title : null,
                                        'literature_content' =>
                                            $question->literatures !== null ? $question->literatures->content : null,
                                        'sample_question_description' =>
                                            $question->questionCategories->sample_question_description !== null
                                                ? $question->questionCategories->sample_question_description
                                                : null,
                                        'sample_question_attachment' =>
                                            $question->questionCategories->sample_question_attachment !== null
                                                ? $question->questionCategories->sample_question_attachment
                                                : null,
                                        'sample_question_choices' =>
                                            $question->questionCategories->sample_question_choices !== null
                                                ? $question->questionCategories->sample_question_choices
                                                : null,
                                        'sample_question_literature_title' =>
                                            $question->questionCategories->sample_question_literature_title !== null
                                                ? $question->questionCategories->sample_question_literature_title
                                                : null,
                                        'sample_question_literature_content' =>
                                            $question->questionCategories->sample_question_literature_content !== null
                                                ? $question->questionCategories->sample_question_literature_content
                                                : null,
                                        'choices' => (object) array_merge((array) $question->choices, [
                                            'userAnswer' => null,
                                            'answered_at' => null,
                                        ]),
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
                $new_purchased_test->companies()->attach($company_id, [
                    'voucher_code' => $new_vouchers->code,
                    'voucher_status' => 'active',
                    'subtests' => $subtests,
                    'start_date' => $scheduled_test->start_date,
                    'end_date' => $scheduled_test->end_date,
                    'created_by' => $administrator_name,
                ]);

                $invoice = Invoice::find($payment_response->invoice_id);
                $invoice->purchasedTest()->associate($new_purchased_test->id);
                $invoice->save();

                Session::put('invoice_id', $invoice->id);
            }

            if ($company_id === null) {
                $new_purchased_test->users()->attach($user_id, [
                    'voucher_code' => $this->randomizeService->setVoucherCode(),
                    'voucher_status' => 'active',
                    'subtests' => $subtests,
                    'start_date' => $scheduled_test->start_date,
                    'end_date' => $scheduled_test->end_date,
                    'created_by' => $administrator_name,
                ]);

                $invoice = Invoice::find($payment_response->invoice_id);
                $invoice->purchasedTest()->associate($new_purchased_test->id);
                $invoice->save();

                Session::put('invoice_id', $invoice->id);
            }

            return $new_purchased_test;
        }
    }

    public function createPurchasedTestWithPackage(
        string $parent_test_package_id,
        array $scheduled_test_ids,
        int $quantity,
        string $merchant_name,
        int $amount,
        string $test_name,
        string $payment_method
    ) {
        $payment_response = $this->testPaymentService->buyScheduledTest(
            $merchant_name,
            $amount,
            $test_name,
            $payment_method
        );

        if ($payment_response->status === 'failed') {
            return 'Payment Failed!';
        }

        if ($payment_response->status === 'success') {
            $administrator_name = Auth::user()->name;
            $user_id = Auth::user()->id;
            $company_id = Auth::user()->company_id;

            foreach ($scheduled_test_ids as $scheduled_test_id) {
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
                                'is_have_time_limit' => $subtest->is_have_time_limit,
                                'is_random_questions' => $subtest->is_random_questions,
                                'is_random_answers' => $subtest->is_random_answers,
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
                                            'id' => $question->app_id,
                                            'order' => $index + 1,
                                            'level' => $question->level,
                                            'attachment' => $question->attachment,
                                            'description' => $question->description,
                                            'instruction_title' => $question->questionCategories->instruction_title,
                                            'instruction_description' =>
                                                $question->questionCategories->instruction_description,
                                            'literature_title' =>
                                                $question->literatures !== null ? $question->literatures->title : null,
                                            'literature_content' =>
                                                $question->literatures !== null
                                                    ? $question->literatures->content
                                                    : null,
                                            'sample_question_description' =>
                                                $question->questionCategories->sample_question_description !== null
                                                    ? $question->questionCategories->sample_question_description
                                                    : null,
                                            'sample_question_attachment' =>
                                                $question->questionCategories->sample_question_attachment !== null
                                                    ? $question->questionCategories->sample_question_attachment
                                                    : null,
                                            'sample_question_choices' =>
                                                $question->questionCategories->sample_question_choices !== null
                                                    ? $question->questionCategories->sample_question_choices
                                                    : null,
                                            'sample_question_literature_title' =>
                                                $question->questionCategories->sample_question_literature_title !== null
                                                    ? $question->questionCategories->sample_question_literature_title
                                                    : null,
                                            'sample_question_literature_content' =>
                                                $question->questionCategories->sample_question_literature_content !==
                                                null
                                                    ? $question->questionCategories->sample_question_literature_content
                                                    : null,
                                            'choices' => (object) array_merge((array) $question->choices, [
                                                'userAnswer' => null,
                                                'answered_at' => null,
                                            ]),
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

                $new_purchased_test
                    ->scheduledTests()
                    ->attach($scheduled_test->id, ['created_by' => $administrator_name]);

                $new_purchased_test->vouchers()->attach($new_vouchers->id, ['created_by' => $administrator_name]);

                $new_purchased_test->save();

                if ($company_id !== null) {
                    $new_purchased_test->companies()->attach($company_id, [
                        'voucher_code' => $new_vouchers->code,
                        'voucher_status' => 'active',
                        'subtests' => $subtests,
                        'start_date' => $scheduled_test->start_date,
                        'end_date' => $scheduled_test->end_date,
                        'created_by' => $administrator_name,
                    ]);

                    $test_package_query = TestPackage::whereCuid($parent_test_package_id)->first();
                    $new_purchased_test->testPackages()->associate($test_package_query->id);
                    $new_purchased_test->save();

                    $selected_new_purchased_test_for_company = PurchasedTest::where(
                        'package_test_id',
                        $test_package_query->id
                    )
                        ->get()
                        ->all();

                    $purchased_test_id_list_for_company = [];
                    foreach ($selected_new_purchased_test_for_company as $purchased_test) {
                        $purchased_test_users_for_company = CompanyPurchasedTest::query()
                            ->where('purchased_test_id', $purchased_test->id)
                            ->where('company_id', $company_id)
                            ->first();

                        if ($purchased_test_users_for_company) {
                            $purchased_test_id_list_for_company[] = $purchased_test_users_for_company->app_id;
                        }
                    }

                    $invoice = Invoice::find($payment_response->invoice_id);
                    $invoice->testPackage()->associate($test_package_query->id);
                    $invoice->purchased_test_id_list = $purchased_test_id_list_for_company;
                    $invoice->save();

                    Session::put('invoice_id', $invoice->id);
                }

                if ($company_id === null) {
                    $new_purchased_test->users()->attach($user_id, [
                        'voucher_code' => $this->randomizeService->setVoucherCode(),
                        'voucher_status' => 'active',
                        'subtests' => $subtests,
                        'start_date' => $scheduled_test->start_date,
                        'end_date' => $scheduled_test->end_date,
                        'created_by' => $administrator_name,
                    ]);

                    $test_package_query = TestPackage::whereCuid($parent_test_package_id)->first();
                    $new_purchased_test->testPackages()->associate($test_package_query->id);
                    $new_purchased_test->save();

                    $selected_new_purchased_test_for_independent = PurchasedTest::where(
                        'package_test_id',
                        $test_package_query->id
                    )
                        ->get()
                        ->all();

                    $purchased_test_id_list_for_independent = [];
                    foreach ($selected_new_purchased_test_for_independent as $purchased_test) {
                        $purchased_test_users_for_independent = PurchasedTestUser::query()
                            ->where('purchased_test_id', $purchased_test->id)
                            ->where('user_id', $user_id)
                            ->first();

                        if ($purchased_test_users_for_independent) {
                            $purchased_test_id_list_for_independent[] = $purchased_test_users_for_independent->app_id;
                        }
                    }

                    $invoice = Invoice::find($payment_response->invoice_id);
                    $invoice->testPackage()->associate($test_package_query->id);
                    $invoice->purchased_test_id_list = $purchased_test_id_list_for_independent;
                    $invoice->save();

                    Session::put('invoice_id', $invoice->id);
                }
            }

            return $new_purchased_test;
        }
    }
}
