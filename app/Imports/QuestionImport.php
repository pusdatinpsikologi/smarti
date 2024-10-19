<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class QuestionImport implements WithMultipleSheets
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */

    public function sheets(): array
    {
        return [
            'Working Memory' => new WorkingMemoryImport(),
            'Quantitative' => new WorkingMemoryImport(),
            'Reading Comprehension' => new WorkingMemoryImport(),
            'Induction' => new WorkingMemoryImport(),
            'Visualization' => new WorkingMemoryImport(),
            'Perceptual Speed' => new WorkingMemoryImport(),
            'Most-Least 1' => new WorkingMemoryImport(),
            'Most-Least 2' => new WorkingMemoryImport(),
            'Likert Scale 1' => new WorkingMemoryImport(),
            'Likert Scale 2' => new WorkingMemoryImport(),
        ];
    }
}
