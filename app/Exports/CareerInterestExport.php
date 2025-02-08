<?php

namespace App\Exports;

use App\Exports\Sheets\ConsistencyValiditySheet;
use App\Exports\Sheets\DimensionSheet;
use App\Exports\Sheets\NormativeIpsativeSheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class CareerInterestExport implements WithMultipleSheets
{
    private $purchasedTestId;

    public function __construct(string $purchasedTestId)
    {
        $this->purchasedTestId = $purchasedTestId;
    }

    public function sheets(): array
    {

        return [
            new NormativeIpsativeSheet($this->purchasedTestId),
            new DimensionSheet($this->purchasedTestId),
            new ConsistencyValiditySheet($this->purchasedTestId),
        ];
    }
}
