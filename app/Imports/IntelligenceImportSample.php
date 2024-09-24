<?php

namespace App\Imports;

use App\Models\IntelligenceTest\ReadingComprehensionNorm;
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
        return new ReadingComprehensionNorm([
            'age' => $row[0],
            'raw' => $row[1],
            'measure' => $row[2],
            'std_error' => $row[3],
            'percentile' => $row[4],
            'standard_scores' => $row[5],
            'scores' => $row[6],
        ]);
    }
}
