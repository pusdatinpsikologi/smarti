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
            return (object) [
                'name' => $invoice->testPayments->last()->companyPurchasedTest->purchasedTest->name,
                'code' => $invoice->testPayments->last()->companyPurchasedTest->purchasedTest->code,
            ];
        }

        return (object) [
            'name' => $invoice->testPayments->last()->purchasedTestUser->purchasedTest->name,
            'code' => $invoice->testPayments->last()->purchasedTestUser->purchasedTest->code,
        ];
    }

    public function getPurchasedTestQuantity($invoice)
    {
        if ($invoice->testPayments->last() === null) {
            return null;
        }

        if ($invoice->testPayments->last()->purchasedTestUser === null) {
            return $invoice->testPayments->last()->companyPurchasedTest->purchasedTest->quantity;
        }
        return $invoice->testPayments->last()->purchasedTestUser->purchasedTest->quantity;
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

    public function getInvoiceById($id)
    {
        $invoice = Invoice::with([
            'testPayments.purchasedTestUser.purchasedTest',
            'testPayments.companyPurchasedTest.purchasedTest.companies',
            'testPayments.companyPurchasedTest.purchasedTest.scheduledTests',
        ])
            ->where('app_id', $id)
            ->first();

        return (object) [
            'transaction_number' => $invoice->transaction_number,
            'buyer_name' => $this->getCompanyPurchasedTestItem($invoice, 'pic_name'),
            'company_name' => $this->getCompanyPurchasedTestItem($invoice),
            'company_code' => $this->getCompanyPurchasedTestItem($invoice, 'code'),
            'transaction_code' => $invoice->transaction_code,
            'transaction_date' => $invoice->active_date,
            'updated_date' => $invoice->updated_at,
            'package_test_id' => $invoice->testPayments
                ->last()
                ->companyPurchasedTest->purchasedTest->scheduledTests->pluck('package_test_id')
                ->first(),
            'purchased_test_item' => $this->getPurchasedTestItem($invoice),
            'payment_date' => $invoice->testPayments->last()->payment_date ?? null,
            'payment_method' => $invoice->testPayments->last()->payment_method ?? null,
            'virtual_account_number' => $invoice->testPayments->last()->virtual_account_number ?? null,
            'status' => $invoice->status,
            'basic_price' => $this->getPurchasedTestBasicPrice($invoice),
            'quantity' => $this->getPurchasedTestQuantity($invoice),
            'amount' => $invoice->amount,
        ];
    }
}
