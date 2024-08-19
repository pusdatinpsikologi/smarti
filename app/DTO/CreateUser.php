<?php

namespace App\DTO;

class CreateUser
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public string $verification_code,
        public ?string $type = null
    ) {
    }
}
