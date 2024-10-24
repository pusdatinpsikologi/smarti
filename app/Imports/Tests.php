<?php

namespace App\Imports;

use App\Models\Test;
use Maatwebsite\Excel\Concerns\ToModel;

class Tests implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new Test([
            'name' => $row[0],
            'description' => $row[1],
            'status' => $row[2],
            'type' => $row[3],
            'duration' => $row[4],
            'total_score' => $row[5],
            'thumbnail' => $row[6],
            'is_use_camera' => $row[7],
            'is_use_automatic_assessment' => $row[8],
            'is_show_test_result' => $row[9],
            'test_category_id' => $row[10],
        ]);
    }
}
