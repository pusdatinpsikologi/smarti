<?php

namespace App\DTO\Norms;

class AddNorm
{
    /**
     * Create a new class instance.
     */
    public function __construct(public string $name, public string $type, public string $number_of_questions, array $norm_detail,) {}
}
