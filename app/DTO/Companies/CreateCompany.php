<?php

namespace App\DTO\Companies;

class CreateCompany
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $name,
        public string $sector,
        public string $occupation,
        public string $pic_name,
        public string $email,
        public string $password,
        public ?string $thumbnail = null,
        public ?bool $isPractitioner = null
    ) {}
}
