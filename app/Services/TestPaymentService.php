<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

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

    public function buyScheduledTest($amount): void
    {
        $user = Auth::user();
        $company_id = $user->company_id;

        $active_date = $this->dateService->getFormattedDateWithTimezone('now', 'Y-m-d\TH:i:s\Z');
        $expiry_date = $this->dateService->getFormattedDateWithTimezone('+1 year', 'Y-m-d\T00:00:00\Z');
        $due_date = $this->dateService->getFormattedDateWithTimezone('+1 day', 'Y-m-d\TH:i:s\Z');

        if ($company_id !== null) {
            $company = Company::with('purchasedTests')->find($company_id);
            $company_purchased_test = $company->purchasedTests->first();

            if ($company_purchased_test !== null) {
                $response = $this->createNewStudentAndBill($user, $expiry_date, $due_date, $active_date, $amount);
                if ($response['status'] === 'success') {
                    dd('pembelian tes sukses');
                }
            }

            if ($company_purchased_test !== null) {
                $this->createNewBill($user, $expiry_date, $due_date, $active_date, $amount);
                if ($response['status'] === 'success') {
                    dd('pembelian tes sukses');
                }
            }
        }

        if ($company_id === null) {
            $user = User::with('purchasedTests')->find($user->id);
            $user_purchased_test = $user->purchasedTests->first();

            if ($user_purchased_test === null) {
                $this->createNewStudentAndBill($user, $expiry_date, $due_date, $active_date, $amount);
                if ($response['status'] === 'success') {
                    dd('pembelian tes sukses');
                }
            }

            if ($user_purchased_test !== null) {
                $this->createNewBill($user, $expiry_date, $due_date, $active_date, $amount);
                if ($response['status'] === 'success') {
                    dd('pembelian tes sukses');
                }
            }
        }
    }

    public function createNewStudentAndBill($user, $expiry_date, $due_date, $active_date, $amount): array|string
    {
        try {
            $response = Http::withBasicAuth(env('BILLER_USERNAME'), env('BILLER_PASSWORD'))->post(
                env('BILLER_URL') . '/bill/checkout',
                [
                    'name' => $user->name,
                    'bill_key_value' => $user->code,
                    'biller_code' => env('BILLER_USERNAME'),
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
            return $e->getMessage();
        }
    }

    public function createNewBill($user, $expiry_date, $due_date, $active_date, $amount): array|string
    {
        try {
            $response = Http::withBasicAuth(env('BILLER_USERNAME'), env('BILLER_PASSWORD'))->post(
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
            return $e->getMessage();
        }
    }
}
