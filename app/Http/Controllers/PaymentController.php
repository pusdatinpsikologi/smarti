<?php

namespace App\Http\Controllers;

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
        $key = $this->randomizeService->getBillerPasswordHash();
        $calculated_signature = hash_hmac('sha256', $value, $key);

        if (!hash_equals($callback_signature, $callback_signature)) {
            Log::error('callback failed', [
                'data' => $request->all(),
            ]);
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        Log::info('callback success', [
            'data' => $request->all(),
        ]);
        return response()->json(['message' => 'Callback success'], 200);
    }
}
