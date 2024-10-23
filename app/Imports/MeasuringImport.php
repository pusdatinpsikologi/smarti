<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MeasuringImport implements WithMultipleSheets
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */

    public function sheets(): array
    {
        return [
            // 'measuring' => new MeasuringInstrumentImport(),
            'pivot' => new MeasuringQuestionImport(),
        ];
    }
}
