<?php

namespace App\DTO\Vouchers;

use App\Enums\VoucherStatus;

class CreateVoucher
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $id,
        public string $creator_id,
        public string $code,
        public string $description,
        public int $quantity,
        public VoucherStatus $status = VoucherStatus::NOT_REDEEMED,
        public string $company_id = ''
    ) {
    }
}
