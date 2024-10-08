<?php

namespace App\Imports;

use App\Models\IntelligenceTest\IntelligenceInterpretation;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class BulkImport implements WithMultipleSheets
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function sheets(): array
    {
        return [
            'Intelligence Categories' => new IntelligenceCategoryImport(),
            'Intelligence Interpretation' => new IntelligenceInterpretationImport(),
            'Career Interest Dimension' => new CareerInterestDimensionImport(),
            'Career Interest Scale' => new ScaleImport(),
        ];
    }
}
