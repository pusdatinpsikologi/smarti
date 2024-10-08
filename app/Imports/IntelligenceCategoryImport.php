<?php

namespace App\Imports;

use App\Models\IntelligenceTest\IntelligenceCategory;
use Maatwebsite\Excel\Concerns\ToModel;

class IntelligenceCategoryImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new IntelligenceCategory([
            'min_score' => $row[0],
            'max_score' => $row[1],
            'category' => $row[2],
        ]);
    }
}
