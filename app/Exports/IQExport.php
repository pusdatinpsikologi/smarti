<?php

namespace App\Exports;

use App\Exports\Sheets\IQCompleteSheet;
use App\Exports\Sheets\IQNotCompleteSheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class IQExport implements WithMultipleSheets
{
    private $purchasedTestId;

    public function __construct(string $purchasedTestId)
    {
        $this->purchasedTestId = $purchasedTestId;
    }

    public function sheets(): array
    {
        return [
            new IQCompleteSheet($this->purchasedTestId),
            new IQNotCompleteSheet($this->purchasedTestId),
        ];
    }
}
