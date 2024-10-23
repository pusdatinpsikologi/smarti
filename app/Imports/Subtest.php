<?php

namespace App\Imports;

use App\Models\Subtest as ModelsSubtest;
use Maatwebsite\Excel\Concerns\ToModel;

class Subtest implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new ModelsSubtest([
            'test_component_id' => $row[0],
            'title' => $row[1],
            'number_of_questions' => $row[2],
            'duration' => $row[3],
            'score_maximum' => $row[4],
            'is_have_time_limit' => $row[5],
            'is_back_to_previous_question' => $row[6],
            'is_random_questions' => $row[7],
            'is_random_answers' => $row[8],
            'number_of_easy_questions' => $row[9],
            'number_of_medium_questions' => $row[10],
            'number_of_hard_questions' => $row[11],
            'number_of_points' => $row[12],
        ]);
    }
}
