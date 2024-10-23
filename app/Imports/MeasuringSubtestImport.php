<?php

namespace App\Imports;

use App\Models\MeasuringInstrumentSubtest;
use Maatwebsite\Excel\Concerns\ToModel;

class MeasuringSubtestImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new MeasuringInstrumentSubtest([
            'measuring_instrument_id' => $row[0],
            'subtest_id' => $row[1],
        ]);
    }
}
