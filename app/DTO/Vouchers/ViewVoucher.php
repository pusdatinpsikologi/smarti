<?php

namespace App\DTO\Vouchers;

use App\DTO\Tests\ViewPurchasedTest;
use App\Enums\VoucherStatus;

class ViewVoucher
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $app_id,
        public string $code,
        public string $description,
        public int $quantity,
        public VoucherStatus $status = VoucherStatus::NOT_REDEEMED,
        public string $company_id,
        public ViewPurchasedTest $purchased_test
    ) {
    }
}
