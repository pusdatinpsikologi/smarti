<?php

namespace App\DTO\Questions;

class UpdateLikertScale
{
    /**
     * Create a new class instance.
     */
    public function __construct(public string $questionId, public array $settings, public array $choices, public string $itemGroup) {}
}
