<?php

namespace App\Services;

use App\Models\CompanyPurchasedTest;
use App\Models\Invoice;
use App\Models\PurchasedTestUser;
use App\Services\TestPaymentService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class InvoiceService
{
    private $testPaymentService;
    private $userService;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->testPaymentService = new TestPaymentService();
        $this->userService = new UserPermissionsService();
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
                if ($purchased_test->companies->isNotEmpty()) {
                    return $purchased_test->companies->pluck('name')->first();
                }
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

    public function getPurchasedTestQuantity($invoice)
    {
        if ($invoice->purchasedTests->isEmpty()) {
            return null;
        }

        if ($invoice->purchasedTests->isNotEmpty()) {
            foreach ($invoice->purchasedTests as $purchased_test) {
                return $purchased_test->quantity;
            }
        }
    }

    public function getPurchasedTestBasicPrice($invoice)
    {
        if ($invoice->testPayments->last() === null) {
            return null;
        }

        if ($invoice->testPayments->last()->purchasedTestUser === null) {
            return $invoice->testPayments->last()->companyPurchasedTest->purchasedTest->total_price;
        }
        return $invoice->testPayments->last()->purchasedTestUser->purchasedTest->total_price;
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

    public function getAllInvoices($page, $offset, $query_params = null, $status = null)
    {
        $list_of_invoice_query = Invoice::with(
            [
                'testPayments',
                'purchasedTests.testPackages',
                'purchasedTests.users.companies',
                'purchasedTests.companies',
            ]
        )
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
        $invoice = Invoice::with([
            'testPayments.purchasedTestUser.purchasedTest',
            'testPayments.companyPurchasedTest.purchasedTest.companies',
            'testPayments.companyPurchasedTest.purchasedTest.scheduledTests',
        ])
            ->where('app_id', $id)
            ->first();

        $invoice_metadata = (object) [
            'transaction_number' => $invoice->transaction_number,
            'transaction_code' => $invoice->transaction_code,
            'transaction_date' => $invoice->active_date,
            'updated_date' => $invoice->updated_at,
            'status' => $invoice->status,
            'amount' => $invoice->amount,
        ];

        if ($invoice->testPayments->isNotEmpty()) {
            $invoice_metadata->buyer_name = $this->getCompanyPurchasedTestItem($invoice, 'pic_name');
            $invoice_metadata->company_name = $this->getCompanyPurchasedTestItem($invoice);
            $invoice_metadata->company_code = $this->getCompanyPurchasedTestItem($invoice, 'code');
            $invoice_metadata->package_test_id = $invoice->testPayments
                ->last()
                ->companyPurchasedTest->purchasedTest->scheduledTests->pluck('package_test_id')
                ->first();
            $invoice_metadata->purchased_test_item = $this->getPurchasedTestItem($invoice);
            $invoice_metadata->payment_date = $invoice->testPayments->last()->payment_date ?? null;
            $invoice_metadata->payment_method = $invoice->testPayments->last()->payment_method ?? null;
            $invoice_metadata->virtual_account_number = $invoice->testPayments->last()->virtual_account_number ?? null;
            $invoice_metadata->basic_price = $this->getPurchasedTestBasicPrice($invoice);
            $invoice_metadata->quantity = $this->getPurchasedTestQuantity($invoice);
        }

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
        $isRoleB2B = $this->userService->checkUserRole(['B2B Admin', 'B2B User']);
        $isRoleB2C = $this->userService->checkUserRole('B2C');

        $purchased_test_user_query = PurchasedTestUser::with(['purchasedTest.invoices'])
            ->where('app_id', $test_id)
            ->where('user_id', Auth::user()->id)
            ->first();

        $company_purchased_test_query = CompanyPurchasedTest::with(['purchasedTest.invoices'])
            ->where('app_id', $test_id)
            ->where('company_id', Auth::user()->company_id)
            ->first();


        if ($isRoleB2B) {
            return $company_purchased_test_query->purchasedTest->invoices->pluck('status')->first();
        }

        if ($isRoleB2C) {
            return $purchased_test_user_query->purchasedTest->invoices->pluck('status')->first();
        }
    }
}
