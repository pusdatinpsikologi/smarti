<?php

namespace App\Imports;

use App\Models\ScheduledTest;
use Maatwebsite\Excel\Concerns\ToModel;

class ScheduledTestImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new ScheduledTest([
            'pricing_category' => $row[0],
            'basic_price' => $row[1],
            'start_date' => $row[2],
            'end_date' => $row[3],
            'shift' => $row[4],
            'test_id' => $row[5],
        ]);
    }
}
