<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class SubtestImport implements WithMultipleSheets
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function sheets(): array
    {
        return [
                // 'subtest' => new Subtest(),
                // 'subtest measuring' => new MeasuringSubtestImport(),
            ];
    }
}
