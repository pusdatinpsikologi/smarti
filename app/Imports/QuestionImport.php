<?php

namespace App\Imports;

use App\Models\Questions;
use Maatwebsite\Excel\Concerns\ToModel;

class QuestionImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        $questions = new Questions([
            'name' => $row[0],
            'description' => $row[1],
            'level' => $row[2],
            'choices' => $row[3],
            'literature_id' => $row[4],
            'question_category_id' => $row[5],
        ]);

        return $questions;
    }
}
