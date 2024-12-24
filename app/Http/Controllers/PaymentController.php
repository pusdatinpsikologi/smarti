<?php

namespace App\Http\Controllers;

use App\Models\TestPayment;
use App\Services\RandomizeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    private $randomizeService;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->randomizeService = new RandomizeService();
    }

    public function callme(Request $request): JsonResponse
    {
        $callback_signature = $request->header('X-IDN-CS');

        $value = env('BILLER_USERNAME') . ':' . $request->input('ref_number');
        $key = hash('sha256', env('BILLER_PASSWORD'));
        $calculated_signature = hash_hmac('sha256', $value, $key);

        if (!hash_equals($callback_signature, $calculated_signature)) {
            Log::error('callback failed', [
                'data' => $request->all(),
            ]);
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        Log::info('callback success', [
            'data' => $request->all(),
        ]);

        $new_payment = $this->createPaymentRecord($request);

        if ($new_payment) {
            return response()->json(['message' => 'Callback success'], 200);
        }
    }

    public function createPaymentRecord(Request $request)
    {
        $new_payment_record = TestPayment::query()->create([
            'transaction_id' => $request->input('bill_component_list.0.bill_component_id'),
            'transaction_date' => $request->input('bill_component_list.0.active_date'),
            'payment_method' => 'BCA',
            'amount' => $request->input('bill_component_list.0.amount_paid'),
            'payment_date' => $request->input('paid_date'),
            'created_by' => $request->input('bill_name'),
        ]);

        return $new_payment_record;
    }
}
