<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\PurchasedTestUser;
use App\Models\ScheduledTest;
use App\Services\TestPaymentService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class InvoiceService
{
    private $testPaymentService;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->testPaymentService = new TestPaymentService();
    }

    public function getPurchasedTestItem($invoice)
    {
        if ($invoice->purchasedTests->isEmpty()) {
            return null;
        }

        $list_purchased_test = [];
        foreach ($invoice->purchasedTests as $purchased_test) {
            $test_package_parent = $purchased_test->testPackages;

            if ($test_package_parent->isNotEmpty()) {
                if (!isset($list_purchased_test[$invoice->transaction_code])) {
                    $test_package = (object) [
                        'id' => $test_package_parent->pluck('app_id')->first(),
                        'name' => $test_package_parent->pluck('name')->first(),
                    ];
                    $list_purchased_test[$invoice->transaction_code] = $test_package;
                }
            } else {
                $single_test =  (object) [
                    'id' => $purchased_test->app_id,
                    'name' => $purchased_test->name,
                ];
                $list_purchased_test[] = $single_test;
            }
        }

        $list_purchased_test = array_values($list_purchased_test);

        return $list_purchased_test;
    }

    public function getCompanyName($invoice)
    {
        if ($invoice->purchasedTests->isEmpty()) {
            return null;
        }

        if ($invoice->purchasedTests->isNotEmpty()) {
            foreach ($invoice->purchasedTests as $purchased_test) {
                if ($purchased_test->users->isNotEmpty()) {
                    $user_company = $purchased_test->users->pluck('companies')->first();

                    if ($user_company === null) {
                        return null;
                    }
                    return $purchased_test->users->pluck('companies')->first()->name;
                }
            }
        }
    }

    public function getCompanyCode($invoice)
    {
        if ($invoice->purchasedTests->isEmpty()) {
            return null;
        }

        if ($invoice->purchasedTests->isNotEmpty()) {
            foreach ($invoice->purchasedTests as $purchased_test) {
                if ($purchased_test->users->isNotEmpty()) {
                    $user_company = $purchased_test->users->pluck('companies')->first();

                    if ($user_company === null) {
                        return null;
                    }
                    return $purchased_test->users->pluck('companies')->first()->code;
                }
            }
        }
    }

    public function getPurchasedTestQuantity($invoice)
    {
        if ($invoice->purchasedTests->isEmpty()) {
            return null;
        }

        return  $invoice->purchasedTests->first()->quantity;
    }

    public function getPurchasedTestBasicPrice($invoice)
    {
        if ($invoice->purchasedTests->isEmpty()) {
            return null;
        }

        if ($invoice->purchasedTests->first()->testPackages->isEmpty()) {
            return $invoice->purchasedTests->first()->total_price;
        }
        return $invoice->purchasedTests->first()->testPackages->pluck('price')->first();
    }

    public function getCompanyPurchasedTestItem($invoice, $column_name = 'name')
    {
        if ($invoice->testPayments->last() === null) {
            return null;
        }

        if ($invoice->testPayments->last()->purchasedTestUser === null) {
            return $invoice->testPayments
                ->last()
                ->companyPurchasedTest->purchasedTest->companies->pluck($column_name)
                ->first();
        }
    }

    public function getAllScheduledTest()
    {
        $list_of_scheduled_test = ScheduledTest::all();

        if ($list_of_scheduled_test->isEmpty()) {
            return false;
        }
        return true;
    }

    public function getAllInvoices($page, $offset, $query_params = null, $status = null)
    {
        $list_of_invoice_query = Invoice::with(['testPayments', 'purchasedTests.testPackages', 'purchasedTests.users.companies'])
            ->when($query_params, function ($query) use ($query_params) {
                $query
                    ->whereLike('transaction_number', '%' . $query_params . '%');
            })
            ->when($status, function ($query) use ($status) {
                $query->whereLike('status', '%' . $status . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate($offset, ['*'], 'page', $page);


        $invoice_metadata = collect($list_of_invoice_query->items())
            ->transform(
                fn($invoice) => (object) [
                    'id' => $invoice->app_id,
                    'transaction_number' => $invoice->transaction_number,
                    'transaction_code' => $invoice->transaction_code,
                    'purchased_test_item' => $this->getPurchasedTestItem($invoice),
                    'amount' => $invoice->amount,
                    'company_name' => $this->getCompanyName($invoice),
                    'payment_date' => $invoice->testPayments->last()->payment_date ?? null,
                    'payment_method' => $invoice->payment_method,
                    'status' => $invoice->status,
                    'type' => $invoice->type,
                ]
            )
            ->all();

        $invoice_list = (object) [
            'list' => $invoice_metadata,
            'item_per_page' => $list_of_invoice_query->perPage(),
            'current_page' => $list_of_invoice_query->currentPage(),
            'last_page' => $list_of_invoice_query->lastPage(),
            'total' => $list_of_invoice_query->total(),
            'previous_page_url' => $list_of_invoice_query->previousPageUrl(),
            'next_page_url' => $list_of_invoice_query->nextPageUrl(),
        ];

        return $invoice_list;
    }

    public function getInvoiceById($id)
    {

        $invoice_query = Invoice::with(['testPayments', 'purchasedTests.users.companies', 'purchasedTests.testPackages'])->where('app_id', $id)->first();


        $all_purchased_test = [];
        foreach ($invoice_query->purchasedTests as $purchased_test) {
            $mapped_purchased_test = (object) [
                'id' => $purchased_test->app_id,
                'code' => $purchased_test->code,
                'name' => $purchased_test->name,
                'price' => $purchased_test->total_price,
                'quantity' => $purchased_test->quantity,
                'start_date' => $purchased_test->start_date,
                'end_date' => $purchased_test->end_date,
            ];
            $all_purchased_test[] = $mapped_purchased_test;
        }

        $invoice_metadata = (object) [
            'buyer_name' => $invoice_query->buyer_name !== null ? $invoice_query->buyer_name : $invoice_query->purchasedTests->first()->users->pluck('name')->first(),
            'company_name' => $this->getCompanyName($invoice_query),
            'company_code' => $this->getCompanyCode($invoice_query),
            'package_name' => $invoice_query->purchasedTests->first()->testPackages->first()?->name,
            'package_test_id' => $invoice_query->purchasedTests->first()->testPackages->first()?->app_id,
            'purchased_test_item' => $all_purchased_test,
            'transaction_number' => $invoice_query->transaction_number,
            'transaction_code' => $invoice_query->transaction_code,
            'transaction_date' => $invoice_query->active_date,
            'updated_date' => $invoice_query->updated_at,
            'status' => $invoice_query->status,
            'amount' => $invoice_query->amount,
            'type' => $invoice_query->type,
            'basic_price' => $this->getPurchasedTestBasicPrice($invoice_query),
            'quantity' => $this->getPurchasedTestQuantity($invoice_query),
            'proof_of_payment' => $invoice_query->proof_of_payment,
            'payment_method' => $invoice_query->payment_method ?? null,
            'admin_fee' => $invoice_query->admin_fee ?? 0,
            'virtual_account_number' => $invoice_query->virtual_account ?? null,
            'payment_date' => $invoice_query->testPayments->last()->payment_date ?? null
        ];

        return $invoice_metadata;
    }

    public function getInvoiceMetadataById($id)
    {
        $invoice_query = Invoice::find($id);

        return (object) [
            'amount' => $invoice_query->amount,
            'payment_method' => $invoice_query->payment_method,
            'virtual_account_number' => $invoice_query->virtual_account,
            'transaction_code' => $invoice_query->transaction_code,
            'due_date' => $invoice_query->due_date,
        ];
    }

    public function getInvoiceWithPayment($invoice_id)
    {
        $invoice_query = Invoice::with('testPayments')->where('id', $invoice_id)->first();
        $payment_status_response = $this->testPaymentService->checkCurrentPaymentStatus(
            Auth::user(),
            $invoice_query->batch_id,
            $invoice_query->payment_method
        );

        if ($payment_status_response['status'] === 'OK') {
            $current_payment_status = $payment_status_response['data'][0]['state'];

            $invoice = (object) [
                'transaction_code' => $invoice_query->transaction_code,
            ];

            if ($invoice_query->testPayments->last() !== null) {
                $invoice->amount = $invoice_query->testPayments->last()->invoice->amount ?? null;
                $invoice->payment_method = $invoice_query->testPayments->last()->payment_method ?? null;
                $invoice->virtual_account_number = $invoice_query->testPayments->last()->virtual_account_number ?? null;
                $invoice->payment_date = $invoice_query->testPayments->last()->payment_date ?? null;
                $invoice_query->status = $current_payment_status;
                $invoice_query->save();
            }

            return $invoice;
        } else {
            Log::info('Invoice not found, sorry man');
        }
    }

    public function getInvoiceWithFreePayment($invoice_id)
    {
        $invoice_query = Invoice::with('testPayments')->where('id', $invoice_id)->first();

        $invoice = (object) [
            'transaction_code' => $invoice_query->transaction_code,
        ];

        if ($invoice_query->testPayments->last() !== null) {
            $invoice->amount = $invoice_query->testPayments->last()->invoice->amount ?? null;
            $invoice->payment_method = $invoice_query->testPayments->last()->payment_method ?? null;
            $invoice->virtual_account_number = $invoice_query->testPayments->last()->virtual_account_number ?? null;
            $invoice->payment_date = $invoice_query->testPayments->last()->payment_date ?? null;
            $invoice_query->status = $invoice_query->status;
        }

        return $invoice;
    }

    public function checkPurchasedTestUserPaymentStatus($test_id)
    {
        $purchased_test_user_query = PurchasedTestUser::with(['purchasedTest.invoices'])
            ->where('app_id', $test_id)
            ->where('user_id', Auth::user()->id)
            ->first();

        return $purchased_test_user_query->purchasedTest->invoices->pluck('status')->first();
    }
}
