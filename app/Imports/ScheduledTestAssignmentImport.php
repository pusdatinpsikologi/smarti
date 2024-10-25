<?php

namespace App\Imports;

use App\Models\ScheduledTestAssignment;
use Maatwebsite\Excel\Concerns\ToModel;

class ScheduledTestAssignmentImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new ScheduledTestAssignment([
            'test_id' => $row[0],
            'scheduled_test_id' => $row[1],
        ]);
    }
}
