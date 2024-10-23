<?php

namespace App\Imports;

use App\Models\MeasuringInstrument;
use Maatwebsite\Excel\Concerns\ToModel;

class MeasuringInstrumentImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new MeasuringInstrument([
            'code' => $row[0],
            'name' => $row[1],
            'question_category_id' => $row[2],
        ]);
    }
}
