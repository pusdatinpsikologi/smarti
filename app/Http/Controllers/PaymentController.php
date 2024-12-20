<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function callme(Request $request)
    {
        $callback_signature = $request->header('X-IDN-CS');

        $value = env('BILLER_USERNAME') . ':' . $request->input('ref_number');
        $key = env('BILLER_PASSWORD');
        $calculated_signature = hash_hmac('sha256', $value, $key);

        if (!hash_equals($callback_signature, $callback_signature)) {
            Log::error('callback failed', $request->all());
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        Log::info('callback success', $request->all());
        return response()->json(['message' => 'Callback success'], 200);
    }
}
