<?php

namespace App\Imports;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\ToModel;

class ProjectImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new Project([
            'name' => $row[0],
            'thumbnail' => $row[1],
            'is_collective' => $row[2],
            'price' => $row[3],
            'code' => $row[4],
        ]);
    }
}
