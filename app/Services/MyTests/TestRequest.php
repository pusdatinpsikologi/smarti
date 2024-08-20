<?php

namespace App\Services\MyTests;

class TestRequest
{
    public function __construct(
        public string $id,
        public int $user_id,
        public string $name,
        public string $description,
        public string $start_date,
        public string $end_date,
        public string $shift,
        public string $status,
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
