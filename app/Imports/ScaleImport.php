<?php

namespace App\Imports;

use App\Models\InterestAndCareerTest\InterestCareerScale;
use Maatwebsite\Excel\Concerns\ToModel;

class ScaleImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new InterestCareerScale([
            'code' => $row[0],
            'name' => $row[1],
            'definition' => $row[2],
            'interest_career_dimension_id' => $row[3],
        ]);
    }
}
