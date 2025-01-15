<?php

namespace App\Exports;

use App\Models\Invoice;
use DateTime;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithProperties;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InvoicesExport implements FromQuery, WithMapping, WithHeadings, WithStyles, WithProperties, WithTitle
{
    /**
     * @return \Illuminate\Support\Query
     */
    public function query()
    {
        return Invoice::with([
            'testPayments.purchasedTestUser.purchasedTest',
            'testPayments.companyPurchasedTest.purchasedTest.companies',
        ]);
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

    /**
     * @param Invoice $invoice
     */
    public function map($invoice): array
    {
        return [
            $invoice->transaction_number,
            $this->getPurchasedTestItem($invoice),
            $invoice->amount,
            $this->getCompanyPurchasedTestItem($invoice),
            $invoice->testPayments->last() === null
                ? '-'
                : date_format(new DateTime($invoice->testPayments->last()->payment_date), 'd/m/y'),
            $invoice->testPayments->last() === null ? '-' : $invoice->testPayments->last()->payment_method,
            $invoice->status === 'paid' ? 'Lunas' : 'Belum Lunas',
        ];
    }

    public function headings(): array
    {
        return ['Nomor Invoice', 'Item', 'Nominal', 'Perusahaan', 'Tanggal Bayar', 'Metode', 'Status'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text.
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function properties(): array
    {
        return [
            'title' => 'Invoices Export',
        ];
    }

    public function title(): string
    {
        return 'Invoices';
    }
}
