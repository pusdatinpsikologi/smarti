<?php

namespace App\Services;

use App\DTO\Invoices\CreateInvoice;
use App\DTO\Invoices\CreateInvoiceOffline;
use App\Models\Invoice;
use App\Models\PurchasedTest;
use App\Models\ScheduledTest;
use App\Models\TestPackage;
use App\Models\TestPayment;
use App\Models\User;
use App\Models\Voucher;
use DateTime;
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

        $active_date = $this->dateService->getFormattedDateWithTimezone('now', 'Y-m-d\T00:00:00\Z');
        $expiry_date = $this->dateService->getFormattedDateWithTimezone('+1 year', 'Y-m-d\T23:59:59\Z');
        $due_date = $this->dateService->getFormattedDateWithTimezone('+1 day', 'Y-m-d\T23:59:59\Z');
        $batch_id = $this->randomizeService->setRandomCharacter();

        $participant_idn_system_response = $this->checkBill($user->code);

        // kalo data partisipan tes belum ada di IDN system, bikin data student & tagihan baru
        if ($participant_idn_system_response['status'] === 'failed') {
            $new_student_and_bill_response_user = $this->createNewStudentAndBill(
                $user,
                $expiry_date,
                $due_date,
                $active_date,
                $merchant_name,
                $amount,
                $test_name,
                $batch_id
            );

            if ($new_student_and_bill_response_user['status'] === 'success') {
                Log::info('pembelian test berhasil');

                $virtual_account_response = $this->checkPaymentMethod($user->code, $payment_method);

                $invoice_metadata = new CreateInvoice(
                    $expiry_date,
                    $due_date,
                    $active_date,
                    $amount,
                    "Beli $test_name",
                    'checkout',
                    $payment_method,
                    $virtual_account_response['data']['va_number'],
                    $new_student_and_bill_response_user['data']['data']['bill_component_list'][0],
                    $virtual_account_response['data']['merchant_admin_fee'],
                );
                $new_invoice = $this->createInvoice($invoice_metadata);

                return (object) [
                    'status' => 'success',
                    'message' => "$test_name berhasil dibeli",
                    'invoice_id' => $new_invoice->id,
                ];
            }

            if ($new_student_and_bill_response_user['status'] === 'failed') {
                Log::error('pembelian test tidak berhasil', [
                    'data' => $new_student_and_bill_response_user['data'],
                ]);

                return (object) [
                    'status' => 'failed',
                    'message' => "$test_name gagal dibeli",
                    'data' => $new_student_and_bill_response_user['data'],
                ];
            }
        }

        // kalo data partisipan tes sudah ada di IDN system, bikin tagihan baru aja.
        if ($participant_idn_system_response['status'] === 'success') {
            $new_bill_response_user = $this->createNewBill(
                $user,
                $expiry_date,
                $due_date,
                $active_date,
                $merchant_name,
                $amount,
                $test_name,
                $batch_id
            );

            if ($new_bill_response_user['status'] === 'success') {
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
                    $new_bill_response_user['data']['data'],
                    $virtual_account_response['data']['merchant_admin_fee'],
                );
                $new_invoice = $this->createInvoice($invoice_metadata);

                return (object) [
                    'status' => 'success',
                    'message' => "$test_name berhasil dibeli",
                    'invoice_id' => $new_invoice->id,
                ];
            }

            if ($new_bill_response_user['status'] === 'failed') {
                Log::error('pembelian test tidak berhasil', [
                    'data' => $new_bill_response_user['data'],
                ]);

                return (object) [
                    'status' => 'failed',
                    'message' => "$test_name gagal dibeli",
                    'data' => $new_bill_response_user['data'],
                ];
            }
        }
    }

    public function buyScheduledTestFree(string $test_name)
    {
        $active_date = $this->dateService->getFormattedDateWithTimezone('now', 'Y-m-d\T00:00:00\Z');
        $expiry_date = $this->dateService->getFormattedDateWithTimezone('+1 year', 'Y-m-d\T23:59:59\Z');
        $due_date = $this->dateService->getFormattedDateWithTimezone('+1 day', 'Y-m-d\T23:59:59\Z');

        $invoice_metadata = new CreateInvoice(
            $expiry_date,
            $due_date,
            $active_date,
            0,
            "Beli $test_name",
            '-',
            '-',
            '-',
            '-',
            0
        );

        $new_invoice = $this->createInvoice($invoice_metadata);

        return (object) [
            'status' => 'success',
            'message' => "$test_name berhasil dibeli",
            'invoice_id' => $new_invoice->id,
        ];
    }

    public function buyScheduledTestManualTransfer(
        $amount,
        $test_name,
    ) {
        $active_date = $this->dateService->getFormattedDateWithTimezone('now', 'Y-m-d\T00:00:00\Z');
        $expiry_date = $this->dateService->getFormattedDateWithTimezone('+1 year', 'Y-m-d\T23:59:59\Z');
        $due_date = $this->dateService->getFormattedDateWithTimezone('+1 day', 'Y-m-d\T23:59:59\Z');

        $invoice_metadata = new CreateInvoice(
            $expiry_date,
            $due_date,
            $active_date,
            $amount,
            "Beli $test_name",
            '-',
            'Transfer/Tunai',
            '-',
            '-',
            0
        );

        $new_invoice = $this->createInvoice($invoice_metadata);

        return (object) [
            'status' => 'success',
            'message' => "$test_name berhasil dibeli",
            'invoice_id' => $new_invoice->id,
        ];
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
                        'account_code' => strtoupper($merchant_name),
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
                'account_code' => strtoupper($merchant_name),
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
                        if ($payment_method === 'BSI') {
                            return $item['merchant_Label'] === 'bsm';
                        }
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

    public function checkCurrentPaymentStatus($user, $batch_id, $account_code): array|string
    {
        try {
            $response = Http::withBasicAuth(
                env('BILLER_USERNAME'),
                $this->randomizeService->getBillerPasswordHash()
            )->get(
                env('BILLER_URL') .
                    '/bill_component/search/bill?bill_key=' .
                    $user->code .
                    '&account_code=' .
                    $account_code .
                    '&batch_id=' .
                    $batch_id .
                    '&name=' .
                    $user->name
            );

            if ($response->successful()) {
                return $response->json();
            }

            if ($response->failed()) {
                return [
                    'status' => 'failed',
                    'message' => 'Status Pembayaran tidak dapat ditemukan',
                    'data' => $response->json(),
                ];
            }
        } catch (\Exception $e) {
            Log::error('ada yang salah dari pengecekkan status pembayaran');
            return $e->getMessage();
        }
    }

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
        return Invoice::query()->create([
            'transaction_code' => $this->generateTransactionCode(),
            'transaction_number' => $this->generateInvoiceCode(),
            'expired_at' => $invoice->expired_at,
            'due_date' => $invoice->due_date,
            'active_date' => $invoice->active_date,
            'amount' => $invoice->amount,
            'description' => $invoice->description,
            'batch_id' => $invoice->batch_id,
            'payment_method' => strtoupper($invoice->payment_method),
            'virtual_account' => $invoice->virtual_account,
            'status' =>  $invoice->amount === 0 ? 'paid' : 'provisioned',
            'bill_id' => $invoice->bill_id,
            'admin_fee' => $invoice->admin_fee,
            'created_by' => Auth::user()->name,
        ]);
    }

    public function getAllCompanyPurchasedTest()
    {
        $company_id = Auth::user()->company_id;
        $user_name = Auth::user()->name;
        $user_id = Auth::user()->id;
        $company_name = Auth::user()->companies->name;

        $test = PurchasedTest::with([
            'users',
            'invoices',
            'testPackages.users',
            'testPayments',
            'scheduledTests.users'
        ])
            ->whereHas('users.companies', function ($query) use ($company_id, $user_id) {
                $query->where('company_id', $company_id)->where('user_id', $user_id);
            })
            ->orderBy('created_at', 'desc')
            ->get();


        if ($test->isNotEmpty()) {
            $list_purchased_test = [];

            foreach ($test->all() as $item) {
                $test_package_parent = $item->testPackages;

                if ($test_package_parent->isNotEmpty()) {
                    $invoice = $item->invoices->first();

                    $test_package = $item->testPackages->first()->users->filter(function ($user) use ($user_id) {
                        return $user->id == $user_id;
                    })->values()->first();

                    if (!isset($list_purchased_test[$invoice->transaction_code])) {
                        $purchased_test_package_user_metadata = (object) [
                            'id' => $test_package?->pivot->app_id,
                            'name' => $test_package_parent->pluck('name')->first(),
                            'code' => null,
                            'thumbnail' => $test_package_parent->pluck('thumbnail')->first(),
                            'description' => $test_package_parent->pluck('description')->first(),
                            'is_favorite' => $test_package?->pivot->is_favorite,
                            'user_name' => $user_name,
                            'company_name' => $company_name,
                            'is_package' => true,
                            'transaction_code' => $invoice->transaction_code,
                            'transaction_number' => $invoice?->transaction_number,
                            'due_date' => $invoice?->due_date,
                            'transaction_date' => $invoice?->active_date,
                            'payment_method' => $invoice?->payment_method,
                            'virtual_account' => $invoice?->virtual_account,
                            'amount' => $invoice?->amount,
                            'status' => $invoice?->status,
                            'quantity' => $item->quantity, // ambil data purchased test
                            'basic_price' => $test_package_parent->pluck('price')->first(),
                            'list_purchased_test' => [],
                        ];

                        if ($item->testPayments->isNotEmpty()) {
                            $purchased_test_package_user_metadata->payment_date = $item->testPayments
                                ->pluck('payment_date')
                                ->last();
                        }
                        $list_purchased_test[$invoice->transaction_code] = $purchased_test_package_user_metadata;
                    }

                    $list_purchased_test[$invoice->transaction_code]->list_purchased_test[] = (object) [
                        'id' => $item->app_id,
                        'name' => $item->name,
                        'code' => $item->code,
                        'thumbnail' => $item->thumbnail,
                        'description' => $item->description,
                        'start_time' => $item->start_date,
                        'end_time' => $item->end_date,
                        'shift' => $item->shift,
                        'duration' => $item->duration,
                        'quantity' => $item->quantity,
                        'subtests' => array_map(function ($subtest) {
                            return (object) [
                                'id' => $subtest['id'],
                                'name' => $subtest['title'],
                            ];
                        }, $item->subtests),
                        'user_name' => $user_name,
                        'company_name' => $company_name,
                        'quantity' => $item->quantity,
                        'basic_price' => $item->total_price,
                    ];
                } else {
                    $purchased_test_invoices = $item->invoices->first();
                    $company_scheduled_test = $item->scheduledTests->first()->users->filter(function ($user) use ($user_id) {
                        return $user->id == $user_id;
                    })->values()->first();


                    $purchased_test_user_metadata = (object) [
                        'id' => $item->app_id,
                        'name' => $item->name,
                        'code' => $item->code,
                        'thumbnail' => $item->thumbnail,
                        'description' => $item->description,
                        'start_time' => $item->start_date,
                        'end_time' => $item->end_date,
                        'shift' => $item->shift,
                        'duration' => $item->duration,
                        'quantity' => $item->quantity,
                        'basic_price' => $item->total_price,
                        'is_favorite' => $company_scheduled_test?->pivot->is_favorite,
                        'subtests' => array_map(function ($subtest) {
                            return (object) [
                                'id' => $subtest['id'],
                                'name' => $subtest['title'],
                            ];
                        }, $item->subtests),
                        'user_name' => $user_name,
                        'company_name' => $company_name,
                        'is_package' => false,
                        'transaction_code' => $purchased_test_invoices?->transaction_code,
                        'transaction_number' => $purchased_test_invoices?->transaction_number,
                        'due_date' => $purchased_test_invoices?->due_date,
                        'transaction_date' => $purchased_test_invoices?->active_date,
                        'payment_method' => $purchased_test_invoices?->payment_method,
                        'virtual_account' => $purchased_test_invoices?->virtual_account,
                        'amount' => $purchased_test_invoices?->amount,
                        'status' => $purchased_test_invoices?->status,
                    ];

                    if ($item->testPayments->isNotEmpty()) {
                        $purchased_test_user_metadata->payment_date = $item->testPayments
                            ->pluck('payment_date')
                            ->first();
                    }
                    $list_purchased_test[] = $purchased_test_user_metadata;
                }
            }


            $list_purchased_test = array_values($list_purchased_test);

            return $list_purchased_test;
        } else {
            return [];
        }
    }

    public function getAllPurchasedTestUser()
    {
        $user_id = Auth::user()->id;
        $user_name = Auth::user()->name;

        $purchased_test_query = PurchasedTest::with([
            'users',
            'invoices',
            'testPackages.users',
            'testPayments',
            'scheduledTests.users',
        ])
            ->whereHas('users', function ($query) use ($user_id) {
                $query->where('user_id', $user_id);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        if ($purchased_test_query->isNotEmpty()) {
            $list_purchased_test = [];

            foreach ($purchased_test_query->all() as $item) {
                $test_package_parent = $item->testPackages;

                if ($test_package_parent->isNotEmpty()) {
                    $invoice = $item->invoices->first();

                    $test_package = $item->testPackages->first()->users->filter(function ($user) use ($user_id) {
                        return $user->id == $user_id;
                    })->values()->first();


                    if (!isset($list_purchased_test[$invoice->transaction_code])) {
                        $purchased_test_package_user_metadata = (object) [
                            'id' => $test_package?->pivot->app_id,
                            'name' => $test_package_parent->pluck('name')->first(),
                            'code' => null,
                            'thumbnail' => $test_package_parent->pluck('thumbnail')->first(),
                            'description' => $test_package_parent->pluck('description')->first(),
                            'is_favorite' => $test_package->pivot->is_favorite,
                            'user_name' => $user_name,
                            'company_name' => null,
                            'is_package' => true,
                            'transaction_code' => $invoice?->transaction_code,
                            'transaction_number' => $invoice?->transaction_number,
                            'due_date' => $invoice?->due_date,
                            'transaction_date' => $invoice?->active_date,
                            'payment_method' => $invoice?->payment_method,
                            'virtual_account' => $invoice?->virtual_account,
                            'amount' => $invoice?->amount,
                            'status' => $invoice?->status,
                            'quantity' => $item->quantity, // ambil data purchased test
                            'basic_price' => $test_package_parent->pluck('price')->first(),
                            'list_purchased_test' => [],
                        ];

                        if ($item->testPayments->isNotEmpty()) {
                            $purchased_test_package_user_metadata->payment_date = $item->testPayments
                                ->pluck('payment_date')
                                ->last();
                        }
                        $list_purchased_test[$invoice->transaction_code] = $purchased_test_package_user_metadata;
                    }

                    $list_purchased_test[$invoice->transaction_code]->list_purchased_test[] = (object) [
                        'id' => $item->app_id,
                        'name' => $item->name,
                        'code' => $item->code,
                        'thumbnail' => $item->thumbnail,
                        'description' => $item->description,
                        'start_time' => $item->start_date,
                        'end_time' => $item->end_date,
                        'shift' => $item->shift,
                        'duration' => $item->duration,
                        'quantity' => $item->quantity,
                        'subtests' => array_map(function ($subtest) {
                            return (object) [
                                'id' => $subtest['id'],
                                'name' => $subtest['title'],
                            ];
                        }, $item->subtests),
                        'user_name' => $user_name,
                        'company_name' => null,
                        'quantity' => $item->quantity,
                        'basic_price' => $item->total_price,
                    ];
                } else {
                    $purchased_test_invoices = $item->invoices->first();

                    $user_scheduled_test = $item->scheduledTests->first()->users->filter(function ($user) use ($user_id) {
                        return $user->id == $user_id;
                    })->values()->first();

                    $purchased_test_user_metadata = (object) [
                        'id' => $item->app_id,
                        'name' => $item->name,
                        'code' => $item->code,
                        'thumbnail' => $item->thumbnail,
                        'description' => $item->description,
                        'start_time' => $item->start_date,
                        'end_time' => $item->end_date,
                        'shift' => $item->shift,
                        'duration' => $item->duration,
                        'quantity' => $item->quantity,
                        'basic_price' => $item->total_price,
                        'is_favorite' => $user_scheduled_test->pivot->is_favorite,
                        'subtests' => array_map(function ($subtest) {
                            return (object) [
                                'id' => $subtest['id'],
                                'name' => $subtest['title'],
                            ];
                        }, $item->subtests),
                        'user_name' => $user_name,
                        'company_name' => null,
                        'is_package' => false,
                        'transaction_code' => $purchased_test_invoices?->transaction_code,
                        'transaction_number' => $purchased_test_invoices?->transaction_number,
                        'due_date' => $purchased_test_invoices?->due_date,
                        'transaction_date' => $purchased_test_invoices?->active_date,
                        'payment_method' => $purchased_test_invoices?->payment_method,
                        'virtual_account' => $purchased_test_invoices?->virtual_account,
                        'amount' => $purchased_test_invoices?->amount,
                        'status' => $purchased_test_invoices?->status,
                    ];

                    if ($item->testPayments->isNotEmpty()) {
                        $purchased_test_user_metadata->payment_date = $item->testPayments
                            ->pluck('payment_date')
                            ->first();
                    }
                    $list_purchased_test[] = $purchased_test_user_metadata;
                }
            }

            $list_purchased_test = array_values($list_purchased_test);
            return $list_purchased_test;
        } else {
            return [];
        }
    }

    public function getLatestCompanyPurchasedTest()
    {
        $company_id = Auth::user()->company_id;
        $user_name = Auth::user()->name;
        $user_id = Auth::user()->id;
        $company_name = Auth::user()->companies->name;

        $purchased_test_query = PurchasedTest::with([
            'scheduledTests.users',
            'invoices',
            'testPayments',
        ])
            ->whereHas('users.companies', function ($query) use ($company_id, $user_id) {
                $query->where('company_id', $company_id)->where('user_id', $user_id);
            })
            ->latest('id')
            ->first();



        if ($purchased_test_query !== null) {
            $my_test = (object) [
                'id' => $purchased_test_query->app_id,
                'name' => $purchased_test_query->name,
                'code' => $purchased_test_query->code,
                'thumbnail' => $purchased_test_query->thumbnail,
                'description' => $purchased_test_query->description,
                'start_time' => $purchased_test_query->start_date,
                'end_time' => $purchased_test_query->end_date,
                'shift' => $purchased_test_query->shift,
                'duration' => $purchased_test_query->duration,
                'subtests' => array_map(function ($subtest) {
                    return (object) [
                        'id' => $subtest['id'],
                        'name' => $subtest['title'],
                    ];
                }, $purchased_test_query->subtests),
                'user_name' => $user_name,
                'company_name' => $company_name,
            ];


            $user_scheduled_test = $purchased_test_query->scheduledTests->first()->users->filter(function ($user) use ($user_id) {
                return $user->id == $user_id;
            })->values()->first();


            if ($user_scheduled_test !== null) {
                $my_test->is_favorite = $user_scheduled_test->pivot->is_favorite;
            } else {
                $my_test->is_favorite = false;
            }

            $purchased_test_invoice = $purchased_test_query->invoices->first();

            $my_test->transaction_date = $purchased_test_invoice->active_date;
            $my_test->transaction_code = $purchased_test_invoice->transaction_code;
            $my_test->transaction_number = $purchased_test_invoice->transaction_number;
            $my_test->basic_price = $purchased_test_query->total_price;
            $my_test->quantity = $purchased_test_query->quantity;
            $my_test->amount = $purchased_test_invoice->amount;
            $my_test->payment_method = $purchased_test_invoice->payment_method;
            $my_test->status = $purchased_test_invoice->status;
            $my_test->virtual_account = $purchased_test_invoice->virtual_account;

            return $my_test;
        }

        return null;
    }

    public function createAllInvoiceOfflineForTestPackage(CreateInvoiceOffline $invoice)
    {
        $administrator_name = Auth::user()->name;

        $active_date = new DateTime($invoice->transaction_date);
        $active_date_for_expiry = new DateTime($invoice->transaction_date);
        $active_date_for_due = new DateTime($invoice->transaction_date);

        $expiry_date = $active_date_for_expiry->modify('+1 year');
        $expiry_date = $expiry_date->format('Y-m-d\T23:59:59\Z');

        $due_date = $active_date_for_due->modify('+1 day');
        $due_date = $due_date->format('Y-m-d\T23:59:59\Z');

        $new_invoice = Invoice::query()->create([
            'transaction_code' => $this->generateTransactionCode(),
            'transaction_number' => $invoice->transaction_number,
            'expired_at' => $expiry_date,
            'due_date' => $due_date,
            'active_date' => $active_date->format('Y-m-d\T00:00:00\Z'),
            'amount' => $invoice->amount,
            'description' => "Beli $invoice->test_name",
            'batch_id' => '-',
            'payment_method' =>  '-',
            'virtual_account' => '-',
            'type' =>  'offline',
            'bill_id' => '-',
            'created_by' => $administrator_name,
            'status' => 'provisioned',
            'buyer_name' => $invoice->buyer_name,
        ]);


        foreach ($invoice->scheduled_test_ids as $scheduled_test) {
            $scheduled_test_query = ScheduledTest::with([
                'tests.subtests.measuringInstruments.questions.questionCategories',
                'tests.subtests.measuringInstruments.questions.literatures',
            ])
                ->where('app_id', $scheduled_test->id)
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
                'quantity' => $invoice->quantity,
                'expired_at' => $scheduled_test->end_date,
                'created_by' => $administrator_name,
            ]);

            $new_purchased_test = PurchasedTest::query()->create([
                'name' => $scheduled_test->name,
                'code' => $scheduled_test->code,
                'description' => $scheduled_test->description,
                'type' => $scheduled_test->type,
                'quantity' => $invoice->quantity,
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

            $user_in_company = User::with('companies')->whereHas('companies', function ($query) use ($invoice) {
                $query->where('companies.app_id', $invoice->company_id);
            })->first();

            $new_purchased_test->users()->attach($user_in_company->id, [
                'voucher_code' => $new_vouchers->code,
                'voucher_status' => 'active',
                'subtests' => $subtests,
                'start_date' => $scheduled_test->start_date,
                'end_date' => $scheduled_test->end_date,
                'created_by' => $administrator_name,
            ]);

            $test_package_query = TestPackage::whereCuid($invoice->parent_test_package_id)->first();
            $new_purchased_test->testPackages()->attach($test_package_query->id);
            $new_invoice->purchasedTests()->attach($new_purchased_test->id, ['created_by' => $administrator_name]);
        }

        return $new_invoice;
    }

    public function createInvoiceOfflineForSingleTest(CreateInvoiceOffline $invoice)
    {
        $administrator_name = Auth::user()->name;

        $active_date = new DateTime($invoice->transaction_date);
        $active_date_for_expiry = new DateTime($invoice->transaction_date);
        $active_date_for_due = new DateTime($invoice->transaction_date);

        $expiry_date = $active_date_for_expiry->modify('+1 year');
        $expiry_date = $expiry_date->format('Y-m-d\T23:59:59\Z');

        $due_date = $active_date_for_due->modify('+1 day');
        $due_date = $due_date->format('Y-m-d\T23:59:59\Z');

        $new_invoice = Invoice::query()->create([
            'transaction_code' => $this->generateTransactionCode(),
            'transaction_number' => $invoice->transaction_number,
            'expired_at' => $expiry_date,
            'due_date' => $due_date,
            'active_date' => $active_date->format('Y-m-d\T00:00:00\Z'),
            'amount' => $invoice->amount,
            'description' => "Beli $invoice->test_name",
            'batch_id' => '-',
            'payment_method' =>  '-',
            'virtual_account' => '-',
            'type' =>  'offline',
            'bill_id' => '-',
            'created_by' => $administrator_name,
            'status' => 'provisioned',
            'buyer_name' => $invoice->buyer_name,
        ]);

        $scheduled_test_query = ScheduledTest::with([
            'tests.subtests.measuringInstruments.questions.questionCategories',
            'tests.subtests.measuringInstruments.questions.literatures',
        ])
            ->where('app_id', $invoice->scheduled_test_ids)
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
            'quantity' => $invoice->quantity,
            'expired_at' => $scheduled_test->end_date,
            'created_by' => $administrator_name,
        ]);

        $new_purchased_test = PurchasedTest::query()->create([
            'name' => $scheduled_test->name,
            'code' => $scheduled_test->code,
            'description' => $scheduled_test->description,
            'type' => $scheduled_test->type,
            'quantity' => $invoice->quantity,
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

        $user_in_company = User::with('companies')->whereHas('companies', function ($query) use ($invoice) {
            $query->where('companies.app_id', $invoice->company_id);
        })->first();

        $new_purchased_test->users()->attach($user_in_company->id, [
            'voucher_code' => $new_vouchers->code,
            'voucher_status' => 'active',
            'subtests' => $subtests,
            'start_date' => $scheduled_test->start_date,
            'end_date' => $scheduled_test->end_date,
            'created_by' => $administrator_name,
        ]);

        $new_invoice->purchasedTests()->attach($new_purchased_test->id, ['created_by' => $administrator_name]);

        return $new_invoice;
    }


    public function checkProofOfPayment(string $proof_of_payment)
    {
        if (str_contains($proof_of_payment, 'private')) {
            return $proof_of_payment;
        }

        if ($proof_of_payment !== null) {
            return '/private/invoices/' . $proof_of_payment;
        }

        return null;
    }


    public function updatePaymentStatus(string $invoice_id, string $proof_of_payment)
    {
        $administrator_name = Auth::user()->name;
        $invoice = Invoice::whereCuid($invoice_id)->first();

        if (($invoice->status === 'paid' && $invoice->type === 'offline') || ($invoice->status === 'paid' && $invoice->payment_method === 'TRANSFER/TUNAI')) {
            $invoice->proof_of_payment = $this->checkProofOfPayment($proof_of_payment);
            $invoice->updated_by = $administrator_name;
            $invoice->save();
            return 'all up-to-date';
        }

        $invoice->status = 'paid';
        $invoice->proof_of_payment = $this->checkProofOfPayment($proof_of_payment);
        $invoice->updated_by = $administrator_name;
        $invoice->save();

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

        return $new_payment_record;
    }
}
