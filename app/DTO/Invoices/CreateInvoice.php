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
        public string $batch_id,
        public string $payment_method,
        public string $virtual_account,
        public string $bill_id,
        public string $user_type,
        public ?array $purchased_test_id_list = null
    ) {
    }
}
