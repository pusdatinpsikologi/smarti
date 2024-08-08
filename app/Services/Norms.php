<?php

namespace App\Services;

use App\Models\ReadingComprehensionNorms;

class Norms
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getAllReadingComprehensionNorms()
    {
        return ReadingComprehensionNorms::query()->get();
    }
}
