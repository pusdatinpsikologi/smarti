<?php

namespace App\DTO\Subtests;

class CreateSubtest
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $name,
        public string $component_id,
        public string $measuring_instrument_id,
        public Settings $settings
    ) {
    }
}
