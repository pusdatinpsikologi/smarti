<?php

namespace App\Services;

use App\DTO\Norms\AddNorm;
use App\Models\Norm;
use App\Models\NormDetail;
use App\Models\TestCategory;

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


    public function addNorm(AddNorm $formData)
    {
        $test_category_query = TestCategory::whereCuid($formData->test_category_id)->firstOrFail();
        $norm_query = Norm::query()->create([
            'name' => $formData->name,
            'number_of_questions' => $formData->number_of_questions,
            'norm_indicator' => $formData->type,
        ]);

        $norm_query->testCategory()->associate($test_category_query->id);
        $norm_query->testComponents()->associate((int) $formData->test_component_id);
        $norm_query->save();

        if ($formData->type === 'norm-without-calibration') {
            foreach ($formData->norm_detail as $norm_detail) {
                $norm_detail_query = NormDetail::query()->create([
                    'minimum_score' => $norm_detail->minimum_score,
                    'maximum_score' => $norm_detail->maximum_score,
                    'category' => $norm_detail->category,
                    'interpretation' => $norm_detail->interpretation,
                ]);
                $norm_detail_query->norms()->associate($norm_query->id);
                $norm_detail_query->save();
            }
        }
        return $norm_query;
    }
}
