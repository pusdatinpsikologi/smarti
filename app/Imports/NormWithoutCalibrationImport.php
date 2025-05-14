<?php

namespace App\Imports;

use App\Models\NormDetail;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;

class NormWithoutCalibrationImport implements ToModel, SkipsEmptyRows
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
            'minimum_score' => $row[0],
            'maximum_score' => $row[1],
            'category' => $row[2],
            'interpretation' => $row[3],
        ]);
    }
}
