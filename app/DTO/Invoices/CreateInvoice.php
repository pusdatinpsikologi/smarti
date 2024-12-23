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
        public string $description
    ) {
    }
}
