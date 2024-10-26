<?php

namespace App\Imports;

use App\Models\Question;
use Maatwebsite\Excel\Concerns\ToModel;

class WorkingMemoryImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new Question([
            'description' => $row[0],
            'level' => $row[1],
            'attachment' => $row[2],
            'choices' => json_decode($row[3]),
            'literature_id' => $row[4],
            'question_category_id' => $row[5],
            'code' => $row[6],
            'section' => $row[7] ?? '',
        ]);
    }
}
