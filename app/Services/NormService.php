<?php

namespace App\Services;

use App\Models\Norm;

class NormService
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}

    public function getAllNormOptions()
    {
        $all_norm = Norm::query()->get();

        $all_norm_mapped = $all_norm->map(function ($norm) {
            return (object) [
                'id' => $norm->id,
                'name' => $norm->name,
                'year' => $norm->year,
                'norm_indicator' => $norm->norm_indicator,
                'number_of_questions' => $norm->number_of_questions,
                'type' => 'norm-option',
            ];
        })->all();

        return $all_norm_mapped;
    }

    public function getAllNorm()
    {
        $all_norm = Norm::query()->get();

        $all_norm_mapped = $all_norm->map(function ($norm) {
            return (object) [
                'id' => $norm->id,
                'name' => $norm->name,
                'year' => $norm->year,
                'norm_indicator' => $norm->norm_indicator,
                'number_of_questions' => $norm->number_of_questions,
                'type' => 'norm-option',
            ];
        })->all();

        return $all_norm_mapped;
    }
}
