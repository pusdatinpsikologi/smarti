<?php

namespace App\Services;

use App\DTO\Invoices\CreateInvoice;
use App\Models\CompanyPurchasedTest;
use App\Models\Invoice;
use App\Models\PurchasedTestUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TestPaymentService
{
    private $dateService;
    private $randomizeService;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->dateService = new DateService();
        $this->randomizeService = new RandomizeService();
    }

    public function buyScheduledTest(string $merchant_name, int $amount, $test_name, $payment_method)
    {
        $user = Auth::user();
        $company_id = $user->company_id;

        $active_date = $this->dateService->getFormattedDateWithTimezone('now', 'Y-m-d\T00:00:00\Z');
        $expiry_date = $this->dateService->getFormattedDateWithTimezone('+1 year', 'Y-m-d\T23:59:59\Z');
        $due_date = $this->dateService->getFormattedDateWithTimezone('+1 day', 'Y-m-d\T23:59:59\Z');
        $batch_id = $this->randomizeService->setRandomCharacter();

        $participant_idn_system_response = $this->checkBill($user->code);

        // ================ UNTUK USER B2B ================
        if ($company_id !== null) {
            // kalo data partisipan tes belum ada di IDN system, bikin data student & tagihan baru
            if ($participant_idn_system_response['status'] === 'failed') {
                $response = $this->createNewStudentAndBill(
                    $user,
                    $expiry_date,
                    $due_date,
                    $active_date,
                    $merchant_name,
                    $amount,
                    $test_name,
                    $batch_id
                );

                if ($response['status'] === 'success') {
                    Log::info('pembelian test berhasil');

                    $virtual_account_response = $this->checkPaymentMethod($user->code, $payment_method);

                    $invoice_metadata = new CreateInvoice(
                        $expiry_date,
                        $due_date,
                        $active_date,
                        $amount,
                        "Beli $test_name",
                        $batch_id,
                        $payment_method,
                        $virtual_account_response['data']['va_number'],
                        $response['data']['data']['bill_component_list'][0]
                    );
                    $new_invoice = $this->createInvoice($invoice_metadata);

                    return (object) [
                        'status' => 'success',
                        'message' => "$test_name berhasil dibeli",
                        'invoice_id' => $new_invoice->id,
                    ];
                }

                if ($response['status'] === 'failed') {
                    Log::error('pembelian test tidak berhasil', [
                        'data' => $response['data'],
                    ]);

                    return (object) [
                        'status' => 'failed',
                        'message' => "$test_name gagal dibeli",
                        'data' => $response['data'],
                    ];
                }
            }

            // kalo data partisipan tes sudah ada di IDN system, bikin tagihan baru aja.
            if ($participant_idn_system_response['status'] === 'success') {
                $response = $this->createNewBill(
                    $user,
                    $expiry_date,
                    $due_date,
                    $active_date,
                    $merchant_name,
                    $amount,
                    $test_name,
                    $batch_id
                );

                if ($response['status'] === 'success') {
                    Log::info('pembelian test berhasil');

                    $virtual_account_response = $this->checkPaymentMethod($user->code, $payment_method);

                    $invoice_metadata = new CreateInvoice(
                        $expiry_date,
                        $due_date,
                        $active_date,
                        $amount,
                        "Beli $test_name",
                        $batch_id,
                        $payment_method,
                        $virtual_account_response['data']['va_number'],
                        $response['data']['data']
                    );
                    $new_invoice = $this->createInvoice($invoice_metadata);

                    return (object) [
                        'status' => 'success',
                        'message' => "$test_name berhasil dibeli",
                        'invoice_id' => $new_invoice->id,
                    ];
                }

                if ($response['status'] === 'failed') {
                    Log::error('pembelian test tidak berhasil', [
                        'data' => $response['data'],
                    ]);

                    return (object) [
                        'status' => 'failed',
                        'message' => "$test_name gagal dibeli",
                        'data' => $response['data'],
                    ];
                }
            }
        }

        // ================ UNTUK USER B2C ================
        if ($company_id === null) {
            // kalo data partisipan tes belum ada di IDN system, bikin data student & tagihan baru
            if ($participant_idn_system_response['status'] === 'failed') {
                $this->createNewStudentAndBill(
                    $user,
                    $expiry_date,
                    $due_date,
                    $active_date,
                    $merchant_name,
                    $amount,
                    $test_name,
                    $batch_id
                );
                if ($response['status'] === 'success') {
                    Log::info('pembelian test berhasil');

                    $virtual_account_response = $this->checkPaymentMethod($user->code, $payment_method);

                    $invoice_metadata = new CreateInvoice(
                        $expiry_date,
                        $due_date,
                        $active_date,
                        $amount,
                        "Beli $test_name",
                        $batch_id,
                        $payment_method,
                        $virtual_account_response['data']['va_number'],
                        $response['data']['data']['bill_component_list'][0]
                    );
                    $new_invoice = $this->createInvoice($invoice_metadata);

                    return (object) [
                        'status' => 'success',
                        'message' => "$test_name berhasil dibeli",
                        'invoice_id' => $new_invoice->id,
                    ];
                }

                if ($response['status'] === 'failed') {
                    Log::error('pembelian test tidak berhasil', [
                        'data' => $response['data'],
                    ]);

                    return (object) [
                        'status' => 'failed',
                        'message' => "$test_name gagal dibeli",
                        'data' => $response['data'],
                    ];
                }
            }

            // kalo data partisipan tes sudah ada di IDN system, bikin tagihan baru aja.
            if ($participant_idn_system_response['status'] === 'success') {
                $this->createNewBill(
                    $user,
                    $expiry_date,
                    $due_date,
                    $active_date,
                    $merchant_name,
                    $amount,
                    $test_name,
                    $batch_id
                );

                if ($response['status'] === 'success') {
                    Log::info('pembelian test berhasil');

                    $virtual_account_response = $this->checkPaymentMethod($user->code, $payment_method);

                    $invoice_metadata = new CreateInvoice(
                        $expiry_date,
                        $due_date,
                        $active_date,
                        $amount,
                        "Beli $test_name",
                        $batch_id,
                        $payment_method,
                        $virtual_account_response['data']['va_number'],
                        $response['data']['data']
                    );
                    $new_invoice = $this->createInvoice($invoice_metadata);

                    return (object) [
                        'status' => 'success',
                        'message' => "$test_name berhasil dibeli",
                        'invoice_id' => $new_invoice->id,
                    ];
                }

                if ($response['status'] === 'failed') {
                    Log::error('pembelian test tidak berhasil', [
                        'data' => $response['data'],
                    ]);

                    return (object) [
                        'status' => 'failed',
                        'message' => "$test_name gagal dibeli",
                        'data' => $response['data'],
                    ];
                }
            }
        }
    }

    public function createNewStudentAndBill(
        $user,
        $expiry_date,
        $due_date,
        $active_date,
        $merchant_name,
        $amount,
        $test_name,
        $batch_id
    ): array|string {
        try {
            $response = Http::withBasicAuth(
                env('BILLER_USERNAME'),
                $this->randomizeService->getBillerPasswordHash()
            )->post(env('BILLER_URL') . '/bill/checkout', [
                'name' => $user->name,
                'bill_key_value' => $user->code,
                'bill_upload_list' => [
                    (object) [
                        'account_code' => $merchant_name,
                        'bill_component_name' => "Beli $test_name",
                        'expiry_date' => $expiry_date,
                        'due_date' => $due_date,
                        'active_date' => $active_date,
                        'amount' => $amount,
                        'batch_id' => $batch_id,
                    ],
                ],
            ]);

            if ($response->successful()) {
                return [
                    'status' => 'success',
                    'message' => 'Tes berhasil dibeli.',
                    'data' => $response->json(),
                ];
            }

            if ($response->failed()) {
                return [
                    'status' => 'failed',
                    'message' => 'Terjadi kesalahan saat membeli Tes.',
                    'data' => $response->json(),
                ];
            }
        } catch (\Exception $e) {
            Log::error('ada yang salah dari proses pembuatan bill dan student');
            return $e->getMessage();
        }
    }

    public function createNewBill(
        $user,
        $expiry_date,
        $due_date,
        $active_date,
        $merchant_name,
        $amount,
        $test_name,
        $batch_id
    ): array|string {
        try {
            $response = Http::withBasicAuth(
                env('BILLER_USERNAME'),
                $this->randomizeService->getBillerPasswordHash()
            )->post(env('BILLER_URL') . '/bill_component', [
                'create_by' => $user->name,
                'biller_code' => env('BILLER_USERNAME'),
                'bill_key' => $user->code,
                'account_code' => $merchant_name,
                'bill_component_name' => "Beli $test_name",
                'expiry_date' => $expiry_date,
                'due_date' => $due_date,
                'active_date' => $active_date,
                'amount' => $amount,
                'batch_id' => $batch_id,
            ]);

            if ($response->successful()) {
                return [
                    'status' => 'success',
                    'message' => 'Tes berhasil dibeli.',
                    'data' => $response->json(),
                ];
            }

            if ($response->failed()) {
                return [
                    'status' => 'failed',
                    'message' => 'Terjadi kesalahan saat membeli Tes.',
                    'data' => $response->json(),
                ];
            }
        } catch (\Exception $e) {
            Log::error('ada yang salah dari proses pembuatan bill');
            return $e->getMessage();
        }
    }

    public function checkBill($user_code): array|string
    {
        try {
            $response = Http::withBasicAuth(
                env('BILLER_USERNAME'),
                $this->randomizeService->getBillerPasswordHash()
            )->get(env('BILLER_URL') . '/bill/?bill_key=' . $user_code);

            if ($response->successful()) {
                return [
                    'status' => 'success',
                    'message' => 'Berhasil menemukan partisipan Tes',
                    'data' => $response->json(),
                ];
            }

            if ($response->failed()) {
                return [
                    'status' => 'failed',
                    'message' => 'Gagal menemukan partisipan Tes.',
                    'data' => $response->json(),
                ];
            }
        } catch (\Exception $e) {
            Log::error('ada yang salah dari pencarian partisipan Tes');
            return $e->getMessage();
        }
    }

    public function checkPaymentMethod(string $bill_key, string $payment_method): array|string
    {
        try {
            $response = Http::withBasicAuth(
                env('BILLER_USERNAME'),
                $this->randomizeService->getBillerPasswordHash()
            )->get(
                env('BILLER_URL') . '/payment_method/?biller_code=' . env('BILLER_USERNAME') . '&bill_key=' . $bill_key
            );

            if ($response->successful()) {
                $payment_method_response = $response->json()['data'];
                $payment_method_target = array_values(
                    array_filter($payment_method_response, function ($item) use ($payment_method) {
                        return $item['merchant_Label'] === strtolower($payment_method);
                    })
                )[0];

                return [
                    'status' => 'success',
                    'message' => 'Berhasil menemukan metode pembayaran untuk partisipan Tes',
                    'data' => $payment_method_target,
                ];
            }

            if ($response->failed()) {
                return [
                    'status' => 'failed',
                    'message' => 'Gagal menemukan metode pembayaran untuk partisipan Tes.',
                    'data' => $response->json(),
                ];
            }
        } catch (\Exception $e) {
            Log::error('ada yang salah dari pencarian metode pembayaran partisipan Tes');
            return $e->getMessage();
        }
    }

    // public function checkCurrentPaymentStatus(
    //     $user,
    // $bill_key
    // ): array|string {
    //     try {
    //         $response = Http::withBasicAuth(
    //             env('BILLER_USERNAME'),
    //             $this->randomizeService->getBillerPasswordHash()
    //         )->post(env('BILLER_URL') . '/bill/checkout', [
    //             'name' => $user->name,
    //             'bill_key_value' => $user->code,
    //             'bill_upload_list' => [
    //                 (object) [
    //                     'account_code' => $merchant_name,
    //                     'bill_component_name' => "Beli $test_name",
    //                     'expiry_date' => $expiry_date,
    //                     'due_date' => $due_date,
    //                     'active_date' => $active_date,
    //                     'amount' => $amount,
    //                 ],
    //             ],
    //         ]);

    //         if ($response->successful()) {
    //             return [
    //                 'status' => 'success',
    //                 'message' => 'Tes berhasil dibeli.',
    //                 'data' => $response->json(),
    //             ];
    //         }

    //         if ($response->failed()) {
    //             return [
    //                 'status' => 'failed',
    //                 'message' => 'Terjadi kesalahan saat membeli Tes.',
    //                 'data' => $response->json(),
    //             ];
    //         }
    //     } catch (\Exception $e) {
    //         Log::error('ada yang salah dari proses pembuatan bill dan student');
    //         return $e->getMessage();
    //     }
    // }

    public function generateInvoiceCode(): string
    {
        $date = date('m/d');

        $latest_code = Invoice::query()
            ->whereLike('transaction_number', '%' . 'INV' . '%')
            ->latest('id')
            ->value('transaction_number');

        if ($latest_code) {
            $number = explode('/', $latest_code)[1];
            $incremental_number = str_pad($number + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $incremental_number = '0001';
        }

        return 'INV' . '/' . $incremental_number . '/' . $date;
    }

    public function generateTransactionCode(): string
    {
        $latest_code = Invoice::query()
            ->whereLike('transaction_code', '%' . 'TRX' . '%')
            ->latest('id')
            ->value('transaction_code');

        if ($latest_code) {
            $number = (int) substr($latest_code, 4);
            $incremental_number = str_pad($number + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $incremental_number = '0001';
        }

        return 'TRX' . $incremental_number . $this->randomizeService->setVoucherCode(3);
    }

    public function createInvoice(CreateInvoice $invoice)
    {
        $new_invoice = Invoice::query()->create([
            'transaction_code' => $this->generateTransactionCode(),
            'transaction_number' => $this->generateInvoiceCode(),
            'expired_at' => $invoice->expired_at,
            'due_date' => $invoice->due_date,
            'active_date' => $invoice->active_date,
            'amount' => $invoice->amount,
            'description' => $invoice->description,
            'batch_id' => $invoice->batch_id,
            'payment_method' => $invoice->payment_method,
            'virtual_account' => $invoice->virtual_account,
            'bill_id' => $invoice->bill_id,
            'created_by' => Auth::user()->name,
        ]);

        return $new_invoice;
    }

    public function getAllCompanyPurchasedTest($payment_status = null, $query_params = null)
    {
        $company_id = Auth::user()->company_id;
        $user_name = Auth::user()->name;
        $company_name = Auth::user()->companies->name;

        $purchased_test_query = CompanyPurchasedTest::with([
            'purchasedTest.scheduledTests.companies',
            'testPayments.invoice',
        ])
            ->whereHas('purchasedTest', function ($query) use ($query_params, $payment_status) {
                if ($query_params) {
                    $query->whereLike('name', '%' . $query_params . '%');
                }
            })
            ->whereHas('testPayments.invoice', function ($query) use ($payment_status) {
                if ($payment_status) {
                    $query->where('status', $payment_status);
                }
            })
            ->where('company_id', $company_id)
            ->orderBy('created_at', 'desc')
            ->get();

        $my_test = $purchased_test_query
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
                    'is_favorite' =>
                        $purchased_test->purchasedTest->scheduledTests
                            ->first()
                            ->companies()
                            ->firstWhere('company_id', $company_id) === null
                            ? false
                            : $purchased_test->purchasedTest->scheduledTests
                                ->first()
                                ->companies()
                                ->firstWhere('company_id', $company_id)->pivot->is_favorite,
                    'subtests' => array_map(function ($subtest) {
                        return (object) [
                            'id' => $subtest['id'],
                            'name' => $subtest['title'],
                        ];
                    }, $purchased_test->subtests),
                    'user_name' => $user_name,
                    'company_name' => $company_name,
                    'transaction_code' => $purchased_test->testPayments->pluck('invoice')->first()->transaction_code,
                    'transaction_number' => $purchased_test->testPayments->pluck('invoice')->first()
                        ->transaction_number,
                    'transaction_date' => $purchased_test->testPayments->pluck('invoice')->first()->active_date,
                    'quantity' => $purchased_test->purchasedTest->quantity,
                    'basic_price' => $purchased_test->purchasedTest->total_price,
                    'amount' => $purchased_test->testPayments->pluck('invoice')->first()->amount,
                    'payment_method' => $purchased_test->testPayments->pluck('payment_method')->first(),
                    'payment_date' => $purchased_test->testPayments->pluck('payment_date')->first(),
                    'status' => $purchased_test->testPayments->pluck('invoice')->first()->status,
                ]
            )
            ->all();

        return $my_test;
    }

    public function getLatestCompanyPurchasedTest()
    {
        $company_id = Auth::user()->company_id;
        $user_name = Auth::user()->name;
        $company_name = Auth::user()->companies->name;

        $purchased_test_query = CompanyPurchasedTest::with([
            'purchasedTest.scheduledTests.companies',
            'testPayments.invoice',
        ])
            ->where('company_id', $company_id)
            ->latest()
            ->first();

        if ($purchased_test_query !== null) {
            $my_test = (object) [
                'id' => $purchased_test_query->app_id,
                'name' => $purchased_test_query->purchasedTest->name,
                'code' => $purchased_test_query->purchasedTest->code,
                'thumbnail' => $purchased_test_query->purchasedTest->thumbnail,
                'description' => $purchased_test_query->purchasedTest->description,
                'start_time' => $purchased_test_query->start_date,
                'end_time' => $purchased_test_query->end_date,
                'shift' => $purchased_test_query->purchasedTest->shift,
                'duration' => $purchased_test_query->purchasedTest->duration,
                'subtests' => array_map(function ($subtest) {
                    return (object) [
                        'id' => $subtest['id'],
                        'name' => $subtest['title'],
                    ];
                }, $purchased_test_query->subtests),
                'user_name' => $user_name,
                'company_name' => $company_name,
            ];

            if (!empty($purchased_test_query->purchasedTest->scheduledTests->all())) {
                $my_test->is_favorite =
                    $purchased_test_query->purchasedTest->scheduledTests
                        ->first()
                        ->companies()
                        ->firstWhere('company_id', $company_id) === null
                        ? false
                        : $purchased_test_query->purchasedTest->scheduledTests
                            ->first()
                            ->companies()
                            ->firstWhere('company_id', $company_id)->pivot->is_favorite;
            } else {
                $my_test->is_favorite = null;
            }

            if (!empty($purchased_test_query->testPayments->all())) {
                $my_test->transaction_date = $purchased_test_query->testPayments
                    ->pluck('invoice')
                    ->first()->active_date;
                $my_test->transaction_code = $purchased_test_query->testPayments
                    ->pluck('invoice')
                    ->first()->transaction_code;
                $my_test->transaction_number = $purchased_test_query->testPayments
                    ->pluck('invoice')
                    ->first()->transaction_number;
                $my_test->basic_price = $purchased_test_query->purchasedTest->total_price;
                $my_test->quantity = $purchased_test_query->purchasedTest->quantity;
                $my_test->amount = $purchased_test_query->testPayments->pluck('invoice')->first()->amount;
                $my_test->payment_method = $purchased_test_query->testPayments->first()->payment_method;
                $my_test->status = $purchased_test_query->testPayments->pluck('invoice')->first()->status;
            } else {
                $my_test->payment_detail = null;
            }

            return $my_test;
        }

        return null;
    }
}
