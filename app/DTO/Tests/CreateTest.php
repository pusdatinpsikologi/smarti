<?php

namespace App\DTO\Tests;

class CreateTest
{
    /**
     * Create a new class instance.
     * @param array<int,mixed> $list_of_subtest
     */
    public function __construct(
        public string $test_category_id,
        public string $test_name,
        public ?string $test_thumbnail,
        public string $test_description,
        public string $test_type,
        public int $test_duration,
        public int $total_score,
        public bool $is_use_camera,
        public bool $is_show_test_result,
        public string $calculation_type,
        public ?string $location = null,
        public array $list_of_subtest,
        public ?array $informed_consent = null
    ) {}
}
