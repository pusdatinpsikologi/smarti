<?php

namespace App\Imports;

use App\Models\CompanyProjectAssignment;
use Maatwebsite\Excel\Concerns\ToModel;

class CompanyProjectImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new CompanyProjectAssignment([
            'company_id' => $row[0],
            'project_id' => $row[1],
        ]);
    }
}
