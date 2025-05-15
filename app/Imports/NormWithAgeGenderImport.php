<?php

namespace App\Imports;

use App\Models\NormDetail;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;

class NormWithAgeGenderImport implements ToModel, SkipsEmptyRows
{
    use Importable;
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new NormDetail([
            'gender' => $row[0],
            'age' => $row[1],
            'raw_score' => $row[2],
            'final_score' => $row[3],
            'category' => $row[4],
            'interpretation' => $row[5],
        ]);
    }
}
