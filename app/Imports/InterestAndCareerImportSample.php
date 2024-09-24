<?php

namespace App\Imports;

use App\Models\InterestAndCareerTest\ArtisticNorm;
use Maatwebsite\Excel\Concerns\ToModel;

class InterestAndCareerImportSample implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new ArtisticNorm([
            'gender' => $row[0],
            'ap_raw' => $row[1],
            'ap_percentile' => $row[2],
            'ap_std_error' => $row[3],
            'ap_standard_score' => $row[4],
            'ap_t_score' => $row[5],
            'ap_category' => $row[6],
            'pc_raw' => $row[7],
            'pc_percentile' => $row[8],
            'pc_std_error' => $row[9],
            'pc_standard_score' => $row[10],
            'pc_t_score' => $row[11],
            'pc_category' => $row[12],
            'op_raw' => $row[13],
            'op_percentile' => $row[14],
            'op_std_error' => $row[15],
            'op_standard_score' => $row[16],
            'op_t_score' => $row[17],
            'op_category' => $row[18],
        ]);
    }
}
