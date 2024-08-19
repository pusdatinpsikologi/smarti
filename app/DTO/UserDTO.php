<?php

namespace App\DTO;

use DateTime;

class UserDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public string $verification_code,
        public ?string $type = null,
        public ?string $birthplace = null,
        public ?DateTime $birthdate = new DateTime(),
        public ?string $gender = null,
        public ?string $education = null,
        public ?string $major = null,
        public ?string $address = null,
        public ?string $province = null,
        public ?string $city = null,
        public ?string $phone_number = null
    ) {
    }
}
