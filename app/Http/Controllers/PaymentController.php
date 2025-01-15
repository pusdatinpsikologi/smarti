<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\TestPayment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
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
        $invoice = Invoice::query()
            ->where('bill_id', $request->input('bill_component_list.0.bill_component_id'))
            ->first();

        $new_payment_record = TestPayment::query()->create([
            'ref_number' => $request->input('ref_number'),
            'transaction_id' => $request->input('bill_component_list.0.bill_component_id'),
            'transaction_date' => $request->input('bill_component_list.0.active_date'),
            'payment_method' => $invoice->payment_method,
            'virtual_account_number' => $invoice->virtual_account,
            'amount' => $request->input('bill_component_list.0.amount'),
            'payment_date' => $request->input('paid_date'),
            'created_by' => $request->input('bill_name'),
        ]);

        Log::info('========= bill_component_list =========');
        Log::info($request->input('bill_component_list.0'));
        Log::info($request->input('bill_component_list'));

        Log::info('========= invoice status =========');
        Log::info($invoice);
        Log::info($invoice->status);

        $invoice->status = $request->input('bill_component_list.0.state');
        $invoice->save();

        $new_payment_record->invoice()->associate($invoice);
        $new_payment_record->save();

        if ($invoice->purchased_test_user_id !== null) {
            $new_payment_record->purchasedTestUser()->associate($invoice->purchased_test_user_id);
            $new_payment_record->save();
        }

        if ($invoice->company_purchased_test_id !== null) {
            $new_payment_record->companyPurchasedTest()->associate($invoice->company_purchased_test_id);
            $new_payment_record->save();
        }

        if ($invoice->company_test_package_id !== null) {
            $new_payment_record->companyTestPackage()->associate($invoice->company_test_package_id);
            $new_payment_record->save();
        }

        if ($invoice->package_test_user_id !== null) {
            $new_payment_record->packageTestUser()->associate($invoice->package_test_user_id);
            $new_payment_record->save();
        }

        return $new_payment_record;
    }
}
