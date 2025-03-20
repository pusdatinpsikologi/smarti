<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Dimension;
use App\Models\Scale;

class DimensionScaleServices
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}

    public function getAllDimensionByParams($offset, $params = null)
    {
        $company_id = null;
        if ($params !== null) {
            $company_query = Company::whereCuid($params)->first();
            $company_id = $company_query->id;
        }

        $dimension_query = Dimension::with('scales')
            ->when(isset($company_id), fn($query) => $query->where('company_id', $company_id))
            ->when(!isset($company_id), fn($query) => $query->whereNull('company_id'))
            ->orderBy('created_at', 'desc')
            ->paginate($offset, ['*'], 'page', 1);


        $dimension_metadata = collect($dimension_query->items())
            ->transform(
                fn($dimension) => (object) [
                    'id' => $dimension->app_id,
                    'name' => $dimension->name,
                    'scales' => collect($dimension->scales)
                        ->transform(
                            fn($scale) => (object) [
                                'id' => $scale->app_id,
                                'name' => $scale->name,
                            ]
                        )
                        ->all(),
                    'total_scales' => $dimension->scales->count(),
                ]
            )
            ->all();

        $dimensions = (object) [
            'dimensions' => $dimension_metadata,
            'item_per_page' => $dimension_query->perPage(),
            'current_page' => $dimension_query->currentPage(),
            'last_page' => $dimension_query->lastPage(),
            'total' => $dimension_query->total(),
        ];

        return $dimensions;
    }

    public function getAllScaleByParams($offset, $params = null)
    {
        $company_id = null;
        if ($params !== null) {
            $company_query = Company::whereCuid($params)->first();
            $company_id = $company_query->id;
        }

        $scale_query = Scale::query()
            ->when(isset($company_id), fn($query) => $query->where('company_id', $company_id))
            ->when(!isset($company_id), fn($query) => $query->whereNull('company_id'))
            ->orderBy('created_at', 'desc')
            ->paginate($offset, ['*'], 'page', 1);


        $scale_metadata = collect($scale_query->items())
            ->transform(
                fn($dimension) => (object) [
                    'id' => $dimension->app_id,
                    'name' => $dimension->name,
                ]
            )
            ->all();

        $scales = (object) [
            'scales' => $scale_metadata,
            'item_per_page' => $scale_query->perPage(),
            'current_page' => $scale_query->currentPage(),
            'last_page' => $scale_query->lastPage(),
            'total' => $scale_query->total(),
        ];

        return $scales;
    }
}
