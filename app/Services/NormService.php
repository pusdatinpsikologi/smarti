<?php

namespace App\Services;

use App\DTO\Norms\AddNorm;
use App\Models\Norm;
use App\Models\NormDetail;
use App\Models\TestCategory;
use Illuminate\Support\Facades\Auth;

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
        $administrator_email = Auth::user()->email;

        $test_category_query = TestCategory::whereCuid($formData->test_category_id)->firstOrFail();
        $norm_query = Norm::query()->create([
            'name' => $formData->name,
            'number_of_questions' => $formData->number_of_questions,
            'type' => $formData->type,
            'norm_indicator' => $formData->norm_indicator,
            'minimum_age' => $formData->minimum_age === '' ? null : $formData->minimum_age,
            'maximum_age' => $formData->maximum_age === '' ? null : $formData->maximum_age,
            'created_by' => $administrator_email
        ]);

        $norm_query->testCategory()->associate($test_category_query->id);
        $norm_query->testComponents()->associate((int) $formData->test_component_id);
        $norm_query->save();

        if ($formData->type === 'Norma tanpa Kalibrasi') {
            foreach ($formData->norm_detail as $norm_detail) {
                $norm_detail_query = NormDetail::query()->create([
                    'minimum_score' => $norm_detail->minimum_score,
                    'maximum_score' => $norm_detail->maximum_score,
                    'category' => $norm_detail->category,
                    'interpretation' => $norm_detail->interpretation,
                    'created_by' => $administrator_email

                ]);
                $norm_detail_query->norms()->associate($norm_query->id);
                $norm_detail_query->save();
            }
        }

        if ($formData->type === 'Norma Kalibrasi') {
            if ($formData->norm_indicator === 'Usia') {
                foreach ($formData->norm_detail as $norm_detail) {
                    $norm_detail_query = NormDetail::query()->create([
                        'age' => $norm_detail->age,
                        'raw_score' => $norm_detail->raw_score,
                        'final_score' => $norm_detail->final_score,
                        'category' => $norm_detail->category,
                        'interpretation' => $norm_detail->interpretation,
                        'created_by' => $administrator_email

                    ]);
                    $norm_detail_query->norms()->associate($norm_query->id);
                    $norm_detail_query->save();
                }
            }

            if ($formData->norm_indicator === 'Jenis Kelamin') {
                foreach ($formData->norm_detail as $norm_detail) {
                    $norm_detail_query = NormDetail::query()->create([
                        'gender' => $norm_detail->gender,
                        'raw_score' => $norm_detail->raw_score,
                        'final_score' => $norm_detail->final_score,
                        'category' => $norm_detail->category,
                        'interpretation' => $norm_detail->interpretation,
                        'created_by' => $administrator_email

                    ]);
                    $norm_detail_query->norms()->associate($norm_query->id);
                    $norm_detail_query->save();
                }
            }

            if ($formData->norm_indicator === 'Usia dan Jenis Kelamin') {
                foreach ($formData->norm_detail as $norm_detail) {
                    $norm_detail_query = NormDetail::query()->create([
                        'age' => $norm_detail->age,
                        'gender' => $norm_detail->gender,
                        'raw_score' => $norm_detail->raw_score,
                        'final_score' => $norm_detail->final_score,
                        'category' => $norm_detail->category,
                        'interpretation' => $norm_detail->interpretation,
                        'created_by' => $administrator_email

                    ]);
                    $norm_detail_query->norms()->associate($norm_query->id);
                    $norm_detail_query->save();
                }
            }
        }

        return $norm_query;
    }


    public function getNormDetail(string $norm_id)
    {
        $norm_query = Norm::with(['normDetails', 'testCategory', 'testComponents'])->whereCuid($norm_id)->first();

        $selected_norm = (object) [
            'id' => $norm_query->app_id,
            'name' => $norm_query->name,
            'type' => $norm_query->type,
            'number_of_questions' => $norm_query->number_of_questions,
            'indicator' => $norm_query->norm_indicator,
            'minimum_age' => $norm_query->minimum_age,
            'maximum_age' => $norm_query->maximum_age,
            'details' => $norm_query->normDetails->map(function ($normDetail, $index) use ($norm_query) {
                $norm_detail = (object) [
                    'id' => $index,
                    'category' => $normDetail->category,
                    'interpretation' => $normDetail->interpretation,
                ];

                if ($norm_query->norm_indicator === 'norm-without-calibration') {
                    $norm_detail->minimum_score = $normDetail->minimum_score;
                    $norm_detail->maximum_score = $normDetail->maximum_score;
                }

                if ($norm_query->norm_indicator === 'Usia') {
                    $norm_detail->age = $normDetail->age;
                    $norm_detail->raw_score = $normDetail->raw_score;
                    $norm_detail->final_score = $normDetail->final_score;
                }
                if ($norm_query->norm_indicator === 'Jenis Kelamin') {
                    $norm_detail->gender = $normDetail->gender;
                    $norm_detail->raw_score = $normDetail->raw_score;
                    $norm_detail->final_score = $normDetail->final_score;
                }
                if ($norm_query->norm_indicator === 'Usia dan Jenis Kelamin') {
                    $norm_detail->age = $normDetail->age;
                    $norm_detail->gender = $normDetail->gender;
                    $norm_detail->raw_score = $normDetail->raw_score;
                    $norm_detail->final_score = $normDetail->final_score;
                }

                return $norm_detail;
            })->all(),
            'test_category' => (object) [
                'id' => $norm_query->testCategory->app_id,
                'name' => $norm_query->testCategory->name,
            ],
            'test_component' => $norm_query->testComponents->id
        ];
        return $selected_norm;
    }

    public function editNorm(string $norm_id, AddNorm $formData)
    {
        $administrator_email = Auth::user()->email;

        $test_category_query = TestCategory::whereCuid($formData->test_category_id)->firstOrFail();
        $norm_query = Norm::with('normDetails')->whereCuid($norm_id)->firstOrFail();

        $norm_query->name = $formData->name;
        $norm_query->number_of_questions = $formData->number_of_questions;
        $norm_query->type = $formData->type;
        $norm_query->norm_indicator = $formData->norm_indicator;
        $norm_query->minimum_age = $formData->minimum_age === '' ? null : $formData->minimum_age;
        $norm_query->maximum_age = $formData->maximum_age === '' ? null : $formData->maximum_age;
        $norm_query->updated_by = $administrator_email;

        $norm_query->testCategory()->dissociate();
        $norm_query->testComponents()->dissociate();

        $norm_query->testCategory()->associate($test_category_query->id);
        $norm_query->testComponents()->associate((int) $formData->test_component_id);
        $norm_query->save();


        if ($norm_query->normDetails->isNotEmpty()) {
            foreach ($norm_query->normDetails as $normDetail) {
                $normDetail->norms()->dissociate();
                $normDetail->forceDelete();
            }
        }

        if ($formData->type === 'Norma tanpa Kalibrasi') {
            foreach ($formData->norm_detail as $norm_detail) {
                $norm_detail_query = NormDetail::query()->create([
                    'minimum_score' => $norm_detail->minimum_score,
                    'maximum_score' => $norm_detail->maximum_score,
                    'category' => $norm_detail->category,
                    'interpretation' => $norm_detail->interpretation,
                    'created_by' => $administrator_email
                ]);
                $norm_detail_query->norms()->associate($norm_query->id);
                $norm_detail_query->save();
            }
        }

        if ($formData->type === 'Norma Kalibrasi') {
            if ($formData->norm_indicator === 'Usia') {
                foreach ($formData->norm_detail as $norm_detail) {
                    $norm_detail_query = NormDetail::query()->create([
                        'age' => $norm_detail->age,
                        'raw_score' => $norm_detail->raw_score,
                        'final_score' => $norm_detail->final_score,
                        'category' => $norm_detail->category,
                        'interpretation' => $norm_detail->interpretation,
                        'created_by' => $administrator_email

                    ]);
                    $norm_detail_query->norms()->associate($norm_query->id);
                    $norm_detail_query->save();
                }
            }

            if ($formData->norm_indicator === 'Jenis Kelamin') {
                foreach ($formData->norm_detail as $norm_detail) {
                    $norm_detail_query = NormDetail::query()->create([
                        'gender' => $norm_detail->gender,
                        'raw_score' => $norm_detail->raw_score,
                        'final_score' => $norm_detail->final_score,
                        'category' => $norm_detail->category,
                        'interpretation' => $norm_detail->interpretation,
                        'created_by' => $administrator_email

                    ]);
                    $norm_detail_query->norms()->associate($norm_query->id);
                    $norm_detail_query->save();
                }
            }

            if ($formData->norm_indicator === 'Usia dan Jenis Kelamin') {
                foreach ($formData->norm_detail as $norm_detail) {
                    $norm_detail_query = NormDetail::query()->create([
                        'age' => $norm_detail->age,
                        'gender' => $norm_detail->gender,
                        'raw_score' => $norm_detail->raw_score,
                        'final_score' => $norm_detail->final_score,
                        'category' => $norm_detail->category,
                        'interpretation' => $norm_detail->interpretation,
                        'created_by' => $administrator_email

                    ]);
                    $norm_detail_query->norms()->associate($norm_query->id);
                    $norm_detail_query->save();
                }
            }
        }

        return $norm_query;
    }
}
