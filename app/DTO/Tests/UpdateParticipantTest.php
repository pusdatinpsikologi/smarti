<?php

namespace App\DTO\Tests;

use DateTime;

class UpdateParticipantTest
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $name,
        public string $email,
        public DateTime $birthdate,
        public string $gender,
    ) {}
}
