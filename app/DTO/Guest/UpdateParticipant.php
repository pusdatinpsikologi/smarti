<?php

namespace App\DTO\Guest;

class UpdateParticipant
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $birthdate,
        public string $gender,
        public string $birthplace,
        public string $education,
        public string $major
    ) {}
}
