<?php

namespace App\Imports;

use App\Models\InterestAndCareerTest\InterestCareerDimension;
use Maatwebsite\Excel\Concerns\ToModel;

class CareerInterestDimensionImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new InterestCareerDimension([
            'name' => $row[0],
        ]);
    }
}
