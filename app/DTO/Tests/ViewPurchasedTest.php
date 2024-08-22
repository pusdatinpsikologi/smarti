<?php

namespace App\DTO\Tests;

use App\Enums\UserStatus;
use DateTime;

class ViewPurchasedTest
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $app_id,
        public int $quantity,
        public DateTime $start_date,
        public DateTime $end_date,
        public UserStatus $user_type
    ) {
    }
}
