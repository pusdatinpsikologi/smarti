<?php

namespace App\Exports;

use App\Exports\Sheets\IQCompleteSheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class TestParticipantExport implements WithMultipleSheets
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
        ];
    }
}
