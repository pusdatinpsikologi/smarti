<?php

namespace App\DTO\Subtests;

class CreateSubtest
{
    /**
     * Create a new class instance.
     * @param array<int,mixed> $measuring_instrument_id
     */
    public function __construct(
        public string $name,
        public string $component_id,
        public array $measuring_instrument_id,
        public string $norm_id,
        public Settings $settings
    ) {}
}
