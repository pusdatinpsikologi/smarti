<?php

namespace App\Services;

use App\Models\CompanyPurchasedTest;
use App\Models\PurchasedTestUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TestPaymentService
{
    private $dateService;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->dateService = new DateService();
    }

    public function buyScheduledTest($amount)
    {
        $user = Auth::user();
        $company_id = $user->company_id;

        $active_date = $this->dateService->getFormattedDateWithTimezone('now', 'Y-m-d\TH:i:s\Z');
        $expiry_date = $this->dateService->getFormattedDateWithTimezone('+1 year', 'Y-m-d\T00:00:00\Z');
        $due_date = $this->dateService->getFormattedDateWithTimezone('+1 day', 'Y-m-d\TH:i:s\Z');

        if ($company_id !== null) {
            $company = CompanyPurchasedTest::with('testPayments')->where('company_id', $company_id)->first();
            $company_purchased_test = $company->testPayments->first();

            if ($company_purchased_test === null) {
                $response = $this->createNewStudentAndBill($user, $expiry_date, $due_date, $active_date, $amount);
                if ($response['status'] === 'success') {
                    Log::info('pembelian test berhasil');
                }

                if ($response['status'] === 'failed') {
                    Log::error('pembelian test tidak berhasil', [
                        'data' => $response['data'],
                    ]);
                }
            }

            if ($company_purchased_test !== null) {
                $this->createNewBill($user, $expiry_date, $due_date, $active_date, $amount);
                if ($response['status'] === 'success') {
                    Log::info('pembelian test berhasil');
                }

                if ($response['status'] === 'failed') {
                    Log::error('pembelian test tidak berhasil', [
                        'data' => $response['data'],
                    ]);
                }
            }
        }

        if ($company_id === null) {
            $user = PurchasedTestUser::with('testPayments')
                ->where('user_id', $user->id)
                ->first();
            $user_purchased_test = $user->testPayments->first();

            if ($user_purchased_test === null) {
                $this->createNewStudentAndBill($user, $expiry_date, $due_date, $active_date, $amount);
                if ($response['status'] === 'success') {
                    Log::info('pembelian test berhasil');
                }

                if ($response['status'] === 'failed') {
                    Log::error('pembelian test tidak berhasil', [
                        'data' => $response['data'],
                    ]);
                }
            }

            if ($user_purchased_test !== null) {
                $this->createNewBill($user, $expiry_date, $due_date, $active_date, $amount);
                if ($response['status'] === 'success') {
                    Log::info('pembelian test berhasil');
                }

                if ($response['status'] === 'failed') {
                    Log::error('pembelian test tidak berhasil', [
                        'data' => $response['data'],
                    ]);
                }
            }
        }
    }

    public function createNewStudentAndBill($user, $expiry_date, $due_date, $active_date, $amount): array|string
    {
        try {
            $hashed_password = hash('sha256', env('BILLER_PASSWORD'));
            $current_date = date('Ymd');
            $full_hashed_password = hash('sha256', $hashed_password . $current_date);

            $response = Http::withBasicAuth(env('BILLER_USERNAME'), $full_hashed_password)->post(
                env('BILLER_URL') . '/bill/checkout',
                [
                    'name' => $user->name,
                    'bill_key_value' => $user->code,
                    'bill_upload_list' => [
                        (object) [
                            'account_code' => 'BCA',
                            'bill_component_name' => 'Beli Tes Psikologi',
                            'expiry_date' => $expiry_date,
                            'due_date' => $due_date,
                            'active_date' => $active_date,
                            'amount' => $amount,
                        ],
                    ],
                ]
            );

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

    public function createNewBill($user, $expiry_date, $due_date, $active_date, $amount): array|string
    {
        try {
            $hashed_password = hash('sha256', env('BILLER_PASSWORD'));
            $current_date = date('Ymd');
            $full_hashed_password = hash('sha256', $hashed_password . $current_date);

            $response = Http::withBasicAuth(env('BILLER_USERNAME'), $full_hashed_password)->post(
                env('BILLER_URL') . '/bill_component',
                [
                    'create_by' => $user->name,
                    'biller_code' => env('BILLER_USERNAME'),
                    'bill_key' => $user->code,
                    'account_code' => 'BCA',
                    'bill_component_name' => 'Beli Tes Psikologi',
                    'expiry_date' => $expiry_date,
                    'due_date' => $due_date,
                    'active_date' => $active_date,
                    'amount' => $amount,
                ]
            );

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
}
