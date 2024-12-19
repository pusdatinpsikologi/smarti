<?php

namespace App\Services;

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

    public function buyScheduledTest(): array|string
    {
        $user = Auth::user();

        $active_date = $this->dateService->getFormattedDateWithTimezone('now', 'Y-m-d\TH:i:s\Z');
        $expiry_date = $this->dateService->getFormattedDateWithTimezone('+1 year', 'Y-m-d\T00:00:00\Z');
        $due_date = $this->dateService->getFormattedDateWithTimezone('+1 hour', 'Y-m-d\TH:i:s\Z');

        try {
            $response = Http::withBasicAuth(env('BILLER_USERNAME'), env('BILLER_PASSWORD'))->post(env('BILLER_URL'), [
                'create_by' => $user->name,
                'biller_code' => env('BILLER_USERNAME'),
                'biller_key' => $user->code,
                'account_code' => 'BCA',
                'bill_component_name' => 'Beli Tes',
                'active_date' => $active_date,
                'due_date' => $due_date,
                'expiry_date' => $expiry_date,
            ]);

            if ($response->successful()) {
                return [
                    'status' => 'success',
                    'message' => 'Tes berhasil dibeli.',
                    'data' => $response->json(),
                ];
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}
