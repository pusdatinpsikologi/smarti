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

    public function getAllNorm($offset, $query_params = null)
    {
        $all_norm_query = Norm::query()
            ->when($query_params, function ($query) use ($query_params) {
                return $query->whereLike('name', '%' . $query_params . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate($offset, ['*'], 'page', 1);

        $norm_metadata = collect($all_norm_query->items())
            ->transform(
                fn($norm) => (object) [
                    'id' => $norm->app_id,
                    'name' => $norm->name,
                    'year' => $norm->year,
                    'norm_indicator' => $norm->norm_indicator,
                    'number_of_questions' => $norm->number_of_questions,
                    'type' => 'norm-option',
                ]
            )
            ->all();

        return (object)[
            'list' => $norm_metadata,
            'item_per_page' => $all_norm_query->perPage(),
            'current_page' => $all_norm_query->currentPage(),
            'last_page' => $all_norm_query->lastPage(),
            'total' => $all_norm_query->total(),
        ];
    }
}
