<?php

namespace App\Imports;

use App\Models\ProjectScheduledTestAssignment;
use Maatwebsite\Excel\Concerns\ToModel;

class ProjectScheduleImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new ProjectScheduledTestAssignment([
            'scheduled_test_id' => $row[0],
            'project_id' => $row[1],
        ]);
    }
}
