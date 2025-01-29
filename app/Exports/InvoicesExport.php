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
        return Invoice::with(['testPayments', 'purchasedTests.users.companies', 'purchasedTests.testPackages']);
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

        return $list_purchased_test[0]->name;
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

    /**
     * @param Invoice $invoice
     */
    public function map($invoice): array
    {
        return [
            $invoice->transaction_number,
            $this->getPurchasedTestItem($invoice),
            $invoice->amount,
            $this->getCompanyName($invoice),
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
