<?php

namespace App\Imports;

use App\Models\QuestionCategory;
use Maatwebsite\Excel\Concerns\ToModel;

class QuestionCategoryImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new QuestionCategory([
            'instruction_title' => $row[0],
            'instruction_description' => $row[1],
            'instruction_attachment' => $row[2],
            'sample_question_description' => $row[3],
            'sample_question_attachment' => $row[4],
            'type' => $row[5],
        ]);
    }
}
