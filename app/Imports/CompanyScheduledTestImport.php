<?php

namespace App\Imports;

use App\Models\CompanyScheduledTest;
use Maatwebsite\Excel\Concerns\ToModel;

class CompanyScheduledTestImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new CompanyScheduledTest([
            'company_id' => $row[0],
            'scheduled_test_id' => $row[1],
        ]);
    }
}
