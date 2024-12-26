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

    public function getAllInvoices($page, $offset, $query_params = null, $status = null)
    {
        $list_of_invoice_query = Invoice::with([
            'testPayments.purchasedTestUser.purchasedTest',
            'testPayments.companyPurchasedTest.purchasedTest.companies',
        ])
            ->when($query_params, function ($query) use ($query_params, $status) {
                if ($query_params !== null && $status === null) {
                    return $query->whereLike('status', '%' . $status . '%');
                }

                if ($query_params !== null && $status !== null) {
                    return $query
                        ->whereLike('status', '%' . $status . '%')
                        ->whereLike('invoice_code', '%' . $query_params . '%');
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate($offset, ['*'], 'page', $page);

        $invoice_metadata = collect($list_of_invoice_query->items())
            ->transform(
                fn($invoice) => (object) [
                    'id' => $invoice->app_id,
                    'transaction_number' => $invoice->transaction_number,
                    'transaction_code' => $invoice->transaction_code,
                    'purchased_test_item' =>
                        $invoice->testPayments->last()->purchasedTestUser === null
                            ? $invoice->testPayments->last()->companyPurchasedTest->purchasedTest->name
                            : $invoice->testPayments->last()->purchasedTestUser->purchasedTest,
                    'amount' => $invoice->amount,
                    'company_name' =>
                        $invoice->testPayments->last()->purchasedTestUser === null
                            ? $invoice->testPayments
                                ->last()
                                ->companyPurchasedTest->purchasedTest->companies->pluck('name')
                                ->first()
                            : null,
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
