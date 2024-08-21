<?php

namespace App\DTO\Subtests;

class CreateSubtest
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $id,
        public string $name,
        public string $measuring_instrument,
        public string $component,
        public Settings $settings
    ) {
    }
}
