<?php

namespace App\Services;

use App\Models\Invoice;

class InvoiceService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }

    public function getPurchasedTestItem($invoice)
    {
        if ($invoice->testPayments->last() === null) {
            return null;
        }

        if ($invoice->testPayments->last()->purchasedTestUser === null) {
            return $invoice->testPayments->last()->companyPurchasedTest->purchasedTest->name;
        }

        return $invoice->testPayments->last()->purchasedTestUser->purchasedTest->name;
    }

    public function getCompanyPurchasedTestItem($invoice)
    {
        if ($invoice->testPayments->last() === null) {
            return null;
        }

        if ($invoice->testPayments->last()->purchasedTestUser === null) {
            return $invoice->testPayments
                ->last()
                ->companyPurchasedTest->purchasedTest->companies->pluck('name')
                ->first();
        }

        return null;
    }

    public function getAllInvoices($page, $offset, $query_params = null, $status = null)
    {
        $list_of_invoice_query = Invoice::with([
            'testPayments.purchasedTestUser.purchasedTest',
            'testPayments.companyPurchasedTest.purchasedTest.companies',
        ])
            ->when($status, function ($query) use ($status) {
                $query->whereLike('status', '%' . $status . '%');
            })
            ->when($query_params, function ($query) use ($query_params) {
                $query
                    ->whereLike('transaction_number', '%' . $query_params . '%')
                    ->orWhereHas('testPayments.companyPurchasedTest.purchasedTest.companies', function ($query) use (
                        $query_params
                    ) {
                        $query->whereLike('name', '%' . $query_params . '%');
                    });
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
                    'company_name' => $this->getCompanyPurchasedTestItem($invoice),
                    'payment_date' => $invoice->testPayments->last()->payment_date ?? null,
                    'payment_method' => $invoice->testPayments->last()->payment_method ?? null,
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
}
