<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class Projects implements WithMultipleSheets
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function sheets(): array
    {
        return [
            'projects' => new ProjectImport(),
            'scheduled test' => new ScheduledTestImport(),
            'company project' => new CompanyProjectImport(),
            'user project' => new ProjectUserImport(),
            'test project' => new ProjectScheduleImport(),
            'scheduled tests assignment' => new ScheduledTestAssignmentImport(),
        ];
    }
}
