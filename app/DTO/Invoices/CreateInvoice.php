<?php

namespace App\DTO\Invoices;

class CreateInvoice
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $expired_at,
        public string $due_date,
        public string $active_date,
        public int $amount,
        public string $description,
        public ?string $batch_id = null,
        public ?string $payment_method = null,
        public ?string $virtual_account = null,
        public ?string $bill_id = null,
        public ?int $admin_fee = null,
    ) {}
}
