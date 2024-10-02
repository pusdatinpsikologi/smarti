<?php

namespace App\DTO\Users;

use DateTime;

class UpdateUserRole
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
        public DateTime $birthdate,
        public string $birthplace
    ) {
    }
}
