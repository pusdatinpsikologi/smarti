<?php

namespace App\Imports;

use App\Models\MeasuringInstrumentQuestion;
use Maatwebsite\Excel\Concerns\ToModel;

class MeasuringQuestionImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new MeasuringInstrumentQuestion([
            'measuring_instrument_id' => $row[0],
            'question_id' => $row[1],
        ]);
    }
}
