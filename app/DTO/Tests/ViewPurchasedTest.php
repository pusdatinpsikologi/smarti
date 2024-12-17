<?php

namespace App\DTO\Tests;

use App\Enums\UserStatus;

class ViewPurchasedTest
{
    /**
     * Create a new class instance.
     * @param array<int,mixed> $vouchers
     * @param array<int,mixed> $users
     */
    public function __construct(
        public string $app_id,
        public string $name,
        public string $code,
        public int $quantity,
        public string $start_date,
        public string $end_date,
        public string $schedule,
        public string $shift,
        public UserStatus $user_type,
        public array $vouchers,
        public string $company_id,
        public string $company_name,
        public array $users
    ) {
    }
}
