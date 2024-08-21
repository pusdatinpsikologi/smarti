<?php

namespace App\DTO\Users;

use DateTime;

class UpdateUser
{
    public function __construct(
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
