<?php

namespace App\DTO\Norms;

class AddNorm
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $name,
        public string $type,
        public string $norm_indicator,
        public string $number_of_questions,
        public array $norm_detail,
        public string $test_category_id,
        public string $test_component_id,
        public ?string $minimum_age = null,
        public ?string $maximum_age = null,
    ) {}
}
