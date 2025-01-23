<?php

namespace App\DTO\Users;

use DateTime;

class CreateUserRole
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $name,
        public string $email,
        public string $occupation,
        public string $role,
        public string $gender,
        public ?DateTime $birthdate = null,
        public ?string $birthplace = null,
        public ?string $education = null,
        public ?string $major = null,
        public ?string $address = null,
        public ?string $province = null,
        public ?string $city = null
    ) {}
}
