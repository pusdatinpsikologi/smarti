<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Dimension;
use App\Models\Scale;
use Illuminate\Support\Facades\Auth;

class DimensionScaleServices
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}

    public function getAllDimensionByParams($with_scales = false, $params = null)
    {
        $company_id = null;
        if ($params !== null) {
            $company_query = Company::whereCuid($params)->first();
            $company_id = $company_query->id;
        }

        $dimension_query = Dimension::with('scales')
            ->when(isset($company_id), fn($query) => $query->where('company_id', $company_id))
            ->when(!isset($company_id), fn($query) => $query->whereNull('company_id'))
            ->where('is_use_category', false)
            ->orderBy('created_at', 'desc')
            ->get();

        $filtered_dimensions = $dimension_query->filter(
            function ($item) use ($with_scales) {
                if ($with_scales) {
                    return $item->scales->isNotEmpty();
                }
                return $item->scales->isEmpty();
            }
        )->values();

        if ($with_scales) {
            $dimensions = $filtered_dimensions->transform(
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
            );
        }

        if (!$with_scales) {
            $dimensions = $filtered_dimensions->transform(
                fn($dimension) => (object) [
                    'id' => $dimension->app_id,
                    'name' => $dimension->name,
                ]
            );
        }

        return $dimensions->all();
    }

    public function getAllScaleByParams($params = null)
    {
        $company_id = null;
        if ($params !== null) {
            $company_query = Company::whereCuid($params)->first();
            $company_id = $company_query->id;
        }

        $scale_query = Scale::query()
            ->when(isset($company_id), fn($query) => $query->where('company_id', $company_id))
            ->when(!isset($company_id), fn($query) => $query->whereNull('company_id'))
            ->where('is_use_category', false)
            ->orderBy('created_at', 'desc')
            ->get();

        $scales = $scale_query->transform(
            fn($dimension) => (object) [
                'id' => $dimension->app_id,
                'name' => $dimension->name,
                'type' => 'scale-option',
            ]
        )->all();

        return $scales;
    }

    public function addNewDimension(string $dimension_name, array $scales, bool $is_use_category)
    {
        $new_dimension = Dimension::create([
            'name' => $dimension_name,
            'is_use_category' => $is_use_category,
            'created_by' => Auth::user()->email,
        ]);

        if (count($scales) > 0) {
            foreach ($scales as $scale) {
                $target_scale = Scale::whereCuid($scale->id)->first();
                $target_scale->dimension()->associate($new_dimension);
                $target_scale->save();
            }
        }

        return $new_dimension;
    }

    public function getDimensionById(string $dimension_id)
    {
        $targeted_dimension = Dimension::with('scales')->whereCuid($dimension_id)->first();

        $scales = $targeted_dimension->scales->isEmpty() ? [] : $targeted_dimension->scales->map(function ($scale) {
            return (object)[
                'id' => $scale->app_id,
                'name' => $scale->name,
                'type' => 'scale-option'
            ];
        })->all();

        return (object)[
            'id' => $targeted_dimension->app_id,
            'name' => $targeted_dimension->name,
            'scales' => $scales
        ];
    }

    public function editDimension(string $dimension_id, string $dimension_name, array $scales)
    {
        $targeted_dimension = Dimension::whereCuid($dimension_id)->first();
        $targeted_dimension->name = $dimension_name;
        $targeted_dimension->updated_by = Auth::user()->email;

        $scale_along_with_dimension = Scale::where('dimension_id', $targeted_dimension->id)->get();
        $scale_along_with_dimension->each(function ($scale) {
            $scale->dimension()->dissociate();
            $scale->save();
        });

        if (count($scales) > 0) {
            foreach ($scales as $scale) {
                $target_scale = Scale::whereCuid($scale->id)->first();
                $target_scale->dimension()->associate($targeted_dimension);
                $target_scale->save();
            }
        }

        $targeted_dimension->save();
    }

    public function addNewScale(string $scale_name, bool $is_use_category, string $scale_code, ?string $scale_definition)
    {
        $new_scale = Scale::create([
            'name' => $scale_name,
            'code' => $scale_code,
            'definition' => $scale_definition,
            'is_use_category' => $is_use_category,
            'created_by' => Auth::user()->email,
        ]);
        return $new_scale;
    }

    public function getScaleById(string $scale_id)
    {
        $targeted_scale = Scale::whereCuid($scale_id)->first();

        return (object) [
            'id' => $targeted_scale->app_id,
            'name' => $targeted_scale->name,
            'code' => $targeted_scale->code,
            'definition' => $targeted_scale->definition,
        ];
    }

    public function editScale(string $scale_id, string $scale_name, string $scale_code, ?string $scale_definition)
    {
        $targeted_scale = Scale::whereCuid($scale_id)->first();
        $targeted_scale->code = $scale_code;
        $targeted_scale->definition = $scale_definition;
        $targeted_scale->name = $scale_name;
        $targeted_scale->updated_by = Auth::user()->email;
        $targeted_scale->save();
    }
}
