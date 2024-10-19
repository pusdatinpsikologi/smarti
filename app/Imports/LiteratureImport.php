<?php

namespace App\Imports;

use App\Models\Literature;
use Maatwebsite\Excel\Concerns\ToModel;

class LiteratureImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new Literature([
            'title' => $row[0],
            'content' => $row[1],
            'code' => $row[2],
        ]);
    }
}
