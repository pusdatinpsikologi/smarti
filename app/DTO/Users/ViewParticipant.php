<?php

namespace App\DTO\Users;

class ViewParticipant
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $app_id,
        public string $name,
        public string $email,
        public int $age
    ) {
    }
}
