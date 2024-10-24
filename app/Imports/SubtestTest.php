<?php

namespace App\Imports;

use App\Models\SubtestTests;
use Maatwebsite\Excel\Concerns\ToModel;

class SubtestTest implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new SubtestTests([
            'subtest_id' => $row[0],
            'test_id' => $row[1],
        ]);
    }
}
