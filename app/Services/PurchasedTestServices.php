<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Invoice;
use App\Models\PurchasedTest;
use App\Models\ScheduledTest;
use App\Models\TestPackage;
use App\Models\TestPayment;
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
                'duration' => $scheduled_test_query->duration,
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
                'thumbnail' => $scheduled_test->thumbnail ?? '/private/companies/company_default_thumbnail.jpg',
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

            $new_purchased_test->users()->attach($user_id, [
                'voucher_code' => $new_vouchers->code,
                'voucher_status' => 'active',
                'subtests' => $subtests,
                'start_date' => $scheduled_test->start_date,
                'end_date' => $scheduled_test->end_date,
                'created_by' => $administrator_name,
            ]);

            $invoice = Invoice::find($payment_response->invoice_id);
            $invoice->purchasedTests()->attach($new_purchased_test->id, ['created_by' => $administrator_name]);

            Session::put('invoice_id', $invoice->id);

            return $new_purchased_test;
        }
    }

    public function createPurchasedTestForFree(
        string $scheduled_test_id,
        int $quantity,
        string $test_name,
    ) {
        $payment_response = $this->testPaymentService->buyScheduledTestFree($test_name);

        if ($payment_response->status === 'success') {
            $administrator_name = Auth::user()->name;
            $user_id = Auth::user()->id;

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
                'duration' => $scheduled_test_query->duration,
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
                'thumbnail' => $scheduled_test->thumbnail ?? '/private/companies/company_default_thumbnail.jpg',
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

            $new_purchased_test->users()->attach($user_id, [
                'voucher_code' => $new_vouchers->code,
                'voucher_status' => 'active',
                'subtests' => $subtests,
                'start_date' => $scheduled_test->start_date,
                'end_date' => $scheduled_test->end_date,
                'created_by' => $administrator_name,
            ]);

            $invoice = Invoice::find($payment_response->invoice_id);
            $invoice->purchasedTests()->attach($new_purchased_test->id, ['created_by' => $administrator_name]);

            $new_payment_record = TestPayment::query()->create([
                'transaction_date' => $invoice->active_date,
                'amount' => $invoice->amount,
                'payment_date' => now(),
                'created_by' => $administrator_name,
            ]);

            $new_payment_record->invoices()->attach($invoice->id, ['created_by' => $administrator_name]);

            foreach ($invoice->purchasedTests->all() as $purchased_test) {
                $new_payment_record->purchasedTests()->attach($purchased_test->id, ['created_by' => $administrator_name]);
            }

            Session::put('invoice_id', $invoice->id);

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
                    'duration' => $scheduled_test_query->duration,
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
                    'thumbnail' => $scheduled_test->thumbnail ?? '/private/companies/company_default_thumbnail.jpg',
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

                $new_purchased_test->users()->attach($user_id, [
                    'voucher_code' => $new_vouchers->code,
                    'voucher_status' => 'active',
                    'subtests' => $subtests,
                    'start_date' => $scheduled_test->start_date,
                    'end_date' => $scheduled_test->end_date,
                    'created_by' => $administrator_name,
                ]);

                $test_package_query = TestPackage::whereCuid($parent_test_package_id)->first();
                $new_purchased_test->testPackages()->attach($test_package_query->id);

                $invoice = Invoice::find($payment_response->invoice_id);
                $invoice->purchasedTests()->attach($new_purchased_test->id, ['created_by' => $administrator_name]);

                Session::put('invoice_id', $invoice->id);
            }


            return $new_purchased_test;
        }
    }

    public function createPurchasedTestWithPackageFree(
        string $parent_test_package_id,
        array $scheduled_test_ids,
        int $quantity,
        string $test_name,
    ) {
        $payment_response = $this->testPaymentService->buyScheduledTestFree($test_name);

        if ($payment_response->status === 'success') {
            $administrator_name = Auth::user()->name;
            $user_id = Auth::user()->id;
            $list_new_purchased_test = [];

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
                    'duration' => $scheduled_test_query->duration,
                    'total_score' => $test_query->total_score,
                    'thumbnail' => $test_query->thumbnail ?? '/private/companies/company_default_thumbnail.jpg',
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
                    'thumbnail' => $scheduled_test->thumbnail ?? '/private/companies/company_default_thumbnail.jpg',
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

                $new_purchased_test->users()->attach($user_id, [
                    'voucher_code' => $new_vouchers->code,
                    'voucher_status' => 'active',
                    'subtests' => $subtests,
                    'start_date' => $scheduled_test->start_date,
                    'end_date' => $scheduled_test->end_date,
                    'created_by' => $administrator_name,
                ]);

                $list_new_purchased_test[] = $new_purchased_test;

                $test_package_query = TestPackage::whereCuid($parent_test_package_id)->first();
                $new_purchased_test->testPackages()->attach($test_package_query->id);

                $invoice = Invoice::find($payment_response->invoice_id);
                $invoice->purchasedTests()->attach($new_purchased_test->id, ['created_by' => $administrator_name]);

                Session::put('invoice_id', $invoice->id);
            }

            $new_payment_record = TestPayment::query()->create([
                'transaction_date' => $invoice->active_date,
                'amount' => $invoice->amount,
                'payment_date' => now(),
                'created_by' => $administrator_name,
            ]);

            $new_payment_record->invoices()->attach($invoice->id, ['created_by' => $administrator_name]);

            foreach ($invoice->purchasedTests->all() as $purchased_test) {
                $new_payment_record->purchasedTests()->attach($purchased_test->id, ['created_by' => $administrator_name]);
            }

            return $new_purchased_test;
        }
    }

    public function getListOfScheduledTestByCompanyId(string $company_id)
    {
        $companyId = Company::whereCuid($company_id)->first()->id;

        $scheduled_test_query = ScheduledTest::with(['users', 'testPackages', 'tests'])
            ->whereHas('users.companies', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->get();

        if ($scheduled_test_query->isEmpty()) {
            return [];
        }

        $list_scheduled_test_package = [];
        $list_scheduled_single = [];

        foreach ($scheduled_test_query as $scheduled_test) {
            $test_package_parent = $scheduled_test->testPackages;

            if ($test_package_parent->isNotEmpty()) {

                if (!isset($list_scheduled_test_package[$test_package_parent->first()->id])) {
                    $list_scheduled_test_package[$test_package_parent->first()->id] = (object) [
                        'id' => $test_package_parent->pluck('app_id')->first(),
                        'name' => $test_package_parent->pluck('name')->first(),
                        'basic_price' => $test_package_parent->pluck('price')->first(),
                        'type' => 'scheduled-test-package-selectbox'
                    ];;
                }
                $list_scheduled_test_package[$test_package_parent->first()->id]->list_scheduled_test[] = (object) [
                    'id' => $scheduled_test->app_id,
                    'name' => $scheduled_test->tests->pluck('name')->first(),
                    'basic_price' => $scheduled_test->basic_price,
                ];
            } else {
                $list_scheduled_single[] = (object) [
                    'id' => $scheduled_test->app_id,
                    'name' => $scheduled_test->tests->pluck('name')->first(),
                    'basic_price' => $scheduled_test->basic_price,
                    'type' => 'scheduled-test-selectbox',
                ];;
            }
        }

        $list_scheduled_test_package = array_values($list_scheduled_test_package);

        if (!empty($list_scheduled_single)) {
            array_unshift($list_scheduled_test_package, (object) [
                'id' => 'non-package',
                'name' => 'Non Paket',
                'type' => 'scheduled-test-package-selectbox',
            ]);
        }

        return (object) [
            'list_scheduled_test_package' => $list_scheduled_test_package,
            'list_scheduled_single' => $list_scheduled_single,
        ];
    }

    public function createPurchasedTestWithManualTransfer(
        string $scheduled_test_id,
        int $quantity,
        int $amount,
        string $test_name,
    ) {

        $payment_response = $this->testPaymentService->buyScheduledTestManualTransfer($amount, $test_name);

        if ($payment_response->status === 'success') {

            $administrator_name = Auth::user()->name;
            $user_id = Auth::user()->id;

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
                'duration' => $scheduled_test_query->duration,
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
                'thumbnail' => $scheduled_test->thumbnail ?? '/private/companies/company_default_thumbnail.jpg',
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

            $new_purchased_test->users()->attach($user_id, [
                'voucher_code' => $new_vouchers->code,
                'voucher_status' => 'active',
                'subtests' => $subtests,
                'start_date' => $scheduled_test->start_date,
                'end_date' => $scheduled_test->end_date,
                'created_by' => $administrator_name,
            ]);

            $invoice = Invoice::find($payment_response->invoice_id);
            $invoice->purchasedTests()->attach($new_purchased_test->id, ['created_by' => $administrator_name]);

            Session::put('invoice_id', $invoice->id);

            return $new_purchased_test;
        }
    }

    public function createPurchasedTestPackageWithManualTransfer(
        string $parent_test_package_id,
        array $scheduled_test_ids,
        int $quantity,
        int $amount,
        string $test_name,
    ) {
        $payment_response = $this->testPaymentService->buyScheduledTestManualTransfer($amount, $test_name);


        if ($payment_response->status === 'success') {
            $administrator_name = Auth::user()->name;
            $user_id = Auth::user()->id;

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
                    'duration' => $scheduled_test_query->duration,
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
                    'thumbnail' => $scheduled_test->thumbnail ?? '/private/companies/company_default_thumbnail.jpg',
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

                $new_purchased_test->users()->attach($user_id, [
                    'voucher_code' => $new_vouchers->code,
                    'voucher_status' => 'active',
                    'subtests' => $subtests,
                    'start_date' => $scheduled_test->start_date,
                    'end_date' => $scheduled_test->end_date,
                    'created_by' => $administrator_name,
                ]);

                $test_package_query = TestPackage::whereCuid($parent_test_package_id)->first();
                $new_purchased_test->testPackages()->attach($test_package_query->id);

                $invoice = Invoice::find($payment_response->invoice_id);
                $invoice->purchasedTests()->attach($new_purchased_test->id, ['created_by' => $administrator_name]);

                Session::put('invoice_id', $invoice->id);
            }


            return $new_purchased_test;
        }
    }
}
