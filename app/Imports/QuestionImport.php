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
            'Reading Comprehension' => new ReadingComprehensionImport(),
            'Working Memory' => new WorkingMemoryImport(),
        ];
    }
}
