<?php

namespace App\Imports;

use App\Models\NormDetail;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;

class NormWithGenderImport implements ToModel, SkipsEmptyRows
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
            'raw_score' => $row[1],
            'final_score' => $row[2],
            'category' => $row[3],
            'interpretation' => $row[4],
        ]);
    }
}
