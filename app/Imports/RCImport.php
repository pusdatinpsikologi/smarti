<?php

namespace App\Imports;

use App\Models\ReadingComprehensionNorms;
use Maatwebsite\Excel\Concerns\ToModel;

class RCImport implements ToModel
{
    public function model(array $row)
    {
        return new ReadingComprehensionNorms([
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
