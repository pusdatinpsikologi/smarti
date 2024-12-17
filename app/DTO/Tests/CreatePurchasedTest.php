<?php

namespace App\DTO\Tests;

use App\Enums\TestStatus;

class CreatePurchasedTest
{
    /**
     * Create a new class instance.
     * @param array<int,mixed> $subtests
     */
    public function __construct(
        public string $id,
        public string $user_id,
        public string $thumbnail,
        public string $name,
        public string $description,
        public string $start_date,
        public string $end_date,
        public string $start_time,
        public string $end_time,
        public string $shift,
        public TestStatus $status,
        public bool $is_use_camera,
        public bool $is_back_to_previous_question,
        public array $subtests,
        public int $price,
        public string $price_status,
        public int $quantity = 1,
        public bool $is_favorite = false
    ) {
    }
}
