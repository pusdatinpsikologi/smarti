<?php

namespace App\Http\Middleware;

use App\Models\PurchasedTest;
use App\Services\TestPaymentService;
use Closure;
use DateTime;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckTestPayment
{

    public function __construct(protected TestPaymentService $testPaymentService) {}

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        $user_id = $user->id;
        $user_email = $user->email;
        $user_name = $user->name;
        $company_id = $user->company_id;

        if ($company_id !== null) { //B2B OR Practitioner OR B2B User
            $test = PurchasedTest::with(['users', 'invoices'])
                ->whereHas('users.companies', function ($query) use ($company_id, $user_id) {
                    $query->where('company_id', $company_id)->where('user_id', $user_id);
                })
                ->whereHas('invoices', function ($query) {
                    $query->where('status', 'provisioned');
                })
                ->where('start_date', '<', new DateTime('now', new DateTimeZone('Asia/Jakarta')))
                ->get();


            if ($test->isNotEmpty()) {
                $bill_id = [];
                $test->each(function ($purchased_test) use ($user_email, &$bill_id) {
                    $invoice = $purchased_test->invoices()->latest('id')->first();
                    if ($invoice->bill_id !== null) {
                        $bill_id[] = $invoice->bill_id;
                    }

                    $purchased_test->update(['status' => 'expired', 'updated_by' => $user_email]);
                    $invoice->status = 'deleted';
                    $invoice->updated_by = $user_email;
                    $invoice->save();
                });

                if (!empty($bill_id)) {
                    $delete_bill_response = $this->testPaymentService->deleteBill($user_name, $bill_id);

                    if ($delete_bill_response->status === 'success') {
                        Log::info($delete_bill_response->message);
                    }

                    if ($delete_bill_response->status === 'failed') {
                        Log::error($delete_bill_response->message);
                    }
                }
            }
        }

        if ($company_id === null) { // B2C
            $test = PurchasedTest::with(['users', 'invoices'])
                ->whereHas('users', function ($query) use ($user_id) {
                    $query->where('user_id', $user_id);
                })
                ->whereHas('invoices', function ($query) {
                    $query->where('status', 'provisioned');
                })
                ->where('start_date', '<', new DateTime('now', new DateTimeZone('Asia/Jakarta')))
                ->get();

            if ($test->isNotEmpty()) {
                $bill_id = [];
                $test->each(function ($purchased_test) use ($user_email, &$bill_id) {
                    $invoice = $purchased_test->invoices()->latest('id')->first();
                    if ($invoice->bill_id !== null) {
                        $bill_id[] = $invoice->bill_id;
                    }

                    $purchased_test->update(['status' => 'expired', 'updated_by' => $user_email]);
                    $invoice->status = 'deleted';
                    $invoice->updated_by = $user_email;
                    $invoice->save();
                });

                if (!empty($bill_id)) {
                    $delete_bill_response = $this->testPaymentService->deleteBill($user_name, $bill_id);

                    if ($delete_bill_response->status === 'success') {
                        Log::info($delete_bill_response->message);
                    }

                    if ($delete_bill_response->status === 'failed') {
                        Log::error($delete_bill_response->message);
                    }
                }
            }
        }

        return $next($request);
    }
}
