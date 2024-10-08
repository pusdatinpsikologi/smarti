<?php

namespace App\Imports;

use App\Models\IntelligenceTest\IntelligenceInterpretation;
use Maatwebsite\Excel\Concerns\ToModel;

class IntelligenceInterpretationImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new IntelligenceInterpretation([
            'subtest_name' => $row[0],
            'description' => $row[1],
            'low_score_interpretation' => $row[2],
            'high_score_interpretation' => $row[3],
        ]);
    }
}
