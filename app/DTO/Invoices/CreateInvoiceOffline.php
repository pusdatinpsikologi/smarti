<?php

namespace App\DTO\Invoices;

class CreateInvoiceOffline
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public ?string $parent_test_package_id = null,
        public array|string $scheduled_test_ids,
        public int $quantity,
        public int $amount,
        public string $test_name,
        public string $transaction_number,
        public string $transaction_date,
        public string $buyer_name,
        public string $company_id
    ) {}
}
